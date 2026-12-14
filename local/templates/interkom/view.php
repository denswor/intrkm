<?php
namespace Interkom;
if (!defined('IK_CATALOG')) exit;
function h($value): string { return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function href(array $args): string {
    return h('?'.http_build_query(array_replace(array_intersect_key($_GET,array_flip(['q','f','min','max','stock','size','sort','view','page'])),$args)));
}
$icons=json_decode(file_get_contents(__DIR__.'/../ik_preview/frontend/src/icons.json'),true);
$ikRender=static function($data,$tree,$items,$buy,$icons,$productDetail) {
    if (!empty($data['error'])) {
        echo '<h1>Страница не найдена</h1><a href="/catalog/">Вернуться в каталог</a>';
        return;
    }
    extract($data,EXTR_SKIP);
    $detail=$code!=='';
    $search=mb_substr(param('q'),0,100);
    $crumbs=$node['parents'];
    if ($detail) $crumbs[]=$section;
    $heading=$detail ? ($items[array_key_first($links)]['name'] ?? 'Товар') : $node['name'];
?>
<div class="ik" data-total="<?=$total?>">
<div class="crumb"><a href="/">Главная</a>
<?php foreach($crumbs as $parent): ?>
<?=$icons['chevron-right']?><a href="<?=h($tree[$parent]['url'])?>"><?=h($tree[$parent]['name'])?></a>
<?php endforeach; ?>
<?=$icons['chevron-right']?><?=h($heading)?></div>
<h1><?=h($search && !$detail ? "Поиск «".$search."»" : $heading)?><?php if (!$detail && empty($data['directory'])): ?> <small><?=number_format($total,0,',',' ')?></small><?php endif?></h1>
<?php if ($detail):
echo '</div>';
require __DIR__.'/detail.php';
return;
endif; ?>
<?php if (!empty($data['directory'])): ?>
<div class="directory">
<?php
$symbols=[2848=>'droplet',2835=>'refresh-cw',3028=>'sliders',2866=>'disc',3081=>'shield',2907=>'settings',3003=>'repeat',3050=>'compass',2845=>'layers',2864=>'battery',2812=>'sun',2889=>'zap',2880=>'wind',2886=>'tool',2989=>'briefcase',2899=>'truck',2819=>'speaker',2842=>'activity'];
foreach($node['children'] as $id): ?>
<section class="department">
<h2><a href="<?=h($tree[$id]['url'])?>"><?=h($tree[$id]['name'])?><?=$icons[$symbols[$id]??'package']?></a></h2>
<div class="department-links">
<?php foreach($tree[$id]['children'] as $child): ?>
<a href="<?=h($tree[$child]['url'])?>"><?=h($tree[$child]['name'])?></a>
<?php endforeach?>
</div></section>
<?php endforeach?>
</div></div>
<?php return; endif?>
<?php if (!$detail): ?>
<?php
// Retain the navigational context at every level; the selected branch links back to its parent.
$trail=array_values(array_filter(array_merge($node['parents'],[$section])));
$categoryArgs=array_intersect_key($_GET,array_flip(['f','min','max','stock','size','sort','view']));
$categoryHref=static fn($url)=>h($url.($categoryArgs?'?'.http_build_query($categoryArgs):''));
foreach($trail as $level=>$parent):
    if (!$tree[$parent]['children']) continue;
    $active=$trail[$level+1]??null;
?>
<div class="ik-links" role="navigation" aria-label="Подкатегории: <?=h($tree[$parent]['name'])?>">
<?php foreach ($tree[$parent]['children'] as $id): $isActive=$active===$id; ?>
<a class="<?=$isActive?'is-selected':''?>" href="<?=$categoryHref($tree[$isActive?$parent:$id]['url'])?>" <?=$isActive?'aria-label="Снять выбор: '.h($tree[$id]['name']).'"':''?>>
<span><?=h($tree[$id]['name'])?></span><?=$icons[$isActive?'x':'chevron-right']?></a>
<?php endforeach?>
</div>
<?php endforeach?>
<div class="ik-layout">
<form class="ik-filter" method="get" id="ik-filter" action="<?=h($node['url'])?>">
<button type="button" class="ik-toggle" aria-expanded="false"><?=$icons['sliders']?> Фильтры <?=$icons['chevron-down']?></button>
<div class="ik-panel">
<div class="ik-scroll">
<?php if($search!==''):?><input type="hidden" name="q" value="<?=h($search)?>"><?php endif?>
<input type="hidden" name="view" value="<?=$mode?>">
<label><input name="stock" type="checkbox" value="1" <?=param('stock')==='1'?'checked':''?>>В наличии</label>
<details open><summary>Цена, ₽ <?=$icons['chevron-down']?></summary>
<div class="ik-price"><?php foreach(['min'=>'От','max'=>'До'] as $key=>$label):?>
<input aria-label="Цена <?=$label?>" type="number" step="0.01" min="0" name="<?=$key?>" placeholder="<?=$label?>" value="<?=h(param($key))?>">
<?php endforeach?></div></details>
<?php foreach($groups as $id=>$group):
    $values=$group['values'];
    foreach($selected[$id]??[] as $val) if(!isset($values[$val])) {
        $enum=\CIBlockPropertyEnum::GetByID($val);
        if ($enum && (int)$enum['PROPERTY_ID']===$id) $values[$val]=[$enum['VALUE'],0];
    }
    if (!$values) continue; ?>
<details open><summary><?=h($group['name'])?><?=$icons['chevron-down']?></summary>
<?php if(count($values)>7):?><input type="search" placeholder="<?=$id===293?'Найти бренд':'Найти значение'?>" aria-label="Поиск по значениям <?=h($group['name'])?>"><?php endif?>
<?php foreach ($values as $val=>[$name,$n]):?>
<label><input type="checkbox" name="f[<?=$id?>][]" value="<?=$val?>" <?=in_array($val,$selected[$id]??[],true)?'checked':''?>><span><?=h($name)?></span><small><?=$n?></small></label>
<?php endforeach?>
<?php if(count($values)>7):?><button type="button" class="ik-more">Показать все</button><?php endif?>
</details>
<?php endforeach?>
</div>
<div class="ik-apply"><button class="primary">Показать товары</button><a href="<?=h($node['url'])?>">Сбросить</a></div>
</div></form>
<div class="ik-results">
<div class="ik-tools">
<?php foreach(['sort'=>[''=>'По умолчанию','asc'=>'Сначала дешевле','desc'=>'Сначала дороже','name'=>'По названию'],'size'=>[12=>'По 12',24=>'По 24',48=>'По 48']] as $key=>$options):?>
<div class="ik-choice"><select form="ik-filter" name="<?=$key?>" aria-label="<?=$key==='sort'?'Сортировка':'На странице'?>">
<?php foreach($options as $v=>$label):?><option value="<?=$v?>" <?=param($key)===(string)$v?'selected':''?>><?=$label?></option><?php endforeach?>
</select></div>
<?php endforeach?>
<?php foreach(['grid'=>'Плитка','list'=>'Список'] as $v=>$label):?>
<a href="<?=href(['view'=>$v])?>" aria-label="<?=$label?>" aria-pressed="<?=$mode===$v?'true':'false'?>"><?=$icons[$v]??$label?></a>
<?php endforeach?></div>
<?php if(!$total):?><h2>Подходящих товаров нет</h2><a href="<?=h($node['url'])?>">Сбросить фильтры</a><?php endif?>
<?php endif?>
<div class="ik-cards <?=$detail?'ik-detail':'ik-'.$mode?>">
<?php foreach($links as $id=>$url):
    if(!isset($items[$id])) continue;
    $item=$items[$id]; ?>
<?php $cardEscape=__NAMESPACE__.'\\h';$saleBadge=false;require __DIR__.'/catalog-card.php'; ?>
<?php endforeach?>
</div>
<?php if (!$detail):?>
<?php if ($pages>1):?><div class="ik-pages" role="navigation" aria-label="Страницы каталога">
<?php $prev=0; for($n=1;$n<=$pages;$n++):
if ($n!==1 && $n!==$pages && abs($page-$n)>2) continue;
if ($prev+1<$n) echo '<span>…</span>'; $prev=$n;?>
<a href="<?=href(['page'=>$n])?>" <?=$n===$page?'aria-current="page"':''?>><?=$n?></a>
<?php endfor?></div><?php endif?>
</div></div>
<?php endif?>
</div>
<?php };
$ikRender($ikListing,$ikTree,array_column($products,null,'id'),$ikBuy,$icons,$ikDetail);
