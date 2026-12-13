<?php
defined('ABSPATH') || exit;

/**
 * Dedicated-site setup. The page ID and the original import slot identify
 * content. A matching title or URL alone never authorises an overwrite.
 */
final class KS3_Setup {
    private static function fail($message) { return new WP_Error('ks3_setup',$message); }

    public static function environment() {
        if (!current_user_can('manage_options') || !current_user_can('edit_pages') || !current_user_can('publish_pages')) {
            return self::fail('Use an administrator account with permission to publish Pages.');
        }
        if (ks3_legacy()) return self::fail('Deactivate KioskSupply Draft Import and KioskSupply Section under Plugins. Leave the Pages and media in place.');
        if (get_template()!=='kiosksupply-guide' || !function_exists('KioskSupply\\GuideTheme\\page_key')) {
            return self::fail('Install and activate KioskSupply Guide under Appearance → Themes. The theme applies to the whole website.');
        }
        return true;
    }

    private static function options() {
        return [
            'show_on_front'=>(string)get_option('show_on_front'),
            'page_on_front'=>(int)get_option('page_on_front'),
            'permalink_structure'=>(string)get_option('permalink_structure'),
        ];
    }

    private static function row($id) {
        $p=get_post($id);
        if (!$p || $p->post_type!=='page') return false;
        return [
            'post_name'=>$p->post_name, 'post_parent'=>(int)$p->post_parent,
            'post_status'=>$p->post_status, 'post_content'=>$p->post_content,
        ];
    }
    public static function inspect() {
        global $wpdb;
        $allowed=self::environment();
        if (is_wp_error($allowed)) return $allowed;
        $stage=get_option('ks3_stage','ready');
        if (!in_array($stage,['ready','prepared','live'],true)) {
            return self::fail('A previous operation was interrupted. Use Restore previous setup below before retrying.');
        }
        $catalogue=ks3_catalogue();
        $found=$wpdb->get_col("SELECT DISTINCT p.ID FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} m ON m.post_id=p.ID
            WHERE p.post_type='page' AND m.meta_key IN ('_ks_import_slot','_ks_section_key','_ks3_fresh')");
        if ($wpdb->last_error) return self::fail('WordPress could not read the imported Pages. Check database access before proceeding.');
        $ids=[]; $fresh=true;
        foreach ($found as $id) {
            $id=(int)$id;
            $key=get_post_meta($id,'_ks_section_key',true);
            $slot=get_post_meta($id,'_ks_import_slot',true);
            if ($slot==='preview') return self::fail('This installation has a separate home preview for an existing section. Do not create another homepage. Check the original parent and preview before migrating.');
            if (!is_string($key) || !isset($catalogue[$key]) || isset($ids[$key]) || $slot!==($key==='home'?'parent':$key)
                || count(get_post_meta($id,'_ks_section_key'))!==1 || count(get_post_meta($id,'_ks_import_slot'))!==1) {
                return self::fail('A duplicate or unrecognised import marker was found on Page #'.$id.'. Check the original Pages and Trash.');
            }
            $ids[$key]=$id;
            if ('1'!==get_post_meta($id,'_ks3_fresh',true)) $fresh=false;
        }
        if (count($ids)!==count($catalogue)) {
            if (!$fresh || $stage!=='ready' || get_option('ks3_page_ids')) {
                return self::fail('Found '.count($ids).' of 17 imported Pages. Check for missing Pages or restore them from Trash. This upgrade never fills gaps with duplicate Pages.');
            }
            $remaining=KS3_Fresh::pending();
            if (is_wp_error($remaining)) return $remaining;
            return ['stage'=>'fresh','ids'=>$ids,'pending'=>$remaining,'published'=>0];
        }
        $ordered=[]; $published=0;
        $saved=get_option('ks3_page_ids',[]);
        $photos=[];
        foreach ($catalogue as $key=>$item) {
            $id=$ids[$key];
            $p=get_post($id);
            $slug=$item['slug'];
            $ordered[$key]=$id;
            if (!current_user_can('edit_post',$id)) return self::fail('You cannot edit Page #'.$id.'.');
            if ($saved && (int)($saved[$key]??0)!==$id) return self::fail('The saved ID for '.$slug.' has changed. Review the original import.');
            if (!in_array($p->post_status,['draft','publish'],true) || $p->post_password!=='') {
                return self::fail('Check Page #'.$id.' ('.$slug.'). It must be a draft or a public Page. Restore it from Trash if needed.');
            }
            if ($p->post_status==='publish') ++$published;
            if ($p->post_name!==$slug || ((int)$p->post_parent!==0 && ($stage!=='ready' || $key==='home' || (int)$p->post_parent!==$ids['home']))) {
                return self::fail('Page #'.$id.' has a different slug or parent. Check the import before changing /'.$slug.'/.');
            }
            if (get_page_template_slug($p) && get_page_template_slug($p)!=='kiosksupply-section.php') {
                return self::fail('Page #'.$id.' has a different template. Review it before switching to the KioskSupply section template.');
            }
            $photo=(int)get_post_thumbnail_id($id);
            if (!$photo || !wp_attachment_is_image($photo) || isset($photos[$photo]) || 'trash'===get_post_status($photo)) {
                return self::fail('Choose a distinct Featured Image for '.$item['name'].' (Page #'.$id.') and retry.');
            }
            $photos[$photo]=true;
            $conflict=$wpdb->get_var($wpdb->prepare(
                "SELECT ID FROM {$wpdb->posts} WHERE ID<>%d AND post_name=%s AND post_status NOT IN ('trash','auto-draft')
                 AND (post_type IN ('post','attachment') OR (post_type='page' AND post_parent=0)) LIMIT 1",$id,$slug));
            $route=get_option('permalink_structure') ? (int)url_to_postid(home_url('/'.$slug.'/')) : 0;
            if ($conflict || ($route && $route!==$id) || wp_unique_post_slug($slug,$id,'publish','page',0)!==$slug) {
                return self::fail('The address /'.$slug.'/ is occupied or reserved. Check record #'.(int)($conflict?:$route).' before continuing. No conflicting content will be replaced.');
            }
            if ($key!=='home') {
                $existing=$wpdb->get_var($wpdb->prepare(
                    "SELECT ID FROM {$wpdb->posts} WHERE ID<>%d AND post_type='page' AND post_parent=%d AND post_name=%s AND post_status NOT IN ('trash','auto-draft') LIMIT 1",
                    $id,$ids['home'],$slug));
                if ($existing) return self::fail('Page #'.$existing.' occupies an old address needed for the /'.$slug.'/ redirect.');
            }
        }
        $other=$wpdb->get_var("SELECT ID FROM {$wpdb->posts} WHERE post_type='page' AND post_status NOT IN ('trash','auto-draft')
            AND post_parent IN (".implode(',',array_map('intval',$ids)).") AND ID NOT IN (".implode(',',array_map('intval',$ids)).") LIMIT 1");
        if ($other) return self::fail('Unrelated Page #'.$other.' sits under an imported Page. Review its parent first so its address will not change.');
        $front=(int)get_option('page_on_front');
        if (get_option('show_on_front')==='page' && $front && $front!==$ids['home']) {
            return self::fail('Page #'.$front.' is already the static homepage. Review Settings → Reading. Choose Your latest posts on this dedicated installation if you are ready to replace that homepage.');
        }
        if (in_array((int)get_option('page_for_posts'),$ids,true)) return self::fail('Remove the imported Page from the Posts page setting under Settings → Reading first.');
        return ['stage'=>$stage,'ids'=>$ordered,'pending'=>0,'published'=>$published];
    }

    // Replace only local link targets. Keep the editor's surrounding markup,
    // descriptions, unrelated links, text, query strings and section fragments.
    public static function short_links($body, $restore_paths=[]) {
        $lookup=[];
        foreach (ks3_catalogue() as $key=>$item) {
            $old='/kiosksupply/'.($key==='home'?'':$item['slug'].'/');
            $from=$restore_paths ? ks3_path($key) : $old;
            $to=$restore_paths ? $restore_paths[$key] : ks3_path($key);
            if ($from===$to) continue;
            $absolute=home_url($from);
            foreach ([$from, wp_parse_url($absolute,PHP_URL_PATH), set_url_scheme($absolute,'https'), set_url_scheme($absolute,'http')] as $url) {
                $lookup[untrailingslashit($url)]=home_url($to);
            }
        }
        $tags=new WP_HTML_Tag_Processor($body);
        while ($tags->next_tag('a')) {
            $href=$tags->get_attribute('href');
            if (!is_string($href)) continue;
            $length=strcspn($href,'?#');
            if (!$length) continue;
            $base=untrailingslashit(substr($href,0,$length));
            if (isset($lookup[$base])) $tags->set_attribute('href',$lookup[$base].substr($href,$length));
        }
        return $tags->get_updated_html();
    }

    private static function set_options($values) {
        global $wp_rewrite;
        foreach ($values as $key=>$value) {
            if ((string)get_option($key)===(string)$value) continue;
            if ($key==='permalink_structure') {
                $wp_rewrite->set_permalink_structure($value);
                flush_rewrite_rules(false);
            } else update_option($key,$value);
            if ((string)get_option($key)!==(string)$value) return self::fail('WordPress could not save '.$key.'.');
        }
        return true;
    }
    private static function write($id,$target) {
        $current=self::row($id);
        if ($current===$target) return true;
        $updates=['ID'=>$id];
        foreach ($target as $field=>$value) if ($current[$field]!==$value) $updates[$field]=$value;
        $r=wp_update_post(wp_slash($updates),true);
        if (is_wp_error($r)) return $r;
        clean_post_cache($id);
        if (self::row($id)!==$target) return self::fail('Page #'.$id.' did not save exactly as expected. Check other plugins and revisions.');
        return true;
    }
    private static function lock($callback) {
        $file=fopen(__FILE__,'r');
        if (!$file || !flock($file, LOCK_EX|LOCK_NB)) {
            if ($file) fclose($file);
            return self::fail('Setup is already running. Wait for it to finish and refresh.');
        }
        try { return call_user_func($callback); }
        finally { flock($file,LOCK_UN); fclose($file); }
    }

    public static function fresh_step() {
        return self::lock(static function(){
            $allowed=self::environment();
            if (is_wp_error($allowed)) return $allowed;
            if (get_option('ks3_stage') || get_option('ks3_page_ids')) return self::fail('Setup already has saved Pages.');
            return KS3_Fresh::step();
        });
    }
    public static function prepare() {
        return self::lock(static function(){
            $p=self::inspect();
            if (is_wp_error($p)) return $p;
            if (in_array($p['stage'],['prepared','live'],true)) return true;
            if ($p['stage']!=='ready') return self::fail('Import the draft Pages first.');
            $backup=['ids'=>$p['ids'],'options'=>self::options(),'pages'=>[]];
            foreach ($p['ids'] as $id) $backup['pages'][$id]=self::row($id);
            if (!add_option('ks3_origin',$backup,'',false)) return self::fail('A restore point already exists. Check the setup state before running again.');
            update_option('ks3_stage','preparing',false);
            update_option('ks3_page_ids',$p['ids'],false);
            if (get_option('ks3_stage')!=='preparing' || get_option('ks3_page_ids')!==$p['ids']) return self::fail('Cannot save setup state. Check database access and restore the previous setup.');
            foreach ($backup['pages'] as $id=>$row) {
                $target=$row;
                $target['post_parent']=0;
                $target['post_content']=self::short_links($row['post_content']);
                $r=self::write($id,$target);
                if (is_wp_error($r)) return self::undo_on_failure($r);
            }
            $r=self::set_options(['permalink_structure'=>'/%postname%/']);
            if (is_wp_error($r)) return self::undo_on_failure($r);
            update_option('ks3_stage','prepared',false);
            return true;
        });
    }
    public static function launch() {
        return self::lock(static function(){
            $p=self::inspect();
            if (is_wp_error($p)) return $p;
            if ($p['stage']==='live') return true;
            if ($p['stage']!=='prepared' || !get_option('ks3_origin')) return self::fail('Prepare the short URLs first.');
            if (get_option('permalink_structure')!=='/%postname%/') return self::fail('Check Settings → Permalinks. Save the Post name option before continuing.');
            $prepared=[];
            foreach ($p['ids'] as $id) {
                $prepared[$id]=self::row($id);
                if (trim($prepared[$id]['post_content'])==='' || !trim(get_the_title($id))) return self::fail('Review the title and body on Page #'.$id.' before publishing.');
            }
            // Save edits made during the review step so a restore cannot silently discard them.
            $backup=get_option('ks3_origin');
            $restore_paths=[];
            $nested=false;
            foreach ($backup['ids'] as $key=>$id) {
                $old=$backup['pages'][$id];
                if ($old['post_parent']) $nested=true;
                $restore_paths[$key]=($old['post_parent']?'/kiosksupply/':'/').$old['post_name'].'/';
            }
            foreach ($prepared as $id=>$row) {
                if (self::short_links($backup['pages'][$id]['post_content'])!==$row['post_content']) {
                    $backup['review_hash'][$id]=hash('sha256',$row['post_content']);
                    $backup['pages'][$id]['post_content']=$nested ? self::short_links($row['post_content'],$restore_paths) : $row['post_content'];
                }
            }
            update_option('ks3_origin',$backup,false);
            if (get_option('ks3_origin')!==$backup) return self::fail('Cannot save the reviewed content to the restore point.');
            update_option('ks3_stage','publishing',false);
            if (get_option('ks3_stage')!=='publishing') return self::fail('Cannot save publication status. Check database access.');
            foreach (array_reverse($p['ids'],true) as $id) {
                $target=$prepared[$id];
                $target['post_status']='publish';
                $r=self::write($id,$target);
                if (is_wp_error($r)) return self::undo_on_failure($r);
            }
            $r=self::set_options(['page_on_front'=>$p['ids']['home'],'show_on_front'=>'page']);
            if (is_wp_error($r)) return self::undo_on_failure($r);
            update_option('ks3_stage','live',false);
            return true;
        });
    }

    private static function undo_on_failure($error) {
        $result=self::restore_unlocked();
        return self::fail($error->get_error_message().' '.(is_wp_error($result)?'Restore needs attention. '.$result->get_error_message():'The previous setup was restored.'));
    }
    public static function restore() { return self::lock([__CLASS__,'restore_unlocked']); }
    private static function restore_unlocked() {
        $allowed=self::environment();
        if (is_wp_error($allowed)) return $allowed;
        $backup=get_option('ks3_origin');
        if (!$backup || empty($backup['pages'])) return self::fail('There is no previous setup to restore.');
        $options=self::options();
        $launch=['show_on_front'=>'page','page_on_front'=>(int)$backup['ids']['home'],'permalink_structure'=>'/%postname%/'];
        foreach ($options as $name=>$value) {
            if ($value!==$backup['options'][$name] && $value!==$launch[$name]) return self::fail('The '.$name.' setting changed after setup. Review the newer setting first.');
        }
        foreach ($backup['ids'] as $key=>$id) {
            $old=$backup['pages'][$id];
            $now=self::row($id);
            if (!$now || !current_user_can('edit_post',$id) || get_post_meta($id,'_ks_section_key',true)!==$key ||
                $now['post_name']!==$old['post_name'] || !in_array($now['post_parent'],[0,$old['post_parent']],true) ||
                !in_array($now['post_status'],[$old['post_status'],'publish'],true) ||
                (!in_array($now['post_content'],[$old['post_content'],self::short_links($old['post_content'])],true)
                && ($backup['review_hash'][$id]??'')!==hash('sha256',$now['post_content']))) {
                return self::fail('Page #'.$id.' changed after setup. No newer edits were overwritten. Review the Page and your backup.');
            }
            $occupant=get_page_by_path($key==='home'?'kiosksupply':($old['post_parent']?'kiosksupply/':'').$old['post_name'],OBJECT,['page']);
            if ($occupant && (int)$occupant->ID!==$id) return self::fail('A former path is now occupied by Page #'.$occupant->ID.'.');
        }
        update_option('ks3_stage','restoring',false);
        foreach (array_reverse($backup['pages'],true) as $id=>$row) {
            $r=self::write($id,$row);
            if (is_wp_error($r)) return $r;
        }
        $r=self::set_options($backup['options']);
        if (is_wp_error($r)) return $r;
        delete_option('ks3_page_ids');
        delete_option('ks3_origin');
        delete_option('ks3_stage');
        return true;
    }
}
