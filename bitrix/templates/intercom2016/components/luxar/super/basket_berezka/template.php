<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
$this->setFrameMode(true);
?>
<?
$this->addExternalCss('/bitrix/css/main/bootstrap.css');
?>
<?if(count($arResult['BASKET']) > 0):?>
<div class="row">
    <div class="col-xs-12">
        <div class="basket-items-list-wrapper basket-items-list-wrapper-height-fixed basket-items-list-wrapper-compact" id="basket-items-list-wrapper">
            <div class="basket-items-list-container" id="basket-items-list-container">
                <form id="basket-items-form">
                    <div class="basket-items-list" id="basket-item-list">
                    <table class="basket-items-list-table" id="basket-item-table">
                        <thead>
                            <tr>
                                <th>Товары</th>
                                <th>Цена</th>
                                <th>Количество</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?
                            foreach ($arResult['BASKET'] as $arBasket):
                                $img = SITE_TEMPLATE_PATH.'/components/bitrix/sale.basket.basket/basket2022/images/no_photo.png';
                                if (
                                    !empty($arBasket['PRODUCT']['PREVIEW_PICTURE'])
                                    && is_file($_SERVER['DOCUMENT_ROOT'].$arBasket['PRODUCT']['PREVIEW_PICTURE']['SRC'])
                                ) {
                                    $img = $arBasket['PRODUCT']['PREVIEW_PICTURE']['SRC'];
                                }
                                ?>
                            <tr class="basket-items-list-item-container" id="basket-item-<?=$arBasket['BASKET_ID']?>" data-entity="basket-item" data-id="<?=$arBasket['BASKET_ID']?>">
                                <td class="basket-items-list-item-descriptions">

                                    <div class="basket-item-block-actions">
                                        <span class="basket-item-actions-remove" data-entity="basket-item-delete"></span>
                                    </div>

                                    <div class="basket-items-list-item-descriptions-inner" id="basket-item-height-aligner-<?=$arBasket['BASKET_ID']?>">
                                        <div class="basket-item-block-image">
                                            <a href="<?=$arBasket['PRODUCT']['DETAIL_PAGE_URL']?>" class="basket-item-image-link">
                                                <img class="basket-item-image" alt="" src="<?=$img?>">
                                            </a>
                                        </div>
                                        <div class="basket-item-block-info">
                                            <h2 class="basket-item-info-name">
                                                <a href="<?=$arBasket['PRODUCT']['DETAIL_PAGE_URL']?>" class="basket-item-info-name-link">
                                                    <span data-entity="basket-item-name"><?=$arBasket['NAME']?></span>
                                                </a>
                                            </h2>
                                        </div>
                                    </div>
                                </td>
                                <td class="basket-items-list-item-price basket-items-list-item-price-for-one hidden-xs">
                                    <div class="basket-item-block-price">
                                        <div class="basket-item-price-current">
                                            <span class="basket-item-price-current-text" id="basket-item-price-<?=$arBasket['BASKET_ID']?>">
                                                <?=number_format($arBasket['PRICE'], 0, '', '&nbsp;')?> <span>руб</span>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="basket-items-list-item-amount">
                                    <div class="basket-item-block-amount" data-entity="basket-item-quantity-block">
                                        <span class="basket-item-amount-btn-minus<?if($arBasket['QUANTITY'] < 2):?> disabled<?endif?>" data-entity="basket-item-quantity-minus"></span>
                                        <div class="basket-item-amount-filed-block">
                                            <input type="text" class="basket-item-amount-filed" value="<?=$arBasket['QUANTITY']?>" data-entity="basket-item-quantity-field" id="basket-item-quantity-<?=$arBasket['BASKET_ID']?>">
                                        </div>
                                        <span class="basket-item-amount-btn-plus" data-entity="basket-item-quantity-plus"></span>
                                    </div>
                                </td>
                                <td class="basket-items-list-item-price">
                                    <div class="basket-item-block-sum">
                                        <div class="basket-item-price-current">
                                            <span class="basket-item-price-current-text" id="basket-item-sum-price-<?=$arBasket['BASKET_ID']?>">
                                                <?=number_format($arBasket['PRICE'] * $arBasket['QUANTITY'], 0, '', '&nbsp;')?> <span>руб</span>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?endforeach?>
                        </tbody>
                    </table>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-12" data-entity="basket-total-block">
        <div class="basket-checkout-container" data-entity="basket-checkout-aligner">
            <div class="basket-checkout-section">
                <div class="basket-checkout-section-inner">
                    <div class="basket-checkout-block basket-checkout-block-total-price">
                        <div class="basket-checkout-block-total-price-inner">
                            <div class="itogo__flex">
                                <div class="title_big">Всего к оплате:</div>
                                <div class="value_big" data-entity="basket-total-price"><?=number_format($arResult['SUM'], 0, '', '&nbsp;')?> <span>руб</span></div>
                            </div>
                        </div>
                    </div>

                    <div class="basket-checkout-block basket-checkout-block-btn">
                        <?/*<form action="https://ectru.ru/data/eatcart" method="get" target="_blank">
                            <input type="hidden" name="seller" value="intercom">
                            <input type="hidden" name="artlist" value="<?=$arResult['ART_LIST']?>">
                            <button type="submit" class="btn">Оформить госзакупку на портале</button>
                        </form>*/?>
                        <button type="button" class="btn" >Перенести в корзину на ЕАТ</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
berezka.ajaxUrl = '<?=$templateFolder?>/ajax.php';
berezka.products = <?=json_encode($arResult['BASKET'])?>;
</script>
<?else:?>
    <p>В корзине нет товаров</p>
<?endif?>
