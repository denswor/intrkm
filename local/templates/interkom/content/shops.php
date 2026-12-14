<?php
namespace Interkom;
if (!defined('IK_CONTENT')) exit;
?>
<div class="content-tabs" role="navigation" aria-label="Город"><?php foreach($c['cities'] as $id=>$name):?><a href="<?=contentUrl('shops',['city'=>$id])?>" <?=$id===$c['city']?'aria-current="page"':''?>><?=ch($name)?></a><?php endforeach?></div>
<div class="shop-mobile-switch" role="group" aria-label="Представление магазинов"><button data-shop-view="list" aria-pressed="true"><?=$ic('list')?>Список</button><button data-shop-view="map" aria-pressed="false"><?=$ic('map')?>Карта</button></div>
<div class="content-shops" data-shop-layout data-view="list">
<div class="shop-map">
<?php if($c['city']===109):
$positions=[101988=>[47.4,77.8],27582=>[63.7,20],93423=>[36.3,17.7],179245=>[37.5,41.5],72090=>[53.46,17.4]];
?>
<div class="content-map-layer"><img class="local-map" src="/local/templates/ik_preview/dist/home1.png" alt="Карта Челябинска" width="850" height="296">
<?php $n=0;foreach($c['shops'] as $id=>$shop):$n++;[$x,$y]=$positions[$id]??[50,50];?>
<button style="left:<?=$x?>%;top:<?=$y?>%" data-content-shop="<?=$id?>" aria-label="<?=ch($shop['address'])?>" aria-pressed="<?=$id===$c['selected']?'true':'false'?>"><?=$n?></button>
<?php endforeach?></div><a class="map-credit" href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">© OpenStreetMap contributors</a>
<?php else:?>
<div class="map-other"><?=$ic('map')?><h2><?=ch($c['cities'][$c['city']])?></h2><p>Выберите магазин в списке. Точный маршрут откроется по кнопке ниже.</p><span>Интерактивная карта для этого города — следующий этап</span></div>
<?php endif?>
<div class="map-caption"><?=$ic('map-pin')?><span><?=count($c['shops'])?> <?=count($c['shops'])===1?'магазин':'магазинов'?> · <?=ch($c['cities'][$c['city']])?></span></div>
</div>
<div class="shop-list" role="group" aria-label="Магазины в выбранном городе">
<?php $n=0;foreach($c['shops'] as $id=>$shop):$n++;?>
<button class="shop-row" data-content-shop="<?=$id?>" aria-pressed="<?=$id===$c['selected']?'true':'false'?>"><span class="shop-number"><?=$n?></span><span class="shop-row-copy"><strong><?=ch($shop['address'])?></strong><small><?=ch($shop['hours'])?></small></span><?=$ic('chevron-right')?></button>
<?php endforeach?></div></div>
<?php foreach($c['shops'] as $id=>$shop):?>
<section class="shop-detail" data-content-shop-detail="<?=$id?>" <?=$id!==$c['selected']?'hidden':''?>>
<div class="shop-detail-photo"><?php if($shop['photo']):?><img src="<?=ch($shop['photo'])?>" alt="Магазин <?=ch($shop['address'])?>" loading="lazy"><?php else:?><?=$ic('image')?><span>Фотография магазина пока не добавлена</span><?php endif?></div>
<div class="shop-detail-copy"><span class="content-eyebrow"><?=ch($c['cities'][$c['city']])?></span><h2><?=ch($shop['address'])?></h2><dl><dt><?=$ic('clock')?>Режим работы</dt><dd><?=ch($shop['hours'])?></dd><?php if($shop['phone']):?><dt><?=$ic('phone')?>Телефон</dt><dd><?=ch($shop['phone'])?></dd><?php endif?></dl>
<?php if(preg_match('/^([\d.]+),([\d.]+)$/',$shop['coords'],$coord)):?>
<a class="primary" href="<?=ch('https://yandex.ru/maps/?rtext=~'.$coord[1].','.$coord[2].'&rtt=auto')?>" target="_blank" rel="noopener"><?=$ic('navigation')?>Построить маршрут</a>
<?php endif?><a class="content-inline" href="/catalog/">Выбрать товары <?=$ic('arrow-right')?></a></div></section>
<?php endforeach?>
