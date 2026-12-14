<?php
namespace Interkom;
if (!defined('IK_STOREFRONT')) exit;
?>
<article class="ik-card" data-product="<?=$id?>">
<?php if(!empty($clearanceReview)):?><span class="ik-sale-badge ik-clearance-badge">Уценка</span><?php elseif(!empty($saleBadge)):?><span class="ik-sale-badge">Распродажа</span><?php endif?>
<a class="ik-img" href="<?=$cardEscape($url)?>" aria-label="<?=$cardEscape($item['name'])?>">
<?php if ($item['photo']):?><img loading="lazy" src="<?=$cardEscape($item['photo'])?>" alt="<?=$cardEscape($item['name'])?>"><?php else:?><?=$icons['package']?>Фото пока нет<?php endif?>
</a>
<div class="ik-info">
<?php if (!$detail):?><h3><a href="<?=$cardEscape($url)?>"><?=$cardEscape($item['name'])?></a></h3><?php endif?>
<dl><?php foreach(['article'=>'Артикул','brand'=>'Бренд','volume'=>'Объём','viscosity'=>'Вязкость'] as $k=>$label):
if ($item[$k]==='') continue;?>
<dt><?=$label?></dt><dd><?=$cardEscape($item[$k])?></dd>
<?php endforeach?></dl>
<?php if(!empty($clearanceReview)):?><div class="ik-defect"><span>Причина уценки</span><p><?=$cardEscape($item['reason'])?></p></div><?php endif?>
</div>
<div class="ik-buy"><strong class="<?=!empty($clearanceReview)&&!empty($demoOldPrice)?'ik-price-example':''?>"><?php if(!empty($clearanceReview)&&!empty($demoOldPrice)):?><s title="Пример прежней цены, не данные Битрикса"><?=number_format($demoOldPrice,0,',',' ')?> ₽</s><?php endif?><span><?=number_format($item['price'],fmod($item['price'],1)?2:0,',',' ')?> ₽</span></strong>
<?php if(!empty($clearanceReview)):?><button type="button" class="ik-store-only" data-clearance-location><?=$icons['map-pin']?><span>Оплата и получение<br>в магазине</span></button><button class="primary" data-add="<?=$id?>"><?=$icons['shopping-cart']?> В корзину</button>
<?php else:?>
<button data-stores="<?=$id?>"><?=$icons['box']?><span>Наличие<br>в магазинах</span></button>
<?php if (in_array($id,$buy,true)):?><button class="primary" data-add="<?=$id?>"><?=$icons['shopping-cart']?> В корзину</button>
<?php else:?><span>Недоступно для заказа</span><?php endif?>
<?php endif?>
</div></article>
