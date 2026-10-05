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
<div>
<ul class="section-list-index-container">
<?
$n = 0;
foreach ($arResult['SECTIONS'] as &$arSection)
{
	$n++;
	
	if ($arParams['LIMIT'] > 0 && $n > $arParams['LIMIT'])
		break;
	
	$this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
	$this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);

	if (!empty($arParams['FILTER_NAME']) && $arSection['ELEMENT_CNT'] < 1) {
	    continue;
    }

	if ($arSection['PICTURE'] === false)
	{
		$arSection['PICTURE'] = array(
			'SRC' => $templateFolder.'/images/line-empty.png',
			'ALT' => (
				'' != $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_ALT"]
				? $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_ALT"]
				: $arSection["NAME"]
			),
			'TITLE' => (
				'' != $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_TITLE"]
				? $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_TITLE"]
				: $arSection["NAME"]
			)
		);
	}

    if (isset($arParams['COUNTS'])) {
        $arSection['ELEMENT_CNT'] = $arParams['COUNTS'][$arSection['ID']];
    }
	?>

	<li id="<?=$this->GetEditAreaId($arSection['ID'])?>">
		<a href="<?=$arSection['SECTION_PAGE_URL']?>" title="<?=$arSection['NAME']?>">
			<span class="title_container">
				<span class="title"><?=TruncateText($arSection['NAME'], 37)?></span>
			</span>
			<span class="image" style="background-image: url(<?=$arSection['PICTURE']['SRC']?>);"></span>
			<span class="counts">Товаров: <span><?=$arSection['ELEMENT_CNT']?></span></span>
		</a>
	</li>
	<?
}
?>
</ul>
	<div class="clearfix"></div>
</div>
<style>
ul.section-list-index-container li:nth-child(<?=!empty($arParams['CLEAR_ELEMENT'])?$arParams['CLEAR_ELEMENT']:4?>n),
ul.section-list-index-container li:last-child {
	margin-right:0;
}
</style>