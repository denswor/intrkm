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
<?
if (!empty($arResult['ITEMS']))
{
	$templateLibrary = array('popup');
	$currencyList = '';
	if (!empty($arResult['CURRENCIES']))
	{
		$templateLibrary[] = 'currency';
		$currencyList = CUtil::PhpToJSObject($arResult['CURRENCIES'], false, true, true);
	}
	$templateData = array(
		'TEMPLATE_THEME' => $this->GetFolder().'/themes/'.$arParams['TEMPLATE_THEME'].'/style.css',
		'TEMPLATE_CLASS' => 'bx_'.$arParams['TEMPLATE_THEME'],
		'TEMPLATE_LIBRARY' => $templateLibrary,
		'CURRENCIES' => $currencyList
	);
	unset($currencyList, $templateLibrary);

	$strElementEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_EDIT");
	$strElementDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_DELETE");
	$arElementDeleteParams = array("CONFIRM" => GetMessage('CT_BCS_TPL_ELEMENT_DELETE_CONFIRM'));
	
	if ($arParams["DISPLAY_TOP_PAGER"])
	{
		?><?=$arResult["NAV_STRING"]?><?
	}
	
	$compareBtnMessage = ($arParams['MESS_BTN_COMPARE'] != '' ? $arParams['MESS_BTN_COMPARE'] : GetMessage('CT_BCS_TPL_MESS_BTN_COMPARE'));
	
	$leaveProps = array(
		'KHIT_PRODAZH', 'NOVINKI', 'IS_DISCOUNT', 'CML2_ARTICLE', 'NOVINKA', 'CML2_TRAITS',
	);
?>
<div class="bx_catalog_list_home catalog_line_container">
	<?
foreach ($arResult['ITEMS'] as $key => $arItem)
{
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], $strElementEdit);
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], $strElementDelete, $arElementDeleteParams);
	$strMainID = $this->GetEditAreaId($arItem['ID']);

	$arItemIDs = array(
		'ID' => $strMainID,
		'PICT' => $strMainID.'_pict',
		'SECOND_PICT' => $strMainID.'_secondpict',
		'STICKER_ID' => $strMainID.'_sticker',
		'SECOND_STICKER_ID' => $strMainID.'_secondsticker',
		'QUANTITY' => $strMainID.'_quantity',
		'QUANTITY_DOWN' => $strMainID.'_quant_down',
		'QUANTITY_UP' => $strMainID.'_quant_up',
		'QUANTITY_MEASURE' => $strMainID.'_quant_measure',
		'BUY_LINK' => $strMainID.'_buy_link',
		'BASKET_ACTIONS' => $strMainID.'_basket_actions',
		'NOT_AVAILABLE_MESS' => $strMainID.'_not_avail',
		'SUBSCRIBE_LINK' => $strMainID.'_subscribe',
		'COMPARE_LINK' => $strMainID.'_compare_link',

		'PRICE' => $strMainID.'_price',
		'DSC_PERC' => $strMainID.'_dsc_perc',
		'SECOND_DSC_PERC' => $strMainID.'_second_dsc_perc',
		'PROP_DIV' => $strMainID.'_sku_tree',
		'PROP' => $strMainID.'_prop_',
		'DISPLAY_PROP_DIV' => $strMainID.'_sku_prop',
		'BASKET_PROP_DIV' => $strMainID.'_basket_prop',
	);

	$strObName = 'ob'.preg_replace("/[^a-zA-Z0-9_]/", "x", $strMainID);

	$productTitle = (
		isset($arItem['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'])&& $arItem['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'] != ''
		? $arItem['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']
		: $arItem['NAME']
	);
	$imgTitle = (
		isset($arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_TITLE']) && $arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_TITLE'] != ''
		? $arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_TITLE']
		: $arItem['NAME']
	);

    $arItem['MIN_PRICE'] = $arItem['ITEM_PRICES'][0];
    CorrectMinPrice($arItem['MIN_PRICE']);


    $minPrice = false;
	if (isset($arItem['MIN_PRICE']) || isset($arItem['RATIO_PRICE']))
		$minPrice = (isset($arItem['RATIO_PRICE']) ? $arItem['RATIO_PRICE'] : $arItem['MIN_PRICE']);

	?>
	<div class="bx_catalog_item" data-id="<?=$arItem['ID']?>">
		<div class="bx_catalog_item_container" id="<?=$strMainID?>">
			<div class="catalog_item_header">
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
				<div class="bx_catalog_item_title"><?=$productTitle?></div>
				<div class="clearfix"></div>
			</div>
			<div class="catalog_item_content">
				<div class="catalog_item_right">
					<div class="quantity">
						<? if ($arItem['CATALOG_AVAILABLE'] == 'Y'):?>
							В наличии
						<? else:?>
							Под заказ
						<? endif?>
					</div>
					
					<div class="bx_catalog_item_price">
					<div id="<?=$arItemIDs['PRICE']?>" class="bx_price">
					<?
					if (!empty($minPrice))
					{
						$minPrice['PRINT_DISCOUNT_VALUE'] = str_replace(' руб', '', $minPrice['PRINT_DISCOUNT_VALUE']);
						$minPrice['PRINT_DISCOUNT_VALUE'].= ' <span>руб</span>';
						?>
						
						<?
						if (!empty($arItem['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE']))
						{
							$minPrice['DISCOUNT_VALUE'] = $arItem['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE'];
							$minPrice['PRINT_VALUE'] = number_format($arItem['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE'], 0, '.',' ');
						}
						if ('Y' == $arParams['SHOW_OLD_PRICE'] && $minPrice['DISCOUNT_VALUE'] < $minPrice['VALUE'])
						{
							?><div class="old_price"><span><?=$minPrice['PRINT_VALUE']?></span></div><?
						}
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
					?>
					</div>
				<ul class="dostavka">
					<li><strong>Самовывоз:</strong> сегодня</li>
				</ul>
	<?
	$showSubscribeBtn = false;
	if (!isset($arItem['OFFERS']) || empty($arItem['OFFERS']))
	{
		if ($arItem['CAN_BUY'])
		{
			?>
            <div class="bx_catalog_item_controls_blocktwo">
                <a class="btn btn-black" href="#" onclick="return ucenka.add(<?=$arItem['ID']?>)" rel="nofollow"><?
                if ($arParams['ADD_TO_BASKET_ACTION'] == 'BUY')
                {
                    echo ('' != $arParams['MESS_BTN_BUY'] ? $arParams['MESS_BTN_BUY'] : GetMessage('CT_BCS_TPL_MESS_BTN_BUY'));
                }
                else
                {
                    echo ('' != $arParams['MESS_BTN_ADD_TO_BASKET'] ? $arParams['MESS_BTN_ADD_TO_BASKET'] : GetMessage('CT_BCS_TPL_MESS_BTN_ADD_TO_BASKET'));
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
			'SHOW_QUANTITY' => ($arParams['USE_PRODUCT_QUANTITY'] == 'Y'),
			'SHOW_ADD_BASKET_BTN' => false,
			'SHOW_BUY_BTN' => true,
			'SHOW_ABSENT' => true,
			'SHOW_OLD_PRICE' => ('Y' == $arParams['SHOW_OLD_PRICE']),
			'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
			'SHOW_CLOSE_POPUP' => ($arParams['SHOW_CLOSE_POPUP'] == 'Y'),
			'SHOW_DISCOUNT_PERCENT' => ('Y' == $arParams['SHOW_DISCOUNT_PERCENT']),
			'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
			'PRODUCT' => array(
				'ID' => $arItem['ID'],
				'NAME' => $productTitle,
				'PICT' => ('Y' == $arItem['SECOND_PICT'] ? $arItem['PREVIEW_PICTURE_SECOND'] : $arItem['PREVIEW_PICTURE']),
				'CAN_BUY' => $arItem["CAN_BUY"],
				'SUBSCRIPTION' => ('Y' == $arItem['CATALOG_SUBSCRIPTION']),
				'CHECK_QUANTITY' => $arItem['CHECK_QUANTITY'],
				'MAX_QUANTITY' => $arItem['CATALOG_QUANTITY'],
				'STEP_QUANTITY' => $arItem['CATALOG_MEASURE_RATIO'],
				'QUANTITY_FLOAT' => is_double($arItem['CATALOG_MEASURE_RATIO']),
				'SUBSCRIBE_URL' => $arItem['~SUBSCRIBE_URL'],
				'BASIS_PRICE' => $arItem['MIN_BASIS_PRICE']
			),
			'BASKET' => array(
				'ADD_PROPS' => ('Y' == $arParams['ADD_PROPERTIES_TO_BASKET']),
				'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
				'PROPS' => $arParams['PRODUCT_PROPS_VARIABLE'],
				'EMPTY_PROPS' => $emptyProductProperties,
				'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
				'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
			),
			'VISUAL' => array(
				'ID' => $arItemIDs['ID'],
				'PICT_ID' => ('Y' == $arItem['SECOND_PICT'] ? $arItemIDs['SECOND_PICT'] : $arItemIDs['PICT']),
				'QUANTITY_ID' => $arItemIDs['QUANTITY'],
				'QUANTITY_UP_ID' => $arItemIDs['QUANTITY_UP'],
				'QUANTITY_DOWN_ID' => $arItemIDs['QUANTITY_DOWN'],
				'PRICE_ID' => $arItemIDs['PRICE'],
				'BUY_ID' => $arItemIDs['BUY_LINK'],
				'BASKET_PROP_DIV' => $arItemIDs['BASKET_PROP_DIV'],
				'BASKET_ACTIONS_ID' => $arItemIDs['BASKET_ACTIONS'],
				'NOT_AVAILABLE_MESS' => $arItemIDs['NOT_AVAILABLE_MESS'],
				'COMPARE_LINK_ID' => $arItemIDs['COMPARE_LINK']
			),
			'LAST_ELEMENT' => $arItem['LAST_ELEMENT']
		);
		if ($arParams['DISPLAY_COMPARE'])
		{
			$arJSParams['COMPARE'] = array(
				'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
				'COMPARE_PATH' => $arParams['COMPARE_PATH']
			);
		}
		unset($emptyProductProperties);
?>
<script>
var <?=$strObName; ?> = new JCCatalogSection(<?=CUtil::PhpToJSObject($arJSParams, false, true); ?>);
</script>
<?
	}
	?>
				</div>
				
				<div class="catalog_item_left">
					<div class="artikul">Артикул: <span><?=$arItem['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE']?></span></div>
					<div class="catalog_image_container">
						<span id="<?=$arItemIDs['PICT']; ?>" class="bx_catalog_item_images" style="background-image: url('<?=$arItem['PREVIEW_PICTURE']['SRC']; ?>')" title="<?=$imgTitle; ?>"></span>
					<?
					if ($arItem['SECOND_PICT'])
					{
						?>
                        <span id="<?=$arItemIDs['SECOND_PICT']; ?>" class="bx_catalog_item_images_double" style="background-image: url('<?=(
								!empty($arItem['PREVIEW_PICTURE_SECOND'])
								? $arItem['PREVIEW_PICTURE_SECOND']['SRC']
								: $arItem['PREVIEW_PICTURE']['SRC']
							); ?>');" title="<?=$imgTitle; ?>"></span>
                        <?
					}
					?>
					</div>
				</div>
				
				<div class="catalog_item_center">
                    <div class="detail"><?=$arItem['DETAIL_TEXT']?></div>
					<?
					$arProps = array();
					foreach ($arItem['DISPLAY_PROPERTIES'] as $key => $val)
					{
						if (in_array($key, $leaveProps))
							continue;						
						
						if (is_array($val['DISPLAY_VALUE']))
							$val['DISPLAY_VALUE'] = implode(', ', $val['DISPLAY_VALUE']);
						
						$arProps[] = '<li>'.$val['NAME'].': <span>'.$val['DISPLAY_VALUE'].'</span></li>';
					}
					
					$arProps = array_chunk($arProps, ceil(sizeof($arProps) / 2));
					
					foreach ($arProps as $arData):
					?>
					<ul class="catalog_item_props">
						<?
						foreach ($arData as $v)
							echo $v;
						?>
					</ul>
					<? endforeach;?>
					<div class="clearfix"></div>
				</div>
				
				<div class="clearfix"></div>
			</div>
		</div>
	</div>
<?
}
?>
</div>
<?
	if ($arParams["DISPLAY_BOTTOM_PAGER"])
	{
		?><?=$arResult["NAV_STRING"]?><?
	}
}
?>