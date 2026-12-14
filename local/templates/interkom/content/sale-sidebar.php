<?php
namespace Interkom;
if (!defined('IK_CONTENT')) exit;
$saleView=param('view')==='list'?'list':'grid';
?>
<div class="sale-intro sale-gift-intro"><div class="collection-copy"><span class="content-badge sale"><?=$ic('tag')?>Распродажа</span><h1>Выгодные покупки<br>без лишнего поиска</h1><p>Только товары с отметкой «Распродажа». Категории, сортировка и наличие сужают эту подборку.</p></div><div class="sale-total"><strong><?=ch($c['count'])?></strong><span><?=($c['count']%100>=11&&$c['count']%100<=14)?'товаров':([1=>'товар',2=>'товара',3=>'товара',4=>'товара'][$c['count']%10]??'товаров')?> в подборке</span></div></div>

<div class="ik-layout sale-sidebar-layout">
<form class="ik-filter sale-sidebar-filter" id="ik-sale-filter" method="get"><input type="hidden" name="page" value="sale"><input type="hidden" name="layout" value="sidebar"><input type="hidden" name="view" value="<?=$saleView?>">
<button class="ik-toggle" type="button" aria-expanded="false"><?=$ic('sliders')?>Категории <?=$ic('chevron-down')?></button>
<div class="ik-panel"><div class="ik-scroll">
<h2 class="sale-sidebar-heading">Категории</h2>
<?php foreach($ikTree[0]['children'] as $id):$checked=in_array($id,$c['sections'],true);$n=$c['categoryCounts'][$id];?>
<label><input type="checkbox" name="sections[]" value="<?=$id?>" <?=$checked?'checked':''?> <?=$n===0&&!$checked?'disabled':''?>><span><?=ch($ikTree[$id]['name'])?></span><small><?=$n?></small></label>
<?php endforeach?>
<div class="sale-sidebar-stock"><label><input type="checkbox" name="stock" value="1" <?=param('stock')==='1'?'checked':''?>><span>В наличии</span></label></div>
</div><div class="ik-apply"><button class="primary">Применить</button><a href="<?=contentUrl('sale',['layout'=>'sidebar','sort'=>param('sort'),'size'=>$c['size'],'view'=>$saleView])?>">Сбросить</a></div></div></form>
<div class="ik-results">
<div class="ik-tools"><span class="clearance-result-count"><?=ch($c['count'])?> товаров в подборке</span>
<?php foreach(['sort'=>[''=>'По умолчанию','asc'=>'Сначала дешевле','desc'=>'Сначала дороже','name'=>'По названию'],'size'=>[12=>'По 12',24=>'По 24',48=>'По 48']] as $key=>$options):?>
<div class="ik-choice"><select form="ik-sale-filter" name="<?=$key?>" aria-label="<?=$key==='sort'?'Сортировка':'На странице'?>">
<?php foreach($options as $v=>$label):?><option value="<?=$v?>" <?=($key==='size'?(string)$c['size']:param($key))===(string)$v?'selected':''?>><?=$label?></option><?php endforeach?>
</select></div><?php endforeach?>
<?php $viewArgs=array_intersect_key($_GET,array_flip(['sections','stock','sort','size','p','layout']));?>
<span class="clearance-view-switch" role="group" aria-label="Вид товаров"><?php foreach(['grid'=>'Плитка','list'=>'Список'] as $v=>$label):?><a href="<?=contentUrl('sale',['view'=>$v]+$viewArgs)?>" aria-label="<?=$label?>" aria-pressed="<?=$saleView===$v?'true':'false'?>"><?=$ic($v)?></a><?php endforeach?></span>
</div>
<div class="ik-cards ik-<?=$saleView?> sale-cards">
<?php $detail=false;$buy=$ikBuy;$cardEscape=__NAMESPACE__.'\\ch';$saleBadge=true;
foreach($c['ids'] as $id):$item=$itemMap[$id]??null;if(!$item)continue;$url=$item['url'];
require dirname(__DIR__).'/catalog-card.php';endforeach?>
</div>
<?php if(!$c['ids']):?><div class="content-empty"><h2>В этой подборке товаров пока нет</h2><a href="<?=contentUrl('sale',['layout'=>'sidebar'])?>">Все товары распродажи</a></div><?php endif?>
<?php $paging()?>

</div></div>
