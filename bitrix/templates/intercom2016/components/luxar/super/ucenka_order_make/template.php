<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(false);
?>
<div class="ucenka_cart">

	<? $APPLICATION->IncludeComponent(
		'luxar:super',
		'cart_steps',
		[
			'STEP' => 2,
			'HIDE_3_STEP' => 'Y',
			'URL_1' => '/catalog/utsenennye-tovary/order/',
			'URL_2' => '/catalog/utsenennye-tovary/order/make/',
		]
	) ?>

    <?if(count($arResult['ITEMS']) > 0):?>

    <div id="basket_form_container">
        <div class="bx_ordercart">
            <div id="basket_items_list">
                <div class="bx_ordercart_order_table_container">
                    <table id="basket_items">
                        <thead>
                        <tr>
                            <td class="item">
                                <div>Товары</div>
                            </td>
                            <td class="price">
                                <div>Адрес хранения</div>
                            </td>
                            <td class="custom">
                                <div>Количество</div>
                            </td>
                            <td class="custom">
                                <div>Сумма</div>
                            </td>
                        </tr>
                        </thead>

                        <tbody>
                        <?foreach ($arResult['ITEMS'] as $arItem):?>
                        <tr>
                            <td class="itemphoto">
                                <div class="bx_ordercart_photo_container">
                                    <a href="<?=$arItem['DETAIL_PAGE_URL']?>" target="_blank">
                                        <div class="bx_ordercart_photo">
                                            <img src="<?=$arItem['PREVIEW_PICTURE']['src']?>" alt="" style="max-height: 100%; max-width: 100%;">
                                        </div>
                                    </a></div>
                                <div class="item">
                                    <div class="bx_ordercart_itemtitle">
                                        <a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a>
                                    </div>
                                </div>
                            </td>
                            <td class="price">
                                <div class="current_price">
                                    <?=$arItem['PROPERTY_MESTO_KHRANENIYA_VALUE']?>
                                </div>
                            </td>
                            <td class="custom">
                                <span>:</span>
                                <div class="centered">
	                                <?=$arItem['COUNT']?>
                                </div>
                            </td>
                            <td class="custom">
                                <span>:</span>
                                <div class="item_sum">
                                    <?=number_format($arItem['SUM'], 2, ',', ' ')?> <span>руб</span></div>
                            </td>
                        </tr>
                        <?endforeach;?>
                        </tbody>
                    </table>
                </div>

                <div class="bx_ordercart_order_pay">

                    <div class="bx_ordercart_order_pay_left" id="coupons_block">

                        Пункт выдачи: г. Челябинск, ул. Блюхера, д. 101

                    </div>
                    <div class="bx_ordercart_order_pay_right">
                        <div class="bx_ordercart_order_pay_title">Итого</div>
                        <table class="bx_ordercart_order_sum">
                            <tbody><tr>
                                <td>Товаров на:</td>
                                <td>
                                    <?=number_format($arResult['SUM'], 2, ',', ' ')?>  <span>руб</span>						</td>
                            </tr>
                            <tr class="itog">
                                <td class="fwb">Всего к оплате</td>
                                <td class="fwb">
                                    <?=number_format($arResult['SUM'], 2, ',', ' ')?>&nbsp;&nbsp;<span>руб</span>
                                </td>
                            </tr>

                            </tbody></table>
                        <div style="clear:both;"></div>
                    </div>
                    <div style="clear:both;"></div>
                </div>

                <div class="bx_ordercart_order_pay_center">
                    <a href="#" onclick="window.print(); return false;" class="btn" target="_self">Распечатать заказ</a>
                </div>
            </div>
        </div>
    </div>


    <?else:?>
    <?ShowError('Ваша Корзина пуста')?>
    <?endif?>
</div>