<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<? //print "<pre>".print_r($arResult,1)."</pre>" ?>

<div class="polez_articles">
    <h1><?=$arResult['NAME']?></h1>

    <?if(!empty($arResult['DETAIL_PICTURE']['SRC'])):?>
    <div class="pic_art">
        <img src="<?=$arResult['DETAIL_PICTURE']['SRC']?>" width="<?=$arResult['DETAIL_PICTURE']['WIDTH']?>" height="<?=$arResult['DETAIL_PICTURE']['HEIGHT']?>" alt="<?=$arResult['NAME']?>"/>
    </div>
    <?endif;?>

    <p><?=$arResult['DETAIL_TEXT']?></p>


    <?if(!empty($arResult['RELATED_SHOP_SECTION'])):?>

        <div class="preobresti">Предлагаем приобрести товары</div>
        <ul class="preobreti_tovar">
            <?foreach($arResult['RELATED_SHOP_SECTION'] as $item):?>
            <li><a target="_blank" href="<?=$item['SECTION_PAGE_URL']?>"><?=$item['NAME']?></a></li>
            <?endforeach;?>
        </ul>

    <?endif;?>

    <?if(!empty($arResult['RELATED_PRODUCTS'])):?>
    <div class="preobresti">Товары в нашем интернет магазине</div>
    <ul class="list_tovar">
        <? $k = 0 ?>
        <? $k2 = 0 ?>
        <?foreach($arResult['RELATED_PRODUCTS'] as $item):?>
            <?if( ($k > 0) && ( $k % 3 == 0)):?>
                </ul>
                <ul class="list_tovar">
                <?$k2 = 0?>
            <?endif;?>

            <li <?if($k2==2):?>class="last_spis"<?endif;?>>
                <a target="_blank" href="<?=$item['DETAIL_PAGE_URL']?>"><?=$item['NAME']?></a>

                <?if($item['CATALOG_QUANTITY']>0):?>
                    <p>В наличии</p>
                <?else:?>
                    <p>Нет в наличии</p>
                <?endif;?>

                <div class="pic_tovar">
                    <img src="<?=$item['PREVIEW_PICTURE']['SRC']?>" width="<?=$item['PREVIEW_PICTURE']['WIDTH']?>" height="<?=$item['PREVIEW_PICTURE']['HEIGHT']?>" alt="<?=$item['NAME']?>"/>
                </div>
                <div class="price_tovar">
                    <?=CurrencyFormat($item['PRICE']['PRICE'], $item['PRICE']['CURRENCY'])?>
                </div>
            </li>

            <? $k++ ?>
            <? $k2++ ?>

        <?endforeach;?>
    </ul>
    <?endif;?>


    </ul>
    <div class="clear"></div>

    <?if(!empty($arResult['RELATED_SERVICE'])):?>
        <div class="preobresti">Услуги нашего автосервиса</div>

        <ul>
            <?foreach($arResult['RELATED_SERVICE'] as $item):?>
                <li><a href="<?=$item['DETAIL_PAGE_URL']?>"><?=$item['NAME']?> (<?=$item['PROPERTY_PRICE_VALUE']?>)</a></li>
            <?endforeach;?>
        </ul>
    <?endif;?>

    <?if(!empty($arResult['RELATED'])):?>
        <div class="preobresti">Статьи на похожую тему</div>
        <ul class="tema">
            <?foreach($arResult['RELATED'] as $relatedArticle):?>
                <li>
                    <p><a href="<?=$relatedArticle['DETAIL_PAGE_URL']?>"><?=$relatedArticle['NAME']?></a></p>
                    <span>
                        <?if(!empty($relatedArticle['PROPERTY_SOURCE_VALUE'])):?>
                            Источник: <?=$relatedArticle['PROPERTY_SOURCE_VALUE']?>.
                        <?endif;?>

                        <?if(!empty($relatedArticle['DATE_CREATE'])):?>
                            Дата добавления: <?=$relatedArticle['DATE_CREATE']?>.
                        <?endif;?>

                    </span>
                </li>
            <?endforeach;?>
        </ul>

    <?endif;?>

</div>