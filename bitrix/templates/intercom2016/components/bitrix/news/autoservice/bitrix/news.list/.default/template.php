<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="spisok_avtozapchestei" style="margin-top: 20px">
    <div class="avtozapch">
        <span class="list_h" style="width:200px">УСЛУГИ АВТОСЕРВИСА</span>
    </div>

    <ul class="spisok_product">
    <? $i = 0 ?>
    <?foreach($arResult['ITEMS'] as $arSection):?>

        <?if($i >= 4):?>
            <? $i = 0 ?>
            </ul>
            <ul class="spisok_product">
        <?endif;?>

        <li>
            <div class="preview"><span class="preview_in">
                 <a href="<?=$arSection['SECTION_PAGE_URL']?>"><img src="<?=$arSection['PREVIEW_PICTURE']['SRC']?>" width="<?=$arSection['PREVIEW_PICTURE']['WIDTH']?>" height="<?=$arSection['PREVIEW_PICTURE']['HEIGHT']?>" alt="<?=$arSection['NAME']?>"/></a>
            </span></div>
            <div class="name"><span class="name_in"><a href="<?=$arSection['SECTION_PAGE_URL']?>"><?=$arSection['NAME']?></a></span></div>
        </li>

        <? $i++ ?>

    <?endforeach;?>
    </ul>

    <div class="clear"></div>

</div>

