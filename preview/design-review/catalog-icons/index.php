<?php
if ((getenv('DDEV_SITENAME') !== 'interkom' && getenv('DDEV_PROJECT') !== 'interkom')
    || !in_array(strtolower(explode(':',$_SERVER['HTTP_HOST'] ?? '')[0]),['new.interkom.ddev.site','interkom.ddev.site'],true)) {
    http_response_code(404);exit;
}
header('X-Robots-Tag: noindex, nofollow');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self'; font-src 'self'; script-src 'none'");
$size=in_array($_GET['size']??'',['24','48','72'],true)?(int)$_GET['size']:48;
function safe($s){return htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Интерком · Иконки разделов</title><style>
@font-face{font-family:Golos;src:url('/local/templates/ik_preview/dist/golos-text-cyrillic-wght-normal.woff2') format('woff2');font-weight:100 900;font-display:swap}
*{box-sizing:border-box}body{margin:0;color:#231f20;background:#fff;font:16px/24px Golos,sans-serif}
.wrap{width:min(1290px,calc(100% - 32px));margin:auto}header{border-bottom:1px solid #dfe5eb;padding:24px 0}
header .wrap{display:flex;justify-content:space-between;align-items:center;gap:24px}a{color:inherit;text-decoration:none}a:hover{color:#cd201e}
.brand{font-weight:700;letter-spacing:-.02em;color:#cd201e}main{padding:40px 0 64px}h1{font-size:34px;line-height:40px;margin:0 0 16px}
h2{font-size:26px;line-height:32px;margin:0 0 16px}p{margin:0 0 24px;max-width:76ch;color:#59616b}
.toolbar{display:flex;align-items:center;gap:8px;margin:24px 0} .toolbar a{border:1px solid #dfe5eb;border-radius:8px;min-width:72px;padding:8px 16px;text-align:center}
.toolbar [aria-current]{background:#202d35;color:white;border-color:#202d35}
.gallery{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:16px}
.item{border:1px solid #dfe5eb;border-radius:8px;padding:16px;min-height:160px;display:grid;grid-template-rows:80px auto;align-items:center;justify-items:center;gap:8px;text-align:center}
.item img{width:var(--size);height:var(--size);object-fit:contain}
.item span{font-size:14px;line-height:20px;align-self:start}
section+section{margin-top:48px}.comparisons{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:30px}
.comparison{border:1px solid #dfe5eb;border-radius:8px;padding:24px}
.comparison h3{margin:0 0 16px;font-size:18px;line-height:24px}
.pair{display:grid;grid-template-columns:1fr 1fr;gap:24px;text-align:center;align-items:center}.pair img{width:72px;height:72px;display:block;margin:auto auto 16px}
.pair span{font-size:13px;color:#59616b}.comparison p{font-size:14px;margin:16px 0 0;line-height:20px}
@media(max-width:1050px){.gallery{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media(max-width:680px){main{padding-top:24px}h1{font-size:26px;line-height:32px}.gallery{grid-template-columns:repeat(2,minmax(0,1fr))}.comparisons{grid-template-columns:1fr}.brand{font-size:14px}header{padding:16px 0}}
</style></head><body style="--size:<?=$size?>px">
<header><div class="wrap"><a class="brand" href="/catalog/">ИНТЕРКОМ</a><a href="/catalog/">Открыть каталог →</a></div></header>
<main class="wrap"><h1>Графика разделов каталога</h1>
<p>Исходный набор из присланного файла. Можно оценить читаемость в компактной навигации и на плитках каталога.</p>
<div class="toolbar" aria-label="Размер иконок"><?php foreach([24,48,72] as $n):?><a href="?size=<?=$n?>" <?=$size===$n?'aria-current="true"':''?>><?=$n?> px</a><?php endforeach?></div>
<section class="gallery" aria-label="Исходный набор">
<?php foreach(glob(__DIR__.'/original/*.svg') as $file):
$svg=file_get_contents($file);preg_match('~<title>(.*?)</title>~s',$svg,$match);$title=html_entity_decode($match[1]??basename($file),ENT_QUOTES,'UTF-8');?>
<div class="item"><img src="original/<?=safe(basename($file))?>" alt=""><span><?=safe($title)?></span></div>
<?php endforeach?></section>
<?php if(is_dir(__DIR__.'/refined')):?>
<section><h2>Точечная доработка</h2><p>Та же двухцветная графика. Уточнены силуэт, оптический размер и количество мелких деталей.</p><div class="comparisons">
<?php foreach(glob(__DIR__.'/refined/*.svg') as $file):$name=basename($file);preg_match('~<title>(.*?)</title>~s',file_get_contents($file),$match);$title=html_entity_decode($match[1]??$name,ENT_QUOTES,'UTF-8');?>
<div class="comparison"><h3><?=safe($title)?></h3><div class="pair"><div><img src="original/<?=safe($name)?>" alt=""><span>Присланный вариант</span></div><div><img src="refined/<?=safe($name)?>" alt=""><span>Доработка</span></div></div></div>
<?php endforeach?></div></section>
<?php endif?>
</main></body></html>
