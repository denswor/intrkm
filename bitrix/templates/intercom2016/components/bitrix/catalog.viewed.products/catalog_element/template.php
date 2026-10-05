<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var CBitrixComponentTemplate $this */
/** @var array $arParams */
/** @var array $arResult */
/** @global CDatabase $DB */

$frame = $this->createFrame()->begin();

if (!empty($arResult['ITEMS']))
{
	$templateData = array(
		'TEMPLATE_THEME' => $this->GetFolder().'/themes/'.$arParams['TEMPLATE_THEME'].'/style.css',
		'TEMPLATE_CLASS' => 'bx_'.$arParams['TEMPLATE_THEME']
	);

	$arSkuTemplate = array();
	if(is_array($arResult['SKU_PROPS']))
	{
		foreach ($arResult['SKU_PROPS'] as $iblockId => $skuProps)
		{
			$arSkuTemplate[$iblockId] = array();
			foreach ($skuProps as &$arProp)
			{
				ob_start();
				if ('TEXT' == $arProp['SHOW_MODE'])
				{
					if (5 < $arProp['VALUES_COUNT'])
					{
						$strClass = 'bx_item_detail_size full';
						$strWidth = ($arProp['VALUES_COUNT'] * 20) . '%';
						$strOneWidth = (100 / $arProp['VALUES_COUNT']) . '%';
						$strSlideStyle = '';
					}
					else
					{
						$strClass = 'bx_item_detail_size';
						$strWidth = '100%';
						$strOneWidth = '20%';
						$strSlideStyle = 'display: none;';
					}
					?>
				<div class="<?=$strClass; ?>" id="#ITEM#_prop_<?=$arProp['ID']; ?>_cont">
					<span class="bx_item_section_name_gray"><?=htmlspecialcharsex($arProp['NAME']); ?></span>

					<div class="bx_size_scroller_container">
						<div class="bx_size">
							<ul id="#ITEM#_prop_<?=$arProp['ID']; ?>_list" style="width: <?=$strWidth; ?>;"><?
								foreach ($arProp['VALUES'] as $arOneValue)
								{
									?>
								<li
									data-treevalue="<?=$arProp['ID'] . '_' . $arOneValue['ID']; ?>"
									data-onevalue="<?=$arOneValue['ID']; ?>"
									style="width: <?=$strOneWidth; ?>;"
									><i></i><span class="cnt"><?=htmlspecialcharsex($arOneValue['NAME']); ?></span>
									</li><?
								}
								?></ul>
						</div>
						<div class="bx_slide_left" id="#ITEM#_prop_<?=$arProp['ID']; ?>_left" data-treevalue="<?=$arProp['ID']; ?>" style="<?=$strSlideStyle; ?>"></div>
						<div class="bx_slide_right" id="#ITEM#_prop_<?=$arProp['ID']; ?>_right" data-treevalue="<?=$arProp['ID']; ?>" style="<?=$strSlideStyle; ?>"></div>
					</div>
					</div><?
				}
				elseif ('PICT' == $arProp['SHOW_MODE'])
				{
					if (5 < $arProp['VALUES_COUNT'])
					{
						$strClass = 'bx_item_detail_scu full';
						$strWidth = ($arProp['VALUES_COUNT'] * 20) . '%';
						$strOneWidth = (100 / $arProp['VALUES_COUNT']) . '%';
						$strSlideStyle = '';
					}
					else
					{
						$strClass = 'bx_item_detail_scu';
						$strWidth = '100%';
						$strOneWidth = '20%';
						$strSlideStyle = 'display: none;';
					}
					?>
				<div class="<?=$strClass; ?>" id="#ITEM#_prop_<?=$arProp['ID']; ?>_cont">
					<span class="bx_item_section_name_gray"><?=htmlspecialcharsex($arProp['NAME']); ?></span>

					<div class="bx_scu_scroller_container">
						<div class="bx_scu">
							<ul id="#ITEM#_prop_<?=$arProp['ID']; ?>_list" style="width: <?=$strWidth; ?>;"><?
								foreach ($arProp['VALUES'] as $arOneValue)
								{
									?>
								<li
									data-treevalue="<?=$arProp['ID'] . '_' . $arOneValue['ID'] ?>"
									data-onevalue="<?=$arOneValue['ID']; ?>"
									style="width: <?=$strOneWidth; ?>; padding-top: <?=$strOneWidth; ?>;"
									><i title="<?=htmlspecialcharsbx($arOneValue['NAME']); ?>"></i>
							<span class="cnt"><span class="cnt_item"
													style="background-image:url('<?=$arOneValue['PICT']['SRC']; ?>');"
													title="<?=htmlspecialcharsbx($arOneValue['NAME']); ?>"
									></span></span></li><?
								}
								?></ul>
						</div>
						<div class="bx_slide_left" id="#ITEM#_prop_<?=$arProp['ID']; ?>_left" data-treevalue="<?=$arProp['ID']; ?>" style="<?=$strSlideStyle; ?>"></div>
						<div class="bx_slide_right" id="#ITEM#_prop_<?=$arProp['ID']; ?>_right" data-treevalue="<?=$arProp['ID']; ?>" style="<?=$strSlideStyle; ?>"></div>
					</div>
					</div><?
				}
				$arSkuTemplate[$iblockId][$arProp['CODE']] = ob_get_contents();
				ob_end_clean();
				unset($arProp);
			}
		}
	}

	?>
	<script type="text/javascript">
		BX.message({
			CVP_MESS_BTN_BUY: '<?=('' != $arParams['MESS_BTN_BUY'] ? CUtil::JSEscape($arParams['MESS_BTN_BUY']) : GetMessageJS('CVP_TPL_MESS_BTN_BUY')); ?>',
			CVP_MESS_BTN_ADD_TO_BASKET: '<?=('' != $arParams['MESS_BTN_ADD_TO_BASKET'] ? CUtil::JSEscape($arParams['MESS_BTN_ADD_TO_BASKET']) : GetMessageJS('CVP_TPL_MESS_BTN_ADD_TO_BASKET')); ?>',

			CVP_MESS_BTN_DETAIL: '<?=('' != $arParams['MESS_BTN_DETAIL'] ? CUtil::JSEscape($arParams['MESS_BTN_DETAIL']) : GetMessageJS('CVP_TPL_MESS_BTN_DETAIL')); ?>',

			CVP_MESS_NOT_AVAILABLE: '<?=('' != $arParams['MESS_BTN_DETAIL'] ? CUtil::JSEscape($arParams['MESS_BTN_DETAIL']) : GetMessageJS('CVP_TPL_MESS_BTN_DETAIL')); ?>',
			CVP_BTN_MESSAGE_BASKET_REDIRECT: '<?=GetMessageJS('CVP_CATALOG_BTN_MESSAGE_BASKET_REDIRECT'); ?>',
			CVP_BASKET_URL: '<?=$arParams["BASKET_URL"]; ?>',
			CVP_ADD_TO_BASKET_OK: '<?=GetMessageJS('CVP_ADD_TO_BASKET_OK'); ?>',
			CVP_TITLE_ERROR: '<?=GetMessageJS('CVP_CATALOG_TITLE_ERROR') ?>',
			CVP_TITLE_BASKET_PROPS: '<?=GetMessageJS('CVP_CATALOG_TITLE_BASKET_PROPS') ?>',
			CVP_TITLE_SUCCESSFUL: '<?=GetMessageJS('CVP_ADD_TO_BASKET_OK'); ?>',
			CVP_BASKET_UNKNOWN_ERROR: '<?=GetMessageJS('CVP_CATALOG_BASKET_UNKNOWN_ERROR') ?>',
			CVP_BTN_MESSAGE_SEND_PROPS: '<?=GetMessageJS('CVP_CATALOG_BTN_MESSAGE_SEND_PROPS'); ?>',
			CVP_BTN_MESSAGE_CLOSE: '<?=GetMessageJS('CVP_CATALOG_BTN_MESSAGE_CLOSE') ?>'
		});
	</script>
	<div class="bx_item_list_you_looked_horizontal">
		<h2 class="block_title">Вы недавно смотрели</h2>
		<div class="bx_item_list_you_looked_slider catalog_element_slider">
	<?
	$elementEdit = CIBlock::GetArrayByID($arParams['IBLOCK_ID'], 'ELEMENT_EDIT');
	$elementDelete = CIBlock::GetArrayByID($arParams['IBLOCK_ID'], 'ELEMENT_DELETE');
	$elementDeleteParams = array('CONFIRM' => GetMessage('CVP_TPL_ELEMENT_DELETE_CONFIRM'));
	foreach ($arResult['ITEMS'] as $key => $arItem)
	{
		$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], $elementEdit);
		$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], $elementDelete, $elementDeleteParams);
		$strMainID = $this->GetEditAreaId($arItem['ID']).'_v';
		$scRes = CIBlockSection::GetNavChain(
			$arParams['IBLOCK_ID'],
			$arItem['IBLOCK_SECTION_ID'],
			array("ID","DEPTH_LEVEL")
		);
		$arItem['ROOT_SECTION_ID'] = 0;
		while($arGrp = $scRes->Fetch()){
			// определяем корневой раздел
			if ($arGrp['DEPTH_LEVEL'] == 1){
				$arItem['ROOT_SECTION_ID'] = $arGrp['ID'];
			}
		}
		$arItemIDs = array(
			'ID' => $strMainID,
			'PICT' => $strMainID . '_pict',
			'SECOND_PICT' => $strMainID . '_secondpict',
			'MAIN_PROPS' => $strMainID . '_main_props',

			'QUANTITY' => $strMainID . '_quantity',
			'QUANTITY_DOWN' => $strMainID . '_quant_down',
			'QUANTITY_UP' => $strMainID . '_quant_up',
			'QUANTITY_MEASURE' => $strMainID . '_quant_measure',
			'BUY_LINK' => $strMainID . '_buy_link',
			'SUBSCRIBE_LINK' => $strMainID . '_subscribe',

			'PRICE' => $strMainID . '_price',
			'DSC_PERC' => $strMainID . '_dsc_perc',
			'SECOND_DSC_PERC' => $strMainID . '_second_dsc_perc',

			'PROP_DIV' => $strMainID . '_sku_tree',
			'PROP' => $strMainID . '_prop_',
			'DISPLAY_PROP_DIV' => $strMainID . '_sku_prop',
			'BASKET_PROP_DIV' => $strMainID . '_basket_prop'
		);

		$strObName = 'ob' . preg_replace("/[^a-zA-Z0-9_]/", "x", $strMainID);

		$strTitle = (
		isset($arItem["IPROPERTY_VALUES"]["ELEMENT_PREVIEW_PICTURE_FILE_TITLE"]) && '' != isset($arItem["IPROPERTY_VALUES"]["ELEMENT_PREVIEW_PICTURE_FILE_TITLE"])
			? $arItem["IPROPERTY_VALUES"]["ELEMENT_PREVIEW_PICTURE_FILE_TITLE"]
			: $arItem['NAME']
		);
		$showImgClass = $arParams['SHOW_IMAGE'] != "Y" ? "no-imgs" : "";
		
		$minPrice = false;
		if (isset($arItem['MIN_PRICE']) || isset($arItem['RATIO_PRICE']))
			$minPrice = (isset($arItem['RATIO_PRICE']) ? $arItem['RATIO_PRICE'] : $arItem['MIN_PRICE']);

		if ($arItem['DISPLAY_PROPERTIES']['ZAPRETPOKUPKI']['VALUE_ENUM_ID'] == 226723 && $arItem['ROOT_SECTION_ID'] == 4930)
			$arItem['CAN_BUY'] = false;
		?>
	<div class="bx_catalog_item">
		<div class="bx_catalog_item_container" id="<?=$strMainID?>">
			<?
			$label = array();
			if ($arItem['DISPLAY_PROPERTIES']['KHIT_PRODAZH']['VALUE'] == 1)
				$label[] = 'Хит продаж';
			if ($arItem['DISPLAY_PROPERTIES']['NOVINKI']['VALUE'] == 1 || $arItem['DISPLAY_PROPERTIES']['NOVINKA']['VALUE'] == 1)
				$label[] = 'Новинка';
			if ($arItem['DISPLAY_PROPERTIES']['IS_DISCOUNT']['VALUE'] == 1)
				$label[] = 'Распродажа';
			
			if (sizeof($label) > 0)
			{
				?>
				<div class="label_container">
				<? foreach ($label as $l):?>
					<div class="label"><?=$l?></div>
				<? endforeach?>
				</div>
				<?
			}
			?>
			<div class="bx_catalog_item_title"><a href="<?=$arItem['DETAIL_PAGE_URL']; ?>" title="<?=$strTitle?>"><?=$strTitle?></a></div>
			<div class="catalog_image_container">
		<a id="<?=$arItemIDs['PICT']; ?>" href="<?=$arItem['DETAIL_PAGE_URL']; ?>" class="bx_catalog_item_images" style="background-image: url('<?=$arItem['PREVIEW_PICTURE']['SRC']; ?>')" title="<?=$strTitle?>"></a>
			<?
			if ($arItem['SECOND_PICT'])
			{
				?><a id="<?=$arItemIDs['SECOND_PICT']; ?>" href="<?=$arItem['DETAIL_PAGE_URL']; ?>" class="bx_catalog_item_images_double" style="background-image: url('<?=(
						!empty($arItem['PREVIEW_PICTURE_SECOND'])
						? $arItem['PREVIEW_PICTURE_SECOND']['SRC']
						: $arItem['PREVIEW_PICTURE']['SRC']
					); ?>');" title="<?=$imgTitle; ?>"><?
				?>
				</a><?
			}
			?>
			</div>
			<ul class="catalog-item-compare-quantity">
				<?php /*?><li class="compare"><a id="<?=$arItemIDs['COMPARE_LINK']?>" href="javascript:void(0)"><span></span> <?=$compareBtnMessage?></a></li><?php */?>
			<? if ($arItem['CATALOG_AVAILABLE'] == 'Y' && $arItem['CAN_BUY']):?>
				<li class="quantity">В наличии</li>
			<? else:?>
				<li class="quantity">Под заказ</li>
			<? endif?>
			</ul>
			<div class="clearfix"></div>
	
			<div class="bx_catalog_item_price">
				<div id="<?=$arItemIDs['PRICE']?>" class="bx_price">
				<?
				if (!empty($minPrice))
				{
					$minPrice['PRINT_DISCOUNT_VALUE'] = str_replace(' руб', '', $minPrice['PRINT_DISCOUNT_VALUE']);
					$minPrice['PRINT_DISCOUNT_VALUE'].= ' <span>руб</span>';
					?>
					<span class="old_price">
					<?
					if (!empty($arItem['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE']))
					{
						$minPrice['DISCOUNT_VALUE'] = $arItem['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE'];
						$minPrice['PRINT_VALUE'] = number_format($arItem['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE'], 0, '.',' ');
					}
					if ('Y' == $arParams['SHOW_OLD_PRICE'] && $minPrice['DISCOUNT_VALUE'] < $minPrice['VALUE'])
					{
						?><span><?=$minPrice['PRINT_VALUE']?></span><?
					}
					?>
					</span><br />
					<?
					if ('N' == $arParams['PRODUCT_DISPLAY_MODE'] && isset($arItem['OFFERS']) && !empty($arItem['OFFERS']))
					{
						echo GetMessage(
							'CT_BCS_TPL_MESS_PRICE_SIMPLE_MODE',
							array(
								'#PRICE#' => $minPrice['PRINT_DISCOUNT_VALUE'],
								'#MEASURE#' => GetMessage(
									'CT_BCS_TPL_MESS_MEASURE_SIMPLE_MODE',
									array(
										'#VALUE#' => $minPrice['CATALOG_MEASURE_RATIO'],
										'#UNIT#' => $minPrice['CATALOG_MEASURE_NAME']
									)
								)
							)
						);
					}
					else
					{
						echo $minPrice['PRINT_DISCOUNT_VALUE'];
					}
					
				}
				unset($minPrice);
				?>
				</div>
			</div>
	<?
	$showSubscribeBtn = false;
	if (!isset($arItem['OFFERS']) || empty($arItem['OFFERS']))
	{
		?><div class="bx_catalog_item_controls"><?
		if ($arItem['CAN_BUY'])
		{
			?>
		<div id="<?=$arItemIDs['BASKET_ACTIONS']; ?>" class="bx_catalog_item_controls_blocktwo">
			<a id="<?=$arItemIDs['BUY_LINK']; ?>" class="btn btn-black" href="javascript:void(0)" rel="nofollow"><?
			if ($arParams['ADD_TO_BASKET_ACTION'] == 'BUY')
			{
				echo 'Купить';
			}
			else
			{
				echo 'В корзину';
			}
			?></a>
		</div>
			<?
		}
		?>
		<div class="clearfix"></div></div>
		<?
		$emptyProductProperties = empty($arItem['PRODUCT_PROPERTIES']);
	
		$arJSParams = array(
		'PRODUCT_TYPE' => $arItem['CATALOG_TYPE'],
		'SHOW_QUANTITY' => $arParams['USE_PRODUCT_QUANTITY'],
		'SHOW_ADD_BASKET_BTN' => false,
		'SHOW_BUY_BTN' => true,
		'SHOW_ABSENT' => true,
		'PRODUCT' => array(
			'ID' => $arItem['ID'],
			'NAME' => $arItem['~NAME'],
			'PICT' => ('Y' == $arItem['SECOND_PICT'] ? $arItem['PREVIEW_PICTURE_SECOND'] : $arItem['PREVIEW_PICTURE']),
			'CAN_BUY' => $arItem["CAN_BUY"],
			'SUBSCRIPTION' => ('Y' == $arItem['CATALOG_SUBSCRIPTION']),
			'CHECK_QUANTITY' => $arItem['CHECK_QUANTITY'],
			'MAX_QUANTITY' => $arItem['CATALOG_QUANTITY'],
			'STEP_QUANTITY' => $arItem['CATALOG_MEASURE_RATIO'],
			'QUANTITY_FLOAT' => is_double($arItem['CATALOG_MEASURE_RATIO']),
			'ADD_URL' => $arItem['~ADD_URL'],
			'SUBSCRIBE_URL' => $arItem['~SUBSCRIBE_URL']
		),
		'BASKET' => array(
			'ADD_PROPS' => ('Y' == $arParams['ADD_PROPERTIES_TO_BASKET']),
			'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
			'PROPS' => $arParams['PRODUCT_PROPS_VARIABLE'],
			'EMPTY_PROPS' => $emptyProductProperties
		),
		'VISUAL' => array(
			'ID' => $arItemIDs['ID'],
			'PICT_ID' => ('Y' == $arItem['SECOND_PICT'] ? $arItemIDs['SECOND_PICT'] : $arItemIDs['PICT']),
			'QUANTITY_ID' => $arItemIDs['QUANTITY'],
			'QUANTITY_UP_ID' => $arItemIDs['QUANTITY_UP'],
			'QUANTITY_DOWN_ID' => $arItemIDs['QUANTITY_DOWN'],
			'PRICE_ID' => $arItemIDs['PRICE'],
			'BUY_ID' => $arItemIDs['BUY_LINK'],
			'BASKET_PROP_DIV' => $arItemIDs['BASKET_PROP_DIV']
		),
		'LAST_ELEMENT' => $arItem['LAST_ELEMENT']
	);
	?>
		<script type="text/javascript">
			var <?=$strObName; ?> = new JCCatalogSectionViewed(<?=CUtil::PhpToJSObject($arJSParams, false, true); ?>);
		</script>
		<?
		
		$arJSParams['COMPARE'] = array(
			'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
			'COMPARE_PATH' => $arParams['COMPARE_PATH']
		);
		
		unset($emptyProductProperties);
		?>
		<script>
		var <?=$strObName; ?> = new JCCatalogSectionViewed(<?=CUtil::PhpToJSObject($arJSParams, false, true); ?>);
		</script>
	</div>
	</div>
<?
	}
	unset($elementDeleteParams, $elementDelete, $elementEdit);
	
	}
	?>
		</div>
	</div>
	<div class="clearfix"></div>
	<script>
	$(document).ready(function(e) {
		
		"use strict";
		if (window.outerWidth <= 768)
			return false;
		
		$('.bx_item_list_you_looked_slider').slick({
			slidesToShow: 5,
			slidesToScroll: 5,
			arrows: true
		});
	});
	</script>
	<?
}
?>
<? $frame->beginStub();?>
<? $frame->end();?>