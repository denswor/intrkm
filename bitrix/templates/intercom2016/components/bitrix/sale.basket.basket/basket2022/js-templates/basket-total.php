<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @var array $arParams
 */
?>


<script id="basket-total-template" type="text/html">
	<div class="basket-checkout-container" data-entity="basket-checkout-aligner">
		<?
		if ($arParams['HIDE_COUPON'] !== 'Y')
		{
			?>
			<div class="basket-coupon-section">
                <?
                if ($arParams['HIDE_COUPON'] !== 'Y')
                {
                    ?>
                    <div class="basket-coupon-alert-section">
                        <div class="basket-coupon-alert-inner">
                            {{#COUPON_LIST}}
                            <div class="basket-coupon-alert text-{{CLASS}}">
						<span class="basket-coupon-text">
							<strong>{{COUPON}}</strong> - <?=Loc::getMessage('SBB_COUPON')?> {{JS_CHECK_CODE}}
							{{#DISCOUNT_NAME}}({{DISCOUNT_NAME}}){{/DISCOUNT_NAME}}
						</span>
                                <span class="close-link" data-entity="basket-coupon-delete" data-coupon="{{COUPON}}">
							<?=Loc::getMessage('SBB_DELETE')?>
						</span>
                            </div>
                            {{/COUPON_LIST}}
                        </div>
                    </div>
                    <?
                }
                ?>

				<div class="basket-coupon-block-field">
					<div class="basket-coupon-block-field-description">
						<?=Loc::getMessage('SBB_COUPON_ENTER')?>:
					</div>
					<div class="form">
						<div class="form-group" style="position: relative;">
							<input type="text" class="form-control" id="" placeholder="" data-entity="basket-coupon-input">
							<span class="basket-coupon-block-coupon-btn"></span>
						</div>
					</div>
				</div>

              <button class="clear_cart btn">Очистить корзину</button>
			</div>
			<?
		}
		?>
		<div class="basket-checkout-section">

            {{#DISABLE_CHECKOUT}}
            <div class="basket-checkout-section-alert">Пожалуйста, выберите другой магазин,<br>
                либо удалите этот товар из корзины.</div>
            {{/DISABLE_CHECKOUT}}

			<div class="basket-checkout-section-inner">
				<?/*
                <div class="basket-checkout-block basket-checkout-block-total">
					<div class="basket-checkout-block-total-inner">
						<div class="basket-checkout-block-total-title"><?=Loc::getMessage('SBB_TOTAL')?>:</div>
						<div class="basket-checkout-block-total-description">
							{{#WEIGHT_FORMATED}}
								<?=Loc::getMessage('SBB_WEIGHT')?>: {{{WEIGHT_FORMATED}}}
								{{#SHOW_VAT}}<br>{{/SHOW_VAT}}
							{{/WEIGHT_FORMATED}}
							{{#SHOW_VAT}}
								<?=Loc::getMessage('SBB_VAT')?>: {{{VAT_SUM_FORMATED}}}
							{{/SHOW_VAT}}
						</div>
					</div>
				</div>
                */?>
				<div class="basket-checkout-block basket-checkout-block-total-price">
					<div class="basket-checkout-block-total-price-inner">
                        <div class="itogo">Итого:</div>
                        <div class="itogo__flex">

                            <div class="title">Товаров на:</div>
                            <div class="value">
                                <?/*{{#SHOW_OLD_PRICE}}
                                <div class="basket-coupon-block-total-price-old">
                                    {{{PRICE_WITHOUT_DISCOUNT_FORMATED}}}
                                </div>
                                {{/SHOW_OLD_PRICE}}*/?>

                                <div class="basket-coupon-block-total-price-current" data-entity="basket-total-price">
                                    {{{PRICE_WITHOUT_DISCOUNT_FORMATED}}}
                                </div>
                            </div>


                        </div>

                        {{#SHOW_OLD_PRICE}}
                        <div class="itogo__flex">
                            <div class="title"><?=Loc::getMessage('SBB_BASKET_ITEM_ECONOMY')?>:</div>
                            <div class="basket-coupon-block-total-price-current value" style="white-space: nowrap;" data-entity="basket-total-price">
                                {{{DISCOUNT_PRICE_FORMATED}}}
                            </div>
                        </div>
                        {{/SHOW_OLD_PRICE}}

                        <div class="itogo__flex">
                            <div class="title_big">Всего к оплате:</div>
                            <div class="value_big" data-entity="basket-total-price">{{{PRICE_FORMATED}}}</div>
                        </div>

					</div>
				</div>

				<div class="basket-checkout-block basket-checkout-block-btn">
                    {{#WITH_CONFIRM}}
					<button class="btn{{#DISABLE_CHECKOUT}} disabled{{/DISABLE_CHECKOUT}}"{{^DISABLE_CHECKOUT}} onclick="openCheckoutWindow();" {{/DISABLE_CHECKOUT}}>
						<?=Loc::getMessage('SBB_ORDER')?>
					</button>
                    {{/WITH_CONFIRM}}

                    {{^WITH_CONFIRM}}
                    <button class="btn{{#DISABLE_CHECKOUT}} disabled{{/DISABLE_CHECKOUT}}"{{^DISABLE_CHECKOUT}} data-entity="basket-checkout-button"" {{/DISABLE_CHECKOUT}}>
                    <?=Loc::getMessage('SBB_ORDER')?>
                    </button>
                    {{/WITH_CONFIRM}}
				</div>


                {{^DISABLE_CHECKOUT}}
                    {{#WITH_CONFIRM}}
                    <div id="checkout_content" style="display: none;">

                        <div class="map-item-container">
                            <div class="map-image"><img src="{{{SHOP_PICTURE}}}" alt="" loading="lazy"></div>
                            <div class="map-title">{{{SHOP_NAME}}}</div>
                            <div class="map-props">
                                <div><b>Телефон:</b> {{{SHOP_PHONE}}}</div>
                                <div><b>Режим работы:</b> {{{SHOP_TIME}}} </div>
                            </div>
                            <br clear="all">
                        </div>

                        <div class="popup-window-buttons">
                            <button class="btn btn-mid btn-red" data-entity="basket-checkout-button">Да</button>
                            <button class="btn btn-mid btn-black" onclick="closeCheckoutWindow();">Выбрать другой</button>
                        </div>
                    </div>
                    {{/WITH_CONFIRM}}
                {{/DISABLE_CHECKOUT}}
			</div>
		</div>
	</div>


    {{#HAS_PROMO}}
    {{#AR_PROMO_IMG}}
    <div id="popup-cart" style="display: none">
        <a href="{{{AR_PROMO_SRC}}}"><img src="{{{AR_PROMO_IMG}}}" alt="Баннер акции"></a>
    </div>
    {{/AR_PROMO_IMG}}
    {{/HAS_PROMO}}
</script>

<script>
    var firedPageStart = false;

    window.addEventListener('scroll', () => {
        $('.clear_cart').click(function () {
            $('.basket-item-actions-remove').click();
        });
        if (firedPageStart === true) {
            return false;
        }
        firedPageStart = true;
        setTimeout(() => {
            if ($('#popup-cart').length) {
                $.fancybox.open({
                    src  : '#popup-cart',
                    type : 'inline',
                });
            }
        }, 3000);
    });




</script>