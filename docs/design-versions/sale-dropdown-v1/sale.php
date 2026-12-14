<?php
namespace Interkom;
if (!defined('IK_CONTENT')) exit;
?>
<div class="sale-intro"><div><span class="content-badge sale"><?=$ic('tag')?>Распродажа</span><h1>Выгодные покупки<br>без лишнего поиска</h1><p>Только товары с отметкой «Распродажа». Категории, сортировка и наличие сужают эту подборку.</p></div><div class="sale-total"><strong><?=ch($c['count'])?></strong><span><?=($c['count']%100>=11&&$c['count']%100<=14)?'товаров':([1=>'товар',2=>'товара',3=>'товара',4=>'товара'][$c['count']%10]??'товаров')?> в подборке</span></div></div>
<form class="sale-filter" id="ik-sale-filter" method="get"><input type="hidden" name="page" value="sale">
<div class="sale-category-controls">
<details class="sale-category-select"><summary aria-label="Категории" role="button"><span>Категории</span><b data-sale-category-count aria-live="polite"><?=count($c['sections'])?:'Все'?></b><?=$ic('chevron-down')?></summary><div class="sale-category-options">
<?php foreach($ikTree[0]['children'] as $id):$checked=in_array($id,$c['sections'],true);$n=$c['categoryCounts'][$id];?>
<label><input type="checkbox" name="sections[]" value="<?=$id?>" <?=$checked?'checked':''?> <?=$n===0&&!$checked?'disabled':''?>><span><?=ch($ikTree[$id]['name'])?></span><small><?=$n?></small></label>
<?php endforeach?>
</div></details><button class="primary">Применить</button>
<label class="sale-stock"><input type="checkbox" name="stock" value="1" <?=param('stock')==='1'?'checked':''?>> В наличии</label>
<?php if($c['sections']||param('stock')==='1'):?><a class="sale-reset" href="<?=contentUrl('sale',['sort'=>param('sort'),'size'=>$c['size']])?>">Сбросить <?=$ic('x')?></a><?php endif?>
</div>
<div class="ik-tools">
<?php foreach(['sort'=>[''=>'По умолчанию','asc'=>'Сначала дешевле','desc'=>'Сначала дороже','name'=>'По названию'],'size'=>[12=>'По 12',24=>'По 24',48=>'По 48']] as $key=>$options):?>
<div class="ik-choice"><select name="<?=$key?>" aria-label="<?=$key==='sort'?'Сортировка':'На странице'?>">
<?php foreach($options as $v=>$label):?><option value="<?=$v?>" <?=($key==='size'?(string)$c['size']:param($key))===(string)$v?'selected':''?>><?=$label?></option><?php endforeach?>
</select></div><?php endforeach?>
</div></form>
<div class="ik-cards ik-grid sale-cards">
<?php $detail=false;$buy=$ikBuy;$cardEscape=__NAMESPACE__.'\\ch';$saleBadge=true;
foreach($c['ids'] as $id):$item=$itemMap[$id]??null;if(!$item)continue;$url=$item['url'];
require dirname(__DIR__).'/catalog-card.php';endforeach?>
</div>
<?php if(!$c['ids']):?><div class="content-empty"><h2>В этой подборке товаров пока нет</h2><a href="<?=contentUrl('sale')?>">Все товары распродажи</a></div><?php endif?>
<?php $paging()?>
