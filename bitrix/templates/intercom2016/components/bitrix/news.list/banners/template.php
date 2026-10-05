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
<?if(count($arResult["ITEMS"]) > 0):?>
<div class="banners">
    <?
    foreach($arResult["ITEMS"] as $arItem):
        ?>
        <div class="banners__item<?if(!empty($arItem['DISPLAY_PROPERTIES']['MOBILE']['FILE_VALUE']['SRC'])):?> with_mobile<?endif?>">
            <a href="<?=$arItem['DISPLAY_PROPERTIES']['HREF']['VALUE']?>" target="_blank">
                <img src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" loading="lazy" alt="" class="banners__desktop">
            <?if(!empty($arItem['DISPLAY_PROPERTIES']['MOBILE']['FILE_VALUE']['SRC'])):?>
                <img src="<?=$arItem['DISPLAY_PROPERTIES']['MOBILE']['FILE_VALUE']['SRC']?>" loading="lazy" alt="" class="banners__mobile">
            <?endif?>
            </a>
        </div>
    <?endforeach;?>
</div>
<?else:?>
    <div class="basket_stores__text">
        <div>Не нашли нужный товар? Позвоните нам! <a href="tel:+73512201888">+7 (351) 220-18-88</a>.</div>
        Мы сориентируем по срокам и месту доставки.
    </div>
<?endif;?>