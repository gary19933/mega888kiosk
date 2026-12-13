<?php
namespace KioskSupply\GuideTheme;
if (!defined('ABSPATH') && PHP_SAPI !== 'cli') exit;
function esc($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function icon($id) {
    $paths = [
        'shield'=>'<path d="M12 2.5 20 6v5c0 5.5-3 8-8 10.5C7 19 4 16.5 4 11V6z"/><path d="m8.6 11.5 2.3 2.3 4.7-5"/>',
        'menu'=>'<path d="M3 6h18M3 12h18M3 18h18"/>',
        'up'=>'<path d="M12 20V4m-7 7 7-7 7 7"/>',
        'close'=>'<path d="M5 5l14 14m0-14L5 19"/>',
        'search'=>'<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>'
    ];
    return '<svg class="ks-icon ks-i-'.$id.'" viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$paths[$id].'</svg>';
}
function logo($url) {
    return '<a href="'.esc($url).'" aria-label="KioskSupply home" class="ks-logo"><svg viewBox="0 0 48 46" width="43" height="41" aria-hidden="true"><path fill="#ffd678" d="M24 1 29 7 24 13 19 7ZM2 12l13 6-3 7zm44 0-13 6 3 7z"/><path fill="#ffe19c" d="m24 12 9 14L47 12l-6.7 22H7.7L1 12l14 14z"/><path fill="#d99a39" d="m1 12 14 14-7.3 8zm46 0L33 26l7.3 8zM9 37h30l-1.5 4h-27zM24 12v22H12z"/><path fill="#111624" d="m24 20 4 6-4 5-4-5z"/></svg><span>Kiosk<span>Supply</span></span></a>';
}
function catalogue() {
    static $items;
    if (!isset($items)) $items=require __DIR__.'/catalogue.php';
    return $items;
}
function thumbnail($src) {
    return $src ? '<img class="ks-thumb" src="'.esc($src).'" loading="lazy" decoding="async" width="48" height="48" alt="">' : '';
}
// Older pilot directories stored fourteen plain list items. Link recognised names
// at render time, preserving the draft, custom links and any editor changes.
function directory_items($body,$links,$thumbs) {
    $labels=array_column(array_slice(catalogue(),2),'label');
    $ids=array_keys(array_slice(catalogue(),2));
    $keys=array_combine($labels,$ids);
    $available=0;
    $body=preg_replace_callback('~<ul\b[^>]*\bks-list\b[^>]*>.*?</ul>~is', static function ($list) use ($keys,$links,$thumbs,&$available) {
        return preg_replace_callback('~(<li\b[^>]*>)(.*?)(</li>)~is',static function ($li) use ($keys,$links,$thumbs,&$available) {
            $content=trim($li[2]);
            $label=trim(html_entity_decode(strip_tags($content),ENT_QUOTES|ENT_HTML5,'UTF-8'));
            $key=$keys[$label]??'';
            if (!$key || empty($links[$key])) return $li[0];
            if (strpos($content,'<')===false) $content='<a href="'.esc($links[$key]).'">'.esc($label).'</a>';
            if (!preg_match('~^<a\b[^>]*\bhref\s*=~i',$content)) return $li[0];
            $available++;
            return $li[1].thumbnail($thumbs[$key]??'').$content.$li[3];
        },$list[0]);
    },$body);
    $few='Select a linked name to read its guide. Other names are listed for reference.';
    $all='Choose a name to read its guide, or search by platform name.';
    return $available===count($keys) ? str_replace($few,$all,$body) : str_replace($all,$few,$body);
}
function title_lines($title,$key) {
    $name=catalogue()[$key]['name'];
    $parts = strpos($title,$name.' ')===0 ? [$name,substr($title,strlen($name)+1)] : explode(' ',trim($title),2);
    return esc($parts[0]).(isset($parts[1]) ? ' <em>'.esc(ucfirst($parts[1])).'</em>' : '');
}
function render_section(array $data) {
    $key = $data['key'];
    $links = $data['links'];
    $img = $data['images'];
    $thumbs=$data['thumbs'];
    $items=catalogue();
    $guide=!in_array($key,['home','directory'],true);
    $current=$guide ? $key : 'mega';
    $nav = ['home'=>'Home', 'directory'=>'Platform directory', $current=>$items[$current]['name']];
    $class=$guide ? ' ks-guide'.(strlen($items[$key]['name'])>10?' ks-long-name':'') : '';
    $related=array_filter($items[$key]['related'],static function($to) use ($links) { return !empty($links[$to]); });
    $body=$key==='directory' ? directory_items($data['body'],$links,$thumbs) : $data['body'];
    $kickers = ['home'=>'Gaming platform guide','directory'=>'KioskSupply Malaysia','mega'=>'Platform information'];
    $style = '--ks-tone:'.$items[$key]['hue'].';';
    if ($key==='home') foreach (['mega','directory'] as $k) {
        if (!empty($img[$k])) $style .= '--ks-'.$k.'-art:url("'.str_replace(['"','\\',chr(10),chr(13)],'',$img[$k]).'");';
    }
    ?>
    <div class="ks-shell ks-page-<?=esc($key.$class)?><?=!empty($data['menu'])?' ks-custom-nav':''?>" id="ks-top" style="<?=esc($style)?>">
      <a href="#ks-main" class="ks-skip">Skip to content</a>
      <header class="ks-header">
        <div class="ks-wrap ks-header-in">
          <?=logo($links['home'] ?: '#ks-top')?>
          <nav aria-label="KioskSupply" id="ks-nav" class="ks-nav">
            <?php if (!empty($data['menu'])): ?>
              <?=$data['menu']?>
            <?php else: ?>
              <?php foreach ($nav as $id=>$label): if (!$links[$id]) continue; ?>
                <a href="<?=esc($links[$id])?>" data-ks-destination="<?=esc($id)?>" <?=$key===$id?'aria-current="page"':''?>><?=esc($label)?></a>
              <?php endforeach; ?>
            <?php endif; ?>
          </nav>
          <?php if ($links['directory']): ?>
          <a href="<?=esc($key==='directory'?'':$links['directory'])?>#checklist" class="ks-safety"><?=icon('shield')?>Safety guide</a>
          <?php endif; ?>
          <button type="button" class="ks-toggle" aria-controls="ks-nav" aria-expanded="false" aria-label="Toggle navigation"><?=icon('menu')?><?=icon('close')?></button>
        </div>
      </header>
      <main id="ks-main">
        <div class="ks-hero">
          <div class="ks-portrait" aria-hidden="true">
            <?php if (!empty($img[$key])): ?>
            <img src="<?=esc($img[$key])?>" alt="" width="1536" height="1024" fetchpriority="high" decoding="async">
            <?php endif; ?>
          </div>
          <div class="ks-wrap ks-hero-inner">
            <div class="ks-headline">
              <div class="ks-eyebrow"><span class="ks-ray"></span><?=esc($kickers[$key]??'Platform information')?></div>
              <h1><?=title_lines($data['title'],$key)?></h1>
              <?=$data['lead']?>
            </div>
          </div>
        </div>
        <div class="ks-divider"><i></i></div>
        <div class="ks-wrap ks-body">
          <?=$body?>
          <?php if ($related): ?>
          <section class="ks-related" aria-labelledby="ks-related-title">
            <h2 id="ks-related-title">Related guides</h2>
            <div class="ks-pair">
              <?php foreach ($related as $to): ?>
              <a href="<?=esc($links[$to])?>"><?=thumbnail($thumbs[$to]??'')?><?=esc($items[$to]['name'])?></a>
              <?php endforeach; ?>
            </div>
          </section>
          <?php endif; ?>
        </div>
      </main>
      <footer class="ks-footer">
        <div class="ks-wrap ks-foot-in">
          <?=logo($links['home'] ?: '#ks-top')?>
          <p>For information only. Gambling carries financial risk.</p>
          <a href="#ks-top" class="ks-top-link" aria-label="Back to top"><?=icon('up')?></a>
        </div>
      </footer>
    </div>
    <?php
}
