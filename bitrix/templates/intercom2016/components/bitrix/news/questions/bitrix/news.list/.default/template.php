<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if($arParams["DISPLAY_TOP_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?>
<?endif;?>

<ul class="questions_list">
    <?foreach($arResult["ITEMS"] as $arItem):
    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    ?>
    <li class="question_item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
        <h3><a href="#" data-id="<?=$arItem['ID']?>"><?=$arItem['NAME']?></a></h3>

        <? if(!empty($arItem['SECTION']['NAME'])):?>
        <div class="category">Категория: <?=$arItem['SECTION']['NAME']?></div>
        <? endif;?>

        <div class="answer" id="answer_<?=$arItem['ID']?>"><?=$arItem['DETAIL_TEXT']?></div>

        <div class="more"><a href="#" data-id="<?=$arItem['ID']?>"><span></span> Показать ответ</a></div>

    </li>
    <?endforeach;?>

</ul>

<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?>
<?endif;?>
