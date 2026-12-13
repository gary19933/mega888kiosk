<?php
defined('ABSPATH') || exit;

add_action('admin_menu',static function(){
    $hook=add_management_page('KioskSupply Setup','KioskSupply Setup','manage_options','kiosksupply-setup','ks3_screen');
    add_action('admin_print_styles-'.$hook,static function() {
        wp_enqueue_style('kiosksupply-setup',plugins_url('setup.css',__FILE__),[],KS3_VERSION);
    });
});
add_action('wp_ajax_ks3_add_draft',static function(){
    check_ajax_referer('ks3_fresh','token');
    $progress=KS3_Setup::fresh_step();
    if (is_wp_error($progress)) wp_send_json_error($progress->get_error_message());
    wp_send_json_success(['remaining'=>(int)$progress]);
});
add_action('admin_post_ks3_change',static function(){
    if (!current_user_can('manage_options')) wp_die('An administrator must run setup.');
    $operation=sanitize_key(wp_unslash($_POST['operation']??''));
    $operations=['prepare','launch','restore','fresh'];
    if (!in_array($operation,$operations,true)) wp_die('Unknown setup action.');
    check_admin_referer('ks3_'.$operation,'token');
    if (($_POST['confirm']??'')!=='yes') wp_die('Confirm the setup step first.');
    if ($operation==='fresh') $result=KS3_Setup::fresh_step();
    else $result=call_user_func(['KS3_Setup',$operation]);
    if (is_wp_error($result)) {
        set_transient('ks3_error_'.get_current_user_id(),$result->get_error_message(),120);
        $operation='failed';
    }
    wp_safe_redirect(add_query_arg('completed',$operation,ks3_setup_url()));
    exit;
});
function ks3_action($operation,$label,$confirmation,$remaining=0) {
    ?>
    <form action="<?=esc_url(admin_url('admin-post.php'))?>" method="post" class="ks3-form" id="ks3-<?=esc_attr($operation)?>">
        <?php wp_nonce_field('ks3_'.$operation,'token'); ?>
        <input type="hidden" name="action" value="ks3_change">
        <input type="hidden" name="operation" value="<?=esc_attr($operation)?>">
        <label><input type="checkbox" name="confirm" value="yes" required> <?=esc_html($confirmation)?></label>
        <button type="submit" class="button button-hero <?=$operation==='restore'?'button-secondary':'button-primary'?>"><?=esc_html($label)?></button>
        <span role="status" aria-live="polite"></span>
    </form>
    <?php if ($operation==='fresh'): ?>
    <script>
    (function(){
        var form=document.getElementById('ks3-fresh');
        if(!window.fetch||!window.FormData||!window.ajaxurl)return;
        form.addEventListener('submit',async function(e){
            e.preventDefault();
            var btn=form.querySelector('button'), status=form.querySelector('[role=status]'), data=new FormData(form);
            data.set('action','ks3_add_draft');
            btn.disabled=true;
            try {
                for(var i=0;i<<?= (int)$remaining ?>;i++){
                    status.textContent='Creating draft '+(18-<?= (int)$remaining ?>+i)+' of 17…';
                    var res=await fetch(window.ajaxurl,{method:'POST',credentials:'same-origin',body:data});
                    var result=await res.json();
                    if(!result.success)throw new Error(typeof result.data==='string'?result.data:'Import interrupted. Refresh and resume.');
                    if(!result.data.remaining)break;
                }
                window.location.assign(<?=wp_json_encode(ks3_setup_url())?>);
            } catch (err) { status.textContent=err.message+' Refresh to resume.';btn.disabled=false; }
        });
    })();
    </script>
    <?php endif;
}
function ks3_restore_control() {
    if (!get_option('ks3_origin')) return;
    ?>
    <details class="ks3-box ks3-restore">
      <summary>Restore previous setup</summary>
      <p>Restore the previous Page parents, status, links, homepage and permalink settings. All Pages and images stay in WordPress. This turns off the old-address redirects. The active theme, plugins and third-party caches stay as they are.</p>
      <p>Setup checks for newer content before restoring. Keep a separate backup for later changes. Use the original theme and plugins after restoring if you want to return to the earlier design.</p>
      <?php ks3_action('restore','Restore previous setup','I want to reverse the KioskSupply URL and publication changes on this site.'); ?>
    </details>
    <?php
}
function ks3_screen(){
    if (!current_user_can('manage_options')) wp_die('An administrator must run setup.');
    $done=isset($_GET['completed'])?sanitize_key(wp_unslash($_GET['completed'])):'';
    $messages=[
        'prepare'=>'Short URLs are ready. Your draft Pages are still drafts.',
        'launch'=>'The homepage, directory and guides are published. Check the public links below.',
        'restore'=>'The previous Page structure and site settings have been restored.',
        'fresh'=>'Draft created. Continue with the next draft.',
    ];
    $plan=KS3_Setup::inspect();
    $stage=is_wp_error($plan)?'blocked':$plan['stage'];
    ?>
    <div class="wrap ks3-app">
      <h1>KioskSupply Setup</h1>
      <?php if (isset($messages[$done])): ?><div class="notice notice-success"><p><?=esc_html($messages[$done])?></p></div>
      <?php elseif ($done==='failed'): ?><div class="notice notice-error"><p><?=esc_html(get_transient('ks3_error_'.get_current_user_id())?:'Setup stopped. Review the current status below.')?></p></div><?php endif; ?>
      <div class="ks3-banner">
        <div class="ks3-cap">KioskSupply &nbsp; / &nbsp; Site Kit <?=esc_html(KS3_VERSION)?></div>
        <h2>Standalone website</h2>
        <div class="ks3-domain"><?=esc_html(home_url('/'))?></div>
      </div>
      <?php if (is_wp_error($plan)): ?>
          <div class="ks3-box"><h2>Check your setup</h2><p><?=esc_html($plan->get_error_message())?></p>
          <a href="<?=esc_url(admin_url('plugins.php'))?>">Plugins</a> · <a href="<?=esc_url(admin_url('themes.php'))?>">Themes</a> · <a href="<?=esc_url(ks3_setup_url())?>">Check again</a></div>
          <?php ks3_restore_control(); ?>
    </div>
    <?php return; endif;
    $ids=$plan['ids'];
    $published=(int)$plan['published'];
    ?>
      <div class="ks3-box">
        <div class="ks3-steps" aria-label="Setup progress">
        <?php foreach (['ready'=>'1 · Prepare URLs','prepared'=>'2 · Review & publish','live'=>'3 · Check website'] as $code=>$label): ?>
            <span <?=($stage==='fresh'?'ready':$stage)===$code?'aria-current="step"':''?>><?=esc_html($label)?></span>
        <?php endforeach; ?>
        </div>
        <?php if ($stage==='fresh'): ?>
          <h2><?=count($ids)?'Continue the fresh import':'Start a fresh installation'?></h2>
          <p><?=esc_html($plan['pending'])?> drafts remaining. <strong>Already imported 17 Pages?</strong> Stop here and check you are on the right WordPress installation. Existing imports should show “17 existing Pages found”.</p>
          <?php ks3_action('fresh','Import drafts','This installation needs a new set of Pages. No content will be published.',(int)$plan['pending']); ?>
        <?php elseif ($stage==='ready'): ?>
          <h2>17 existing Pages found</h2>
          <p><strong><?=17-$published?> drafts · <?=$published?> published</strong> &nbsp; All 17 Featured Images are assigned. No Pages or images will be duplicated.</p>
          <p>Keep these Page IDs, titles, edits and SEO fields. Move the directory and guides to the top level, update their internal links and select Post name permalinks for this website. Publication status stays unchanged.</p>
          <?php if ($published): ?><p><strong>Some Pages are public.</strong> Changing their paths affects visitors right away. Finish publishing promptly to enable redirects.</p><?php endif; ?>
          <?php ks3_action('prepare','Prepare short URLs','I have a current backup and this WordPress installation is dedicated to KioskSupply.'); ?>
        <?php elseif ($stage==='prepared'): ?>
          <h2>Review the 17 Pages</h2>
          <p><strong><?=17-$published?> drafts · <?=$published?> published</strong> &nbsp; Use Preview below. Check the directory, each character and the links. Add your verified publisher and corrections contacts to the home and directory Pages before launch.</p>
          <p>Publishing will make the 17 Pages public, set KioskSupply Malaysia as the homepage and enable 301 redirects from the old addresses. Search visibility and unrelated posts stay unchanged.</p>
          <?php ks3_action('launch','Publish site','I have reviewed these Pages and am ready to publish them on '.home_url('/').'.'); ?>
        <?php else: ?>
          <h2><?=esc_html((string)$published)?> of 17 Pages published</h2>
          <p>The kit keeps the old addresses working for published destinations. Edit your content from Pages and leave the theme and Site Kit active.</p>
          <?php if (!get_option('blog_public')): ?><p><strong>Search indexing is discouraged.</strong> Review <a href="<?=esc_url(admin_url('options-reading.php'))?>">Settings → Reading</a> when the site is ready for search engines.</p><?php endif; ?>
          <a class="button button-primary button-hero" href="<?=esc_url(home_url('/'))?>" target="_blank" rel="noopener">View homepage ↗</a>
          <a class="button button-hero" href="<?=esc_url(home_url('/platform-information/'))?>" target="_blank" rel="noopener">Check directory ↗</a>
        <?php endif; ?>
      </div>
      <div class="ks3-box ks3-records">
        <h2>Page and URL check</h2>
        <p>Each row uses its original WordPress Page ID. The home slug stays <code>kiosksupply</code> in the editor and the homepage opens at <code>/</code> after launch.</p>
        <div class="ks3-scroll"><table class="widefat striped"><thead><tr><th>Page</th><th>New URL</th><th>Status</th><th>Review</th></tr></thead><tbody>
        <?php foreach (ks3_catalogue() as $key=>$row):
          $id=$ids[$key]??0; $status=$id?get_post_status($id):'';
          $src=$id?get_the_post_thumbnail_url($id,'thumbnail'):'';
          ?>
          <tr>
            <td><div class="ks3-record"><?php if ($src): ?><img loading="lazy" width="40" height="40" alt="" src="<?=esc_url($src)?>"><?php endif; ?>
            <strong><?=esc_html($id?get_the_title($id):$row['name'])?></strong></div></td>
            <td><code><?=esc_html(ks3_path($key))?></code></td>
            <td><?=esc_html($status==='publish'?'Published':($status?'Draft':'Waiting'))?></td>
            <td><?php if ($id): ?>
            <a href="<?=esc_url(get_edit_post_link($id))?>">Edit #<?=(int)$id?></a> ·
            <a href="<?=esc_url($status==='publish'?get_permalink($id):get_preview_post_link($id))?>" target="_blank" rel="noopener"><?=$status==='publish'?'View':'Preview'?> ↗</a>
            <?php endif; ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody></table></div>
      </div>
      <?php ks3_restore_control(); ?>
    </div>
    <?php
}
