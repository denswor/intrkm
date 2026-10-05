
<?if(count($arResult['ITEMS'])):?>

    <div class="review">

        <div class="block_h">
            <img class="icon" src="<?=SITE_TEMPLATE_PATH?>/image/18.png" width="41px" height="38px">
            <span>УЖЕ СМОТРЕЛИ</span>
        </div>

        <ul id="vertical-ticker">

            <?foreach($arResult['ITEMS'] as $arItem):?>
            <li>
                <?if(!empty($arItem['PICTURE']['SRC'])):?>
                	<span class="preview"><img src="<?=$arItem['PICTURE']['SRC']?>" width="<?=$arItem['PICTURE']['WIDTH']?>" height="<?=$arItem['PICTURE']['HEIGHT']?>"></span>
                <?endif;?>

                <div><a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a></div>

            </li>
            <?endforeach;?>

        </ul>

    </div>
<?endif;?>