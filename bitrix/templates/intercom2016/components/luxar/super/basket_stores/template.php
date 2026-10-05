<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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

use Luxar\Basket\Item;
?>
<div class="basket_stores">
    <div class="basket_stores__container">

        <div class="tabs" id="basket_stores_tabs">
            <a class="tabs__item<?if($arResult['DELIVERY'] == 5):?> active<?endif?>" href="?DELIVERY=5" data-delivery="5">
                <span>Самовывоз из магазина</span>
            </a>
            <a class="tabs__item<?if($arResult['DELIVERY'] == 8):?> active<?endif?><?if($arResult['SHOW_DELIVERY_TABS'] !== true):?> disabled<?endif;?>" href="?DELIVERY=8" data-delivery="8">
                <span>Доставка лично в руки</span>
            </a>
            <a class="tabs__item" href="/order/goszakupka-malogo-obema/">
                <span>Госзакупка малого объема</span>
            </a>
        </div>

        <?if($arResult['DELIVERY'] == 5):?>

            <h2>Выберите удобный для Вас магазин</h2>

            <div class="basket_stores__map">
                <div id="branches_map"></div>
            </div>

            <div class="basket_stores__table">
                <table>
                    <thead>
                        <tr>
                            <th>Наименование товара</th>
                            <?
                            foreach ($arResult['STORES'] as $sID => $STORE):
                                if ($sID == Item::$MAIN_STORE) {
                                    continue;
                                }
                                ?>
                            <th><?=$STORE['NAME']?></th>
                            <?endforeach;?>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <?
                            foreach ($arResult['STORES'] as $sID => $STORE):
                                if ($sID == Item::$MAIN_STORE) {
                                    continue;
                                }
                                ?>
                                <td class="percent__td">
                                    <div class="percent">
                                        <div class="percent__line"><span style="width: <?=$STORE['PERCENT']?>%;"></span></div>
                                        <div class="percent__title"><?=$STORE['PERCENT']?> %</div>
                                    </div>
                                </td>
                            <?endforeach;?>
                        </tr>
                    </thead>
                    <tbody>
                        <?foreach ($arResult['PRODUCTS'] as $pID => $arItem):?>
                            <tr>
                                <td class="name"><a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a></td>

                                <?
                                foreach ($arResult['STORES'] as $sID => $STORE):
                                    if ($sID == Item::$MAIN_STORE) {
                                        continue;
                                    }
                                    ?>
                                    <td>
                                        <div class="basket_stores__amount">
    <!-- Наличие:
    <?= $arItem['QUANTITY'].' = '.(int)$arItem['HAS']['AMOUNT'][$sID] .' + '.(int)$arItem['HAS']['AMOUNT'][Item::$MAIN_STORE];?>
    -->
    <?if(isset($_GET['show_count'])):?>
        <?= $arItem['QUANTITY'].' = '.(int)$arItem['HAS']['AMOUNT'][$sID] .' + '.(int)$arItem['HAS']['AMOUNT'][Item::$MAIN_STORE];?>
    <?endif?>
                                            <?if($arItem['HAS']['AMOUNT'][$sID] >= $arItem['QUANTITY']):?>
                                                <div class="basket_stores__amount_item positive">
                                                    <span class="icon">
                                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <rect x="1.63831" y="1.96399" width="5.33893" height="1.875" transform="rotate(45 1.63831 1.96399)" fill="white"/>
                                                            <rect width="7.81933" height="1.875" transform="matrix(0.707107 -0.707107 -0.707107 -0.707107 4.44043 7.42212)" fill="white"/>
                                                        </svg>
                                                    </span>
                                                    <span class="text">
                                                        <?=$arItem['QUANTITY']?> шт
                                                    </span>
                                                </div>
                                            <?
                                            elseif (
                                                !empty($arItem['HAS']['AMOUNT'][Item::$MAIN_STORE])
                                                && $arItem['HAS']['AMOUNT'][$sID] + $arItem['HAS']['AMOUNT'][Item::$MAIN_STORE] >= $arItem['QUANTITY']
                                            ):?>
                                                <div class="basket_stores__amount_item privezem">
                                                    <span class="icon">
                                                        <svg width="7" height="9" viewBox="0 0 7 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <rect width="5.69486" height="2" transform="matrix(0.707107 0.707107 0.707107 -0.707107 1 1.41418)" fill="white"/>
                                                            <path d="M0.868881 6.80272L5.08579 2.58582L6.5 4.00003L2.28309 8.21694L0.868881 6.80272Z" fill="white"/>
                                                        </svg>

                                                    </span>
                                                    <span class="text">
                                                        Доставим<br>в течении 2-х дней
                                                    </span>
                                                </div>
                                            <?else:?>
                                                <div class="basket_stores__amount_item negative">
                                                    <span class="icon">
                                                        <svg width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <rect width="8" height="2" fill="white"/>
                                                        </svg>
                                                    </span>
                                                    <span class="text">
                                                        нет<br>
                                                        в наличии
                                                    </span>
                                                </div>
                                            <?endif?>
                                        </div>
                                    </td>
                                <?endforeach;?>
                            </tr>
                        <?endforeach;?>
                    </tbody>
                    <tfoot>
                        <tr class="basket_stores__button">
                            <td>&nbsp;</td>
                            <?
                            foreach ($arResult['STORES'] as $sID => $STORE):
                                if ($sID == Item::$MAIN_STORE) {
                                    continue;
                                }
                            ?>
                            <td>
                                <?if($sID == $arResult['CURRENT']):?>
                                    <span class="active">магазин<br>выбран</span>
                                <?else:?>
                                    <a href="?shop=<?=$sID?>">выбрать<br>магазин</a>
                                <?endif?>
                            </td>
                            <?endforeach;?>
                        </tr>
                    </tfoot>
                </table>

                <div class="basket_stores__table_mobile">
                    <div class="basket_stores__stores">
                    <?
                    foreach ($arResult['STORES'] as $sID => $STORE):
                        if ($sID == Item::$MAIN_STORE) {
                            continue;
                        }
                        ?>
                        <div class="basket_stores__stores_item">

                            <div class="address"><?=$STORE['NAME']?></div>

                            <div class="percent">
                                <div class="percent__line"><span style="width: <?=$STORE['PERCENT']?>%;"></span></div>
                                <div class="percent__title"><?=$STORE['PERCENT']?> %</div>
                            </div>

                            <div class="button">

                                <?if($sID == $arResult['CURRENT']):?>
                                    <span class="active">магазин выбран</span>
                                <?else:?>
                                    <a href="?shop=<?=$sID?>">выбрать магазин</a>
                                <?endif?>

                            </div>
                        </div>
                    <?endforeach;?>
                    </div>
                </div>
            </div>

        <?endif?>


        <?
        $GLOBALS['arFilterBanners']['PROPERTY_PLACE'] = 227155;
        ?>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "banners",
            Array(
                "ACTIVE_DATE_FORMAT" => "d.m.Y",
                "ADD_SECTIONS_CHAIN" => "N",
                "AJAX_MODE" => "N",
                "AJAX_OPTION_ADDITIONAL" => "",
                "AJAX_OPTION_HISTORY" => "N",
                "AJAX_OPTION_JUMP" => "N",
                "AJAX_OPTION_STYLE" => "Y",
                "CACHE_FILTER" => "Y",
                "CACHE_GROUPS" => "N",
                "CACHE_TIME" => "36000000",
                "CACHE_TYPE" => "A",
                "CHECK_DATES" => "Y",
                "COMPOSITE_FRAME_MODE" => "A",
                "COMPOSITE_FRAME_TYPE" => "AUTO",
                "DETAIL_URL" => "",
                "DISPLAY_BOTTOM_PAGER" => "N",
                "DISPLAY_DATE" => "Y",
                "DISPLAY_NAME" => "Y",
                "DISPLAY_PICTURE" => "Y",
                "DISPLAY_PREVIEW_TEXT" => "Y",
                "DISPLAY_TOP_PAGER" => "N",
                "FIELD_CODE" => array("", ""),
                "FILTER_NAME" => "arFilterBanners",
                "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                "IBLOCK_ID" => "40",
                "IBLOCK_TYPE" => "info",
                "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                "INCLUDE_SUBSECTIONS" => "Y",
                "MESSAGE_404" => "",
                "NEWS_COUNT" => "1",
                "PAGER_BASE_LINK_ENABLE" => "N",
                "PAGER_DESC_NUMBERING" => "N",
                "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
                "PAGER_SHOW_ALL" => "N",
                "PAGER_SHOW_ALWAYS" => "N",
                "PAGER_TEMPLATE" => ".default",
                "PAGER_TITLE" => "",
                "PARENT_SECTION" => "",
                "PARENT_SECTION_CODE" => "",
                "PREVIEW_TRUNCATE_LEN" => "",
                "PROPERTY_CODE" => array("HREF", "MOBILE", ""),
                "SET_BROWSER_TITLE" => "N",
                "SET_LAST_MODIFIED" => "N",
                "SET_META_DESCRIPTION" => "N",
                "SET_META_KEYWORDS" => "N",
                "SET_STATUS_404" => "N",
                "SET_TITLE" => "N",
                "SHOW_404" => "N",
                "SORT_BY1" => "SORT",
                "SORT_BY2" => "",
                "SORT_ORDER1" => "ASC",
                "SORT_ORDER2" => "",
                "STRICT_SECTION_CHECK" => "N"
            )
        );?>

        <?/*else:?>
        <div class="basket_stores__text">
            <div>Не нашли нужный товар? Позвоните нам! <a href="tel:+73512201888">+7 (351) 220-18-88</a>.</div>
            Мы сориентируем по срокам и месту доставки.
        </div>
        <?endif*/?>


    </div>
</div>
<?if($arResult['DELIVERY'] == 5):?>
    <script>
      basket_stores.shops = <?=json_encode($arResult['SHOPS'])?>;
      basket_stores.icon = <?=json_encode($icn = array(
        'src' => $templateFolder.'/images/map.png',
        'width' => 32,
        'height' => 52,
        'offset' => array(-16, -52)
      ));?>;

    </script>

    <?if($arResult['STORES'][$arResult['CURRENT']]['PERCENT'] < 100):?>
    <script src="//code.jivo.ru/widget/I0zT5TOSE6" async></script>
    <script>
    function jivo_onLoadCallback() {
        try {
          jivo_api.open({});
        }
        catch (e) {
          console.log(e.toString());
        }
    }
    </script>
    <?endif;?>
<?endif;?>

<script>
  basket_stores.delivery = <?=$arResult['DELIVERY']?>;
  basket_stores.init();
</script>