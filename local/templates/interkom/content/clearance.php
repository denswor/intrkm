<?php
namespace Interkom;
if (!defined('IK_CONTENT')) exit;
?>
<?php if(defined('IK_CONTENT_REVIEW')):?><div class="content-review-note">Локальный просмотр данных уценки. Разделы в базе не активированы. Можно добавить в корзину, получить и оплатить только в магазине. Цена и описание особенности взяты из Битрикса; актуальность требует подтверждения.</div><?php endif?>
<?php if(!empty($c['reviewError'])):?><p><?=ch($c['reviewError'])?></p><?php endif?>
<?php if($c['detail']):?><div class="clearance-terms"><strong>Обратите внимание</strong><p>Перед покупкой осмотрите товар в магазине. Указанная причина уценки учитывается в цене. Права в отношении других, не оговорённых недостатков сохраняются.</p></div><?php endif?>
<?php if($c['detail']):$a=$c['detail'];?>
<article class="clearance-example clearance-real-detail">
<div class="clearance-real-gallery"><?php if($a['gallery']):foreach($a['gallery'] as $photo):?><img src="<?=ch($photo)?>" alt="<?=ch($a['name'])?>" loading="lazy"><?php endforeach;else:?><div class="clearance-no-photo"><?=$ic('package')?><span>Фото пока нет</span></div><?php endif?></div>
<div class="clearance-description"><span class="content-badge clearance">Уценка</span><h1><?=ch($a['name'])?></h1><p>Артикул <?=ch($a['article'])?></p><section class="clearance-real-reason"><h2>Причина уценки</h2><p><?=ch($a['reason'])?></p></section><strong class="clearance-real-price"><?=$money($a['price'])?></strong><p class="content-footnote">Фотографии и описание из существующей базы. Состояние экземпляра, комплектность и условия гарантии необходимо подтвердить.</p><section class="clearance-pickup-info"><h2>Где получить товар</h2><p>Магазин получения пока не подтверждён. Не приезжайте до подтверждения адреса.</p><a href="tel:+73512201888"><?=$ic('phone')?>+7 (351) 220-18-88</a></section><div class="clearance-purchase"><p>Покупка и оплата только в магазине после осмотра.</p><button class="primary" data-add="<?=$a['id']?>"><?=$ic('shopping-cart')?> В корзину</button></div><a class="secondary" href="<?=contentUrl('clearance')?>"><?=$ic('arrow-left')?>Вся уценка</a></div>
</article>
<?php else:?>
<?php if(defined('IK_CONTENT_REVIEW')):?><p class="clearance-price-example-note">В первой карточке зачёркнутая цена — пример оформления (+25% к текущей), а не прежняя цена из Битрикса.</p><?php endif?>
<div class="sale-intro clearance-intro"><div class="collection-copy"><span class="content-badge clearance">Уценка</span><h1>Товары с особенностями.<br>Все важные детали — до покупки.</h1><p><strong>Обратите внимание</strong><br>Перед покупкой осмотрите товар в магазине. Указанная причина уценки учитывается в цене. Права в отношении других, не оговорённых недостатков сохраняются.</p></div><div class="sale-total"><strong><?=ch($c['count'])?></strong><span>товаров в подборке</span></div></div>
<div class="ik-layout sale-sidebar-layout">
<form class="ik-filter sale-sidebar-filter" id="ik-sale-filter" method="get"><input type="hidden" name="page" value="clearance"><input type="hidden" name="view" value="<?=ch($c['view'])?>">
<button class="ik-toggle" type="button" aria-expanded="false"><?=$ic('sliders')?>Категории <?=$ic('chevron-down')?></button>
<div class="ik-panel"><div class="ik-scroll">
<h2 class="sale-sidebar-heading">Категории</h2>
<?php foreach($c['categories'] as $id=>$categoryName):$checked=in_array($id,$c['sections'],true);$n=$c['categoryCounts'][$id];?>
<label><input type="checkbox" name="sections[]" value="<?=$id?>" <?=$checked?'checked':''?> <?=$n===0&&!$checked?'disabled':''?>><span><?=ch($categoryName)?></span><small><?=$n?></small></label>
<?php endforeach?>
<div class="sale-sidebar-stock"><label><input type="checkbox" name="stock" value="1" <?=param('stock')==='1'?'checked':''?>><span>В наличии</span></label></div>
</div><div class="ik-apply"><button class="primary">Применить</button><a href="<?=contentUrl('clearance',['view'=>$c['view'],'sort'=>param('sort'),'size'=>$c['size']])?>">Сбросить</a></div></div></form>
<div class="ik-results">
<div class="ik-tools"><span class="clearance-result-count"><?=ch($c['count'])?> товаров в подборке</span>
<?php foreach(['sort'=>[''=>'По умолчанию','asc'=>'Сначала дешевле','desc'=>'Сначала дороже','name'=>'По названию'],'size'=>[12=>'По 12',24=>'По 24',48=>'По 48']] as $key=>$options):?>
<div class="ik-choice"><select form="ik-sale-filter" name="<?=$key?>" aria-label="<?=$key==='sort'?'Сортировка':'На странице'?>">
<?php foreach($options as $v=>$label):?><option value="<?=$v?>" <?=($key==='size'?(string)$c['size']:param($key))===(string)$v?'selected':''?>><?=$label?></option><?php endforeach?>
</select></div><?php endforeach?>
<?php $viewArgs=array_intersect_key($_GET,array_flip(['sections','stock','sort','size','p']));?>
<span class="clearance-view-switch" role="group" aria-label="Вид товаров">
<?php foreach(['grid'=>'Плитка','list'=>'Список'] as $v=>$label):?><a href="<?=contentUrl('clearance',['view'=>$v]+$viewArgs)?>" aria-label="<?=$label?>" aria-pressed="<?=$c['view']===$v?'true':'false'?>"><?=$ic($v)?></a><?php endforeach?></span></div>
<div class="ik-cards ik-<?=ch($c['view'])?> sale-cards clearance-cards">
<?php $detail=false;$buy=[];$clearanceReview=true;$cardEscape=__NAMESPACE__.'\\ch';$saleBadge=false;
foreach($c['clearanceItems'] as $id=>$item):$demoOldPrice=defined('IK_CONTENT_REVIEW')&&$id===array_key_first($c['clearanceItems'])?round($item['price']*1.25):null;$url=html_entity_decode(contentUrl('clearance',['id'=>$id]),ENT_QUOTES,'UTF-8');
require dirname(__DIR__).'/catalog-card.php';endforeach?>
</div>
<?php if(!$c['clearanceItems']):?><div class="content-empty"><h2>В этой подборке товаров пока нет</h2><a href="<?=contentUrl('clearance',['view'=>$c['view']])?>">Все товары уценки</a></div><?php endif?>
<?php $paging()?>

</div></div>

<?php endif?>
