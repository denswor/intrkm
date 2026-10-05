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
			'STEP' => 1,
			'HIDE_3_STEP' => 'Y',
			'URL_1' => '/catalog/utsenennye-tovary/order/',
			'URL_2' => '/catalog/utsenennye-tovary/order/make/',
		]
	) ?>

    <?if(count($arResult['ITEMS']) > 0):?>

    <form method="post" name="basket_form" id="ucenka_basket_form">
		<?= bitrix_sessid_post() ?>
        <input type="hidden" name="action" value="update">

        <div id="basket_form_container">
            <div class="bx_ordercart">
                <div id="basket_items_list">
                    <div class="bx_ordercart_order_table_container">
                        <table id="basket_items">
                            <thead>
                            <tr>
                                <td class="item" id="col_NAME">
                                    <div>Товары</div>
                                </td>
                                <td class="price" id="col_PRICE">
                                    <div>Цена</div>
                                </td>
                                <td class="custom" id="col_QUANTITY">
                                    <div>Количество</div>
                                </td>
                                <td class="custom" id="col_SUM">
                                    <div>Сумма</div>
                                </td>
                                <td class="custom" id="col_PREVIEW_PICTURE">
                                    <div></div>
                                </td>
                            </tr>
                            </thead>

                            <tbody>
                            <?foreach ($arResult['ITEMS'] as $arItem):?>
                            <tr>
                                <td class="itemphoto">
                                    <div class="bx_ordercart_photo_container">
                                        <a href="?action=delete&amp;id=<?=$arItem['ID']?>&amp;<?=bitrix_sessid_get()?>" class="delete_item"></a>

                                        <a href="<?=$arItem['DETAIL_PAGE_URL']?>" target="_blank">
                                            <div class="bx_ordercart_photo"
                                                 style="background-image:url('<?=$arItem['PREVIEW_PICTURE']['src']?>')"></div>
                                        </a></div>
                                    <div class="item">
                                        <div class="bx_ordercart_itemtitle">
                                            <a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a>
                                        </div>
                                    </div>
                                </td>
                                <td class="price">
                                    <div class="current_price">
                                        <?=number_format($arItem['PRICE'], 2, ',', ' ')?> <span>руб</span>
                                    </div>
                                </td>
                                <td class="custom">
                                    <span>:</span>
                                    <div class="centered">
                                        <table cellspacing="0" cellpadding="0" class="counter" align="center">
                                            <tbody>
                                            <tr>
                                                <td>
                                                    <div class="basket_quantity_control">
                                                        <a href="javascript:void(0);" class="minus"
                                                           onclick="ucenka.setQuantity(<?=$arItem['ID']?>, 1, 'down');"></a>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="text" size="3" id="QUANTITY_INPUT_<?=$arItem['ID']?>"
                                                           name="QUANTITY_INPUT_<?=$arItem['ID']?>" maxlength="18" min="0" max="1"
                                                           step="1" style="max-width: 50px" value="<?=$arItem['COUNT']?>"
                                                           onchange="ucenka.updateQuantity(<?=$arItem['ID']?>, this)">
                                                </td>
                                                <td>
                                                    <div class="basket_quantity_control">
                                                        <a href="javascript:void(0);" class="plus"
                                                           onclick="ucenka.setQuantity(<?=$arItem['ID']?>, 1, 'up');"></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <input type="hidden" id="QUANTITY_<?=$arItem['ID']?>" name="QUANTITY_<?=$arItem['ID']?>" value="<?=$arItem['COUNT']?>">
                                    <input type="hidden" name="items[]" value="<?=$arItem['ID']?>">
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
                            <p>Обращаем Ваше внимание, что товар можно забрать только путем самовывоза с пункта выдачи:<br><strong>г. Челябинск, ул. Блюхера, д. 101</strong></p>
                            <p>Товар не резервируется.</p>
                        </div>
                        <div class="bx_ordercart_order_pay_right">
                            <div class="bx_ordercart_order_pay_title">Итого</div>
                            <table class="bx_ordercart_order_sum">
                                <tbody><tr>
                                    <td>Товаров на:</td>
                                    <td id="allSum_wVAT_FORMATED">
	                                    <?=number_format($arResult['SUM'], 2, ',', ' ')?>  <span>руб</span>						</td>
                                </tr>
                                <tr class="itog">
                                    <td class="fwb">Всего к оплате</td>
                                    <td class="fwb" id="allSum_FORMATED">
	                                    <?=number_format($arResult['SUM'], 2, ',', ' ')?>&nbsp;&nbsp;<span>руб</span>						</td>
                                </tr>

                                </tbody></table>
                            <div style="clear:both;"></div>
                        </div>
                        <div style="clear:both;"></div>
                    </div>

                    <div class="bx_ordercart_order_pay_center">
                        <a href="/catalog/utsenennye-tovary/order/make/" class="btn" target="_self">Оформить заказ</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <?else:?>
    <?ShowError('Ваша Корзина пуста')?>
    <?endif?>
</div>