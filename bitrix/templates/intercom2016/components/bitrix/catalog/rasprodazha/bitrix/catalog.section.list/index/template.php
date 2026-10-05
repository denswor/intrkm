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

$strSectionEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_EDIT");
$strSectionDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_DELETE");
$arSectionDeleteParams = array("CONFIRM" => GetMessage('CT_BCSL_ELEMENT_DELETE_CONFIRM'));
?>
<div class="catalog-index-sections-container">
<?
foreach ($arResult['SECTIONS'] as &$arSection):
	$this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
	$this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);
	?>
	<div class="catalog-index-sections" id="<?=$this->GetEditAreaId($arSection['ID']);?>">
		<div class="page_container">
			<h1 class="block_title"><?=$arSection["NAME"]?></h1>
			<div class="fast_order_container">
				<?$APPLICATION->IncludeComponent(
					"luxar:callback.form",
					"fast_order",
					Array(
						"COMPONENT_TEMPLATE" => "fast_order",
						"IBLOCK_TYPE" => "info",
						"IBLOCK_ID" => "76",
						"FIELDS" => array("COMMENT", "NAME", "PHONE"),
						"REQUIRED_FIELDS" => array("NAME", "PHONE"),
						"SEND_OK_MESSAGE" => "Мы скоро Вам перезвоним",
						"ID" => "catalog_fast_order_".$arSection['ID']
					),
                    $component
				);?>
			</div>
			<div class="subsections">
                <?
                $GLOBALS['arFilterSections1']['PROPERTY'] = ['SALE' => 226298];
                ?>
				<?$APPLICATION->IncludeComponent(
					"bitrix:catalog.section.list",
					"sections_list",
					Array(
						'FILTER_NAME' => 'arFilterSections1',

						"SHOW_PARENT_NAME" => "Y",
						"IBLOCK_TYPE" => $arParams['IBLOCK_TYPE'],
						"IBLOCK_ID" => $arParams['IBLOCK_ID'],
						"SECTION_ID" => $arSection['ID'],
						"SECTION_CODE" => "",
						"SECTION_URL" => $arParams['SECTION_URL'],
						"COUNT_ELEMENTS" => "Y",
						"TOP_DEPTH" => "1",
						"SECTION_FIELDS" => array(),
						"SECTION_USER_FIELDS" => array(),
						"ADD_SECTIONS_CHAIN" => "N",
						"CACHE_TYPE" => $arParams['CACHE_TYPE'],
						"CACHE_TIME" => $arParams['CACHE_TIME'],
						"CACHE_GROUPS" => $arParams['CACHE_GROUPS'],
						"LIMIT" => 4,
					),
				    $component
				);?>
			</div>
			<div class="clearfix"></div>
			<div class="read-all-sections"><a href="<?=$arSection["SECTION_PAGE_URL"]?>">Все категории</a></div>
		</div>
	</div>
	<?
endforeach;
?>
</div>