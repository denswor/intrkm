<?php
namespace Interkom;
if (!defined('IK_CATALOG') || !$productDetail) return;
$id=$productDetail['id'];
$item=$items[$id] ?? null;
if (!$item) return;
$money=static fn($n)=>number_format($n,fmod($n,1)?2:0,',',' ').' ₽';
$specs=static function($facts) { ?>
<dl><?php foreach($facts as [$name,$value]): ?><div><dt><?=h($name)?></dt><dd><?=h($value)?></dd></div><?php endforeach?></dl>
<?php };
$buyButton=static function($id) use($buy,$icons) {
    if(in_array($id,$buy,true)): ?><button class="primary" data-add="<?=$id?>"><?=$icons['shopping-cart']?>В корзину</button>
    <?php else:?><span class="unavailable">Недоступно для заказа</span><?php endif;
};
?>
<div class="ik-product" data-detail-id="<?=$id?>">
<?php if($item['article']):?><small class="sku">Артикул <?=h($item['article'])?></small><?php endif?>
<div class="detail">
<div class="gallery">
<?php if($productDetail['gallery']):?>
<button data-detail-zoom aria-label="Увеличить фотографию <?=h($item['name'])?>">
<img data-gallery-image src="<?=h($productDetail['gallery'][0])?>" alt="<?=h($item['name'])?>" fetchpriority="high"><?=$icons['zoom-in']?>
</button>
<?php if(count($productDetail['gallery'])>1):?><div class="ik-thumbs" aria-label="Фотографии товара">
<?php foreach($productDetail['gallery'] as $i=>$photo):?>
<button data-gallery-photo="<?=h($photo)?>" aria-label="Фотография <?=$i+1?>" aria-pressed="<?=$i===0?'true':'false'?>"><img loading="lazy" src="<?=h($photo)?>" alt=""></button>
<?php endforeach?></div><?php endif?>
<?php else:?><div class="no-photo"><?=$icons['package']?>Фото пока нет</div><?php endif?>
</div>
<div class="spec"><h3>Ключевые характеристики</h3>
<?php if($productDetail['facts']): $specs(array_slice($productDetail['facts'],0,6)); else:?>
<p>Характеристики пока не указаны.</p><?php endif?>
<button class="text-btn" data-detail-jump="1">Все характеристики <?=$icons['chevron-right']?></button>
<p><?=$icons['info']?>Перед покупкой сверьте характеристики и совместимость с вашим автомобилем.</p>
</div>
<div class="buy">
<div class="ik-detail-price"><button data-stores="<?=$id?>"><?=$icons['box']?><span>Наличие<br>в магазинах</span></button><strong><?=$money($item['price'])?></strong></div>
<div class="status"><small data-detail-current>Выберите магазин для проверки наличия</small></div>
<div class="buyline"><div class="counter" data-detail-counter>
<button data-detail-step="-1" aria-label="Уменьшить количество" disabled><?=$icons['minus']?></button>
<output aria-live="polite">1</output>
<button data-detail-step="1" aria-label="Увеличить количество"><?=$icons['plus']?></button></div>
<?php $buyButton($id)?></div>
<button class="pickup" data-city><?=$icons['map-pin']?><span data-detail-picked>Выбрать магазин</span><em>Изменить</em></button>
<h3>Варианты получения</h3><span><?=$icons['shopping-bag']?>Самовывоз из магазина</span>
<a href="/info/usloviya-dostavki.php"><?=$icons['truck']?>Условия доставки</a>
<button data-help><?=$icons['help-circle']?>Задать вопрос</button>
</div></div>
<div class="tabs detail-tabs" role="tablist" aria-label="Информация о товаре">
<?php foreach(['Описание','Характеристики','Наличие и получение','Отзывы'] as $n=>$label):?>
<button role="tab" id="product-tab-<?=$n?>" aria-controls="product-panel-<?=$n?>" aria-selected="<?=$n===0?'true':'false'?>" aria-pressed="<?=$n===0?'true':'false'?>" tabindex="<?=$n===0?'0':'-1'?>" data-detail-tab="<?=$n?>"><?=$label?></button>
<?php endforeach?></div>
<div class="ik-detail-panels">
<section id="product-panel-0" role="tabpanel" tabindex="0" aria-labelledby="product-tab-0" data-detail-panel="0">
<div class="description"><?php if($productDetail['description']!==''):?><?=nl2br(h($productDetail['description']))?><?php else:?>Описание пока не добавлено. Основные сведения доступны во вкладке «Характеристики».<?php endif?></div>
</section>
<section id="product-panel-1" role="tabpanel" tabindex="0" aria-labelledby="product-tab-1" data-detail-panel="1" hidden>
<?php if($productDetail['facts']): $specs($productDetail['facts']); else:?><p>Характеристики пока не указаны.</p><?php endif?>
</section>
<section id="product-panel-2" role="tabpanel" tabindex="0" aria-labelledby="product-tab-2" data-detail-panel="2" hidden>
<p><button class="text-btn" data-city><?=$icons['map-pin']?><span data-detail-picked>Выбрать магазин</span><?=$icons['chevron-down']?></button></p>
</section>
<section id="product-panel-3" role="tabpanel" tabindex="0" aria-labelledby="product-tab-3" data-detail-panel="3" hidden><p>Отзывы о товаре пока недоступны.</p></section>
</div>
<section class="ik-product-stock"><h2>Наличие в магазинах</h2><div data-detail-inventory></div></section>
<?php if($productDetail['related']):?>
<section class="related"><h2>Похожие товары</h2><div class="triplet">
<?php foreach($productDetail['related'] as $otherId):
$other=$items[$otherId] ?? null;if (!$other) continue;?>
<div class="compact"><a href="<?=h($other['url'])?>" aria-label="<?=h($other['name'])?>">
<?php if($other['photo']):?><img loading="lazy" src="<?=h($other['photo'])?>" alt="<?=h($other['name'])?>"><?php else:?><span class="no-photo">Фото пока нет</span><?php endif?></a>
<div><a href="<?=h($other['url'])?>"><strong><?=h($other['name'])?></strong></a><b><?=$money($other['price'])?></b><button class="location" data-stores="<?=$otherId?>"><?=$icons['box']?>Наличие в магазинах</button><?php $buyButton($otherId)?></div>
</div>
<?php endforeach?></div></section>
<?php endif?>
<div class="sticky" hidden><b><?=$money($item['price'])?></b><?php $buyButton($id)?></div>
</div>
