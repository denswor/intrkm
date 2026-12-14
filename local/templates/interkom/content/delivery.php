<?php
namespace Interkom;
if (!defined('IK_CONTENT')) exit;
?>

<div class="delivery-layout"><div>
<div class="content-tabs" role="tablist" aria-label="Как получить заказ"><button role="tab" id="pickup-tab" aria-selected="true" aria-controls="pickup-panel" tabindex="0" data-delivery-tab="pickup"><?=$ic('map-pin')?>Самовывоз</button><button role="tab" id="courier-tab" aria-selected="false" aria-controls="courier-panel" tabindex="-1" data-delivery-tab="courier"><?=$ic('truck')?>Доставка</button></div>
<section id="pickup-panel" role="tabpanel" aria-labelledby="pickup-tab" data-delivery-panel="pickup">
<div class="delivery-intro"><span class="content-feature-icon"><?=$ic('shopping-bag')?></span><div><h2>Заберите в удобном магазине</h2><p>Выберите точку самовывоза при оформлении заказа.</p></div></div>
<ol class="content-steps"><li><b>1</b><div><h3>Оформите заказ</h3><p>Добавьте товары в корзину и укажите магазин получения.</p></div></li><li><b>2</b><div><h3>Дождитесь подтверждения</h3><p>Перед поездкой убедитесь, что заказ готов к выдаче.</p></div></li><li><b>3</b><div><h3>Получите и оплатите</h3><p>В магазине можно оплатить наличными или банковской картой.</p></div></li></ol>
<a class="secondary" href="<?=contentUrl('shops')?>">Адреса и часы работы <?=$ic('arrow-right')?></a>
</section>
<section id="courier-panel" role="tabpanel" aria-labelledby="courier-tab" data-delivery-panel="courier" hidden>
<div class="delivery-intro"><span class="content-feature-icon"><?=$ic('truck')?></span><div><h2>Доставка по Челябинску</h2><p>Адрес и способ получения указываются при оформлении.</p></div></div>
<dl class="delivery-terms"><div><dt>Заказ более 3 000 ₽</dt><dd>Бесплатная доставка по городу*</dd></div><div><dt>Заказ до 3 000 ₽ включительно</dt><dd>Условия нужно подтвердить</dd></div><div><dt>Когда привезут</dt><dd>После подтверждения заказа</dd></div><div><dt>Оплата при доставке</dt><dd>Наличными*</dd></div></dl>
<p class="content-footnote">* Так указано на существующей странице доставки. Актуальность тарифа, границы зоны и сроки требуют подтверждения перед запуском.</p>
</section>
<section class="payment-section"><h2>Способы оплаты</h2><div class="payment-options"><article><?=$ic('credit-card')?><h3>В магазине</h3><p>Банковская карта или наличные при получении.</p></article><article><?=$ic('truck')?><h3>Курьеру</h3><p>Наличными — по опубликованным условиям.</p></article><article class="payment-future"><?=$ic('lock')?><h3>На сайте</h3><p>Онлайн-оплата пока не подключена.</p><span class="content-badge neutral">Планируется</span></article></div></section>
<section class="content-faq"><h2>Перед заказом</h2><details><summary>Когда можно забирать заказ? <?=$ic('chevron-down')?></summary><p>После подтверждения готовности. Наличие на витрине и готовность собранного заказа — разные состояния.</p></details><details><summary>Можно ли получить заказ в другом городе? <?=$ic('chevron-down')?></summary><p>Магазины есть в Челябинске, Копейске, Троицке и Перми. Условия доставки за пределы Челябинска нужно согласовать отдельно.</p></details><details><summary>Где посмотреть статус заказа? <?=$ic('chevron-down')?></summary><p>В личном кабинете — состав, сумма и текущий этап заказа.</p><a href="#account">Открыть личный кабинет <?=$ic('arrow-right')?></a></details></section>
</div><aside class="delivery-aside"><h3>Нужна помощь?</h3><p>Поможем разобраться с получением заказа.</p><a href="tel:+73512201888">+7 (351) 220-18-88</a><a href="<?=contentUrl('shops')?>">Найти магазин <?=$ic('arrow-right')?></a><div class="content-review-note">Для согласования<br>Здесь собраны действующие тексты сайта. Тариф доставки и способы оплаты нужно подтвердить с заказчиком.</div></aside></div>
