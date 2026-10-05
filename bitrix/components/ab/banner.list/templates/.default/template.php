<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>

<?if(!empty($arResult['ITEMS'])):?>

    <div class="banner">

        <?foreach($arResult['ITEMS'] as $arItem):?>

            <?if(!empty($arItem['PREVIEW_PICTURE']['SRC'])):?>
                <a rel="nofollow" href="<?=$arItem['PROPERTY_HREF_VALUE']?>" title="<?=$arItem['NAME']?>"><img src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" width="<?=$arItem['PREVIEW_PICTURE']['WIDTH']?>" height="<?=$arItem['PREVIEW_PICTURE']['HEIGHT']?>" alt="<?=$arItem['NAME']?>"></a>
            <?elseif(!empty($arItem['SWF']['SRC'])):?>

                <a rel="nofollow" href="<?=$arItem['PROPERTY_HREF_VALUE']?>" title="<?=$arItem['NAME']?>"><object width="<?=$arItem['SWF']['WIDTH']?>" height="<?=$arItem['SWF']['HEIGHT']?>"><param name="movie" value="<?=$arItem['SWF']['SRC']?>"><embed src="<?=$arItem['SWF']['SRC']?>" width="<?=$arItem['SWF']['WIDTH']?>" height="<?=$arItem['SWF']['HEIGHT']?>"></embed></object></a>

            <?endif;?>

        <?endforeach;?>

    </div>


<?endif;?>
