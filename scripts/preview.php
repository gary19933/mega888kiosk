<?php
// The standalone review uses the same HTML layout, artwork, block data, styles and behaviour as WordPress.
use function KioskSupply\Section\render_section;
use function KioskSupply\Section\esc;
if (PHP_SAPI !== 'cli') exit;
chdir(dirname(__DIR__));
require 'wordpress/kiosksupply-section/layout.php';
$source='wordpress/kiosksupply-import/';
$pages=json_decode(file_get_contents($source.'pages.json'),true,512,JSON_THROW_ON_ERROR);
$links=$thumbs=$images=$tokens=[];
foreach ($pages as $p) {
    $key=$p['key'];
    $links[$key]=$key==='home' ? 'index.html' : $p['slug'].'.html';
    $thumbs[$key]='media/thumbs/'.$p['image'];
    $tokens['{{ks_'.$key.'}}']=$links[$key];
    $images[$key]='media/'.$p['image'];
}
foreach ($pages as $p) {
    $key=$p['key'];
    $parts=explode('<!-- /wp:group -->',$p['content'],2);
    [$lead,$body]=array_map(static function($part) use ($tokens) {
        return strtr(preg_replace('/<!--.*?-->/s','',$part),$tokens);
    },$parts);
    $title=$p['title'];
    ob_start(); ?>
<!doctype html>
<html lang="en-MY">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?=esc($p['seo_title'])?></title>
<meta name="description" content="<?=esc($p['meta_description'])?>">
<link rel="stylesheet" href="section.css">
<script src="section.js" defer></script>
</head>
<body class="ks-document">
<?php render_section(compact('key','links','images','thumbs','lead','body','title')); ?>
</body>
</html>
    <?php file_put_contents('preview/'.$links[$key],ob_get_clean());
}
