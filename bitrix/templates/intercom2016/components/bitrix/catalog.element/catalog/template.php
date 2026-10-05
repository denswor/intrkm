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

$strMainID = $this->GetEditAreaId($arResult['ID']);
$arItemIDs = array(
	'ID' => $strMainID,
	'PICT' => $strMainID.'_pict',
	'DISCOUNT_PICT_ID' => $strMainID.'_dsc_pict',
	'STICKER_ID' => $strMainID.'_sticker',
	'BIG_SLIDER_ID' => $strMainID.'_big_slider',
	'BIG_IMG_CONT_ID' => $strMainID.'_bigimg_cont',
	'SLIDER_CONT_ID' => $strMainID.'_slider_cont',
	'SLIDER_LIST' => $strMainID.'_slider_list',
	'SLIDER_LEFT' => $strMainID.'_slider_left',
	'SLIDER_RIGHT' => $strMainID.'_slider_right',
	'OLD_PRICE' => $strMainID.'_old_price',
	'PRICE' => $strMainID.'_price',
	'DISCOUNT_PRICE' => $strMainID.'_price_discount',
	'SLIDER_CONT_OF_ID' => $strMainID.'_slider_cont_',
	'SLIDER_LIST_OF_ID' => $strMainID.'_slider_list_',
	'SLIDER_LEFT_OF_ID' => $strMainID.'_slider_left_',
	'SLIDER_RIGHT_OF_ID' => $strMainID.'_slider_right_',
	'QUANTITY' => $strMainID.'_quantity',
	'QUANTITY_DOWN' => $strMainID.'_quant_down',
	'QUANTITY_UP' => $strMainID.'_quant_up',
	'QUANTITY_MEASURE' => $strMainID.'_quant_measure',
	'QUANTITY_LIMIT' => $strMainID.'_quant_limit',
	'BASIS_PRICE' => $strMainID.'_basis_price',
	'BUY_LINK' => $strMainID.'_buy_link',
	'ADD_BASKET_LINK' => $strMainID.'_add_basket_link',
	'BASKET_ACTIONS' => $strMainID.'_basket_actions',
	'NOT_AVAILABLE_MESS' => $strMainID.'_not_avail',
	'COMPARE_LINK' => $strMainID.'_compare_link',
	'PROP' => $strMainID.'_prop_',
	'PROP_DIV' => $strMainID.'_skudiv',
	'DISPLAY_PROP_DIV' => $strMainID.'_sku_prop',
	'OFFER_GROUP' => $strMainID.'_set_group_',
	'BASKET_PROP_DIV' => $strMainID.'_basket_prop',
);
$strObName = 'ob'.preg_replace("/[^a-zA-Z0-9_]/", "x", $strMainID);
$templateData['JS_OBJ'] = $strObName;

$strTitle = (
	isset($arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_TITLE"]) && $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_TITLE"] != ''
	? $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_TITLE"]
	: $arResult['NAME']
);
$strAlt = (
	isset($arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_ALT"]) && $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_ALT"] != ''
	? $arResult["IPROPERTY_VALUES"]["ELEMENT_DETAIL_PICTURE_FILE_ALT"]
	: $arResult['NAME']
);

$arResult['MIN_PRICE'] = $arResult['ITEM_PRICES'][0];
CorrectMinPrice($arResult['MIN_PRICE']);

$arResult['CATALOG_AVAILABLE'] = $arResult['CATALOG_QUANTITY'] > 0 && $arResult['DISPLAY_PROPERTIES']['ZAPRETPOKUPKI']['VALUE_ENUM_ID'] != 226723?'Y':'N';
?>
<div class="bx_item_detail <?=$templateData['TEMPLATE_CLASS']?>" id="<?=$arItemIDs['ID']?>">
	<div class="catalog_item_first_block">
		<div class="bx_item_title">
			<? if (
				$arResult['DISPLAY_PROPERTIES']['KHIT_PRODAZH']['VALUE'] == 1
				|| 
				$arResult['DISPLAY_PROPERTIES']['NOVINKI']['VALUE'] == 1 
				|| 
				$arResult['DISPLAY_PROPERTIES']['NOVINKA']['VALUE'] == 1
                || !empty($arResult['DISPLAY_PROPERTIES']['SALE']['VALUE'])
			):?>
			<div class="label_container">
				<? if ($arResult['DISPLAY_PROPERTIES']['KHIT_PRODAZH']['VALUE'] == 1):?>
				<div class="label">Хит продаж</div>
				<? endif?>
				<? if ($arResult['DISPLAY_PROPERTIES']['NOVINKI']['VALUE'] == 1 || $arResult['DISPLAY_PROPERTIES']['NOVINKA']['VALUE'] == 1):?>
				<div class="label">Новинка</div>
				<? endif?>
				<? if (!empty($arResult['DISPLAY_PROPERTIES']['SALE']['VALUE'])):?>
                    <div class="label">Распродажа</div>
				<? endif?>
			</div>
			<? endif?>
			
			<h1><?
			echo (
				isset($arResult["IPROPERTY_VALUES"]["ELEMENT_PAGE_TITLE"]) && $arResult["IPROPERTY_VALUES"]["ELEMENT_PAGE_TITLE"] != ''
				? $arResult["IPROPERTY_VALUES"]["ELEMENT_PAGE_TITLE"]
				: $arResult["NAME"]
			); ?>
			</h1>
			<div class="clearfix"></div>
		</div>
		
		<div class="bx_item_artikul_container">
			<? if (!empty($arResult['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE'])):?>
			<div class="artikul">Артикул <span><?=$arResult['DISPLAY_PROPERTIES']['CML2_ARTICLE']['VALUE']?></span></div>
			<? endif?>
			<div class="quantity">
				<? if ($arResult['CATALOG_AVAILABLE'] == 'Y'):?>
					В наличии
				<? else:?>
					Под заказ
				<? endif?>
			</div>
		</div>

		<div class="catalog_item_right_block">
			<?
			$minPrice = (isset($arResult['RATIO_PRICE']) ? $arResult['RATIO_PRICE'] : $arResult['MIN_PRICE']);
			$minPrice['PRINT_DISCOUNT_VALUE'] = str_replace(' руб', '', $minPrice['PRINT_DISCOUNT_VALUE']);
			$minPrice['PRINT_DISCOUNT_VALUE'].= ' <span>руб</span>';
			
			/*if (!empty($arResult['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE']))
			{
				$minPrice['DISCOUNT_VALUE'] = $arResult['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE'];
				$minPrice['PRINT_VALUE'] = number_format($arResult['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE'], 0, '.',' ');
			}*/
								
			if ($arParams['SHOW_OLD_PRICE'] == 'Y' && $minPrice['DISCOUNT_DIFF'] > 0)
			{
			?>
				<div class="old_price" id="<?=$arItemIDs['OLD_PRICE']; ?>"><span><?=$minPrice['PRINT_VALUE']?></span></div>
			<?
			}
			?>
				<div class="item_current_price" id="<?=$arItemIDs['PRICE']?>">
                    <?
                    if (!empty($arResult['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE']))
                    {
	                    $minPrice['VALUE'] = $arResult['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE'];
	                    //$minPrice['DISCOUNT_VALUE'] = $arItem['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE'];
	                    $minPrice['PRINT_VALUE'] = number_format($arResult['DISPLAY_PROPERTIES']['OLD_PRICE']['VALUE'], 0, '.',' ');
                    }
                    if ($minPrice['DISCOUNT_VALUE'] < $minPrice['VALUE']) {
                    ?>
                    <div class="sale_price">
                        <?
						}
						echo str_replace('руб', '', $minPrice['PRINT_DISCOUNT_VALUE']);
						if ('Y' == $arParams['SHOW_OLD_PRICE'] && $minPrice['DISCOUNT_VALUE'] < $minPrice['VALUE'])
						{
                            if ($minPrice['DISCOUNT_VALUE'] > 0)
						        $procent = 100 - ceil(100 / ($minPrice['VALUE'] / $minPrice['DISCOUNT_VALUE']));
                            else
                                $procent = 0;
						?>
                        <span class="old_price">
                            <span><?=$minPrice['PRINT_VALUE']?></span>
                        </span>

                        <span class="rub">руб</span>

                        <div class="procent"><?=$procent?>%</div>
                    </div>
                        <?
                        }
                        else {
                            echo ' <span class="rub">руб</span>';
                        }
                    ?>
                    <?/*$minPrice['PRINT_DISCOUNT_VALUE']; */?>
                </div>
			<?
			if ($arParams['SHOW_OLD_PRICE'] == 'Y')
			{
				?>
				<div class="item_economy_price" id="<?=$arItemIDs['DISCOUNT_PRICE']; ?>" style="display: <?=($boolDiscountShow?'':'none')?>"><?=($boolDiscountShow ? GetMessage('CT_BCE_CATALOG_ECONOMY_INFO', array('#ECONOMY#' => $minPrice['PRINT_DISCOUNT_DIFF'])) : ''); ?></div>
			<?
			}
			?>
			<? //unset($minPrice)?>
			
			<div class="label_icon_container">
			
			<? if ($arParams['SHOW_OLD_PRICE'] == 'Y' && $minPrice['DISCOUNT_DIFF'] > 0):?>
				<div class="label_icon_new"><span></span>Скидка</div>
			<? endif?>
			<? if ($arResult['DISPLAY_PROPERTIES']['AKCII']['VALUE'] == 1):?>
				<div class="label_icon_akciya"><span></span>Акция</div>
			<? endif?>
			<? if (!empty($arResult['SALE']) && sizeof($arResult['SALE']) > 0):
				foreach ($arResult['SALE'] as $arSale):
				?>
				<a href="<?=$arSale['DETAIL_PAGE_URL']?>" title="<?=$arSale['NAME']?>" class="label_icon_akciya"><span></span>Акция</a>
			<?
				endforeach;
			endif;?>
			</div>
			<?
                  $promoList = getPromoList();
            ?>
 			<div class="how_get_item">
				<div class="text"> <span style="color: #000000;"><b>Цена указана за 1 единицу товара</b></span></div><br>
                <?
                $isPromoItem = false;
                foreach ($promoList as $promo) {

                    if (in_array(trim($arResult['DISPLAY_PROPERTIES']['ID']['VALUE'][0]), $promo['ELEMENT_CODES'])) {
                        $isPromoItem = true;

                        // Проверяем, заполнено ли свойство SRC у акции
                        if (!empty($promo['SRC'])) {
                            // Если да, выводим ссылку на SRC
                            echo '<a href="' . $promo['SRC'] . '"><img style="max-width: 255px" src="' . $promo['BANNER'] . '" alt="Баннер акции"></a>';
                        } else {
                            // Если нет, выводим ссылку на детальную страницу акции
                            echo '<a href="' . $promo['DETAIL_PAGE_URL'] . '"><img style="max-width: 255px" src="' . $promo['BANNER'] . '" alt="Баннер акции"></a>';
                        }

                        break;
                    }
                }
                ?>
				<!--a href="https://interkom-l.ru/catalog/avtoaksessuary_1/tovary_dlya_ukhoda_za_avto/shchetki_dlya_uborki_snega_1/?utm_source=stm&utm_medium=banner&utm_campaign=zimnyy-rasp"><img width="100%" alt="320.jpg" src="/upload/medialibrary/d9a/eiphyoddqyvhxwxpex9euy01dr5ejlsw/GIFka_m1-_1_.gif" ></a--><br>
				<!--a href="https://interkom-l.ru/promo/gotovsya-k-sezonu-poluchay-podarki/?utm_source=stm&utm_medium=banner&utm_campaign=sezon"><img width="100%" alt="320.jpg" src="/upload/medialibrary/d3d/tkur0n4xitmrz670v2kyj7ltomav5kqp/Osen_500.jpg"></a-->
				<!--a href="https://interkom-l.ru/info/news/shin_net_est_1000_tovarov_dlya_shinomontazha/?utm_source=stm&utm_medium=banner&utm_campaign=shinomantage"><img width="100%" alt="320.jpg" src="/upload/medialibrary/64e/11lynuulgs0vac2p7hagdyr3sh0u87rl/Banner-sayta-300_1.jpg" ></a-->
				<div class="text"> <span style="color: #ee1d24;"><b>Внимание! Товар доставляется с центрального склада.</b></span></div>
				<div class="text"> <span style="color: #ee1d24;"><b>Срок поставки в магазин — 1-2 дня. После заказа, дождитесь, пожалуйста,  звонка специалиста.</b></span></div><br>
				<div class="title">Как получить товар</div>
				<ul>
					<li>
						<div class="button"><a href="#" data-id="samovivoz">Самовывоз<span></span></a></div>
						<div class="text" id="samovivoz">
							<?$APPLICATION->IncludeComponent(
	"bitrix:main.include", 
	".default", 
	array(
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"AREA_FILE_RECURSIVE" => "Y",
		"PATH" => "/include/catalog_item_develiry_samovivoz.php",
		"COMPONENT_TEMPLATE" => ".default",
		"COMPOSITE_FRAME_MODE" => "Y",
		"COMPOSITE_FRAME_TYPE" => "STATIC"
	),
	false
);?>
						</div>
					</li>
					<li>
						<div class="button"><a href="#" data-id="dostavka">Доставка<span></span></a></div>
						<div class="text" id="dostavka">
							<?$APPLICATION->IncludeComponent(
	"bitrix:main.include", 
	".default", 
	array(
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"AREA_FILE_RECURSIVE" => "Y",
		"PATH" => "/include/catalog_item_develiry_dostavka.php",
		"COMPONENT_TEMPLATE" => ".default",
		"COMPOSITE_FRAME_MODE" => "Y",
		"COMPOSITE_FRAME_TYPE" => "STATIC"
	),
	false
);?>
						</div>
					</li>
					<? /*<li>
						<div class="button"><a href="#" data-id="express">Экспресс<span></span></a></div>
						<div class="text" id="express">
							<?$APPLICATION->IncludeComponent(
								"bitrix:main.include",
								"",
								Array(
									"AREA_FILE_SHOW" => "file",
									"AREA_FILE_SUFFIX" => "inc",
									"EDIT_TEMPLATE" => "",
									"AREA_FILE_RECURSIVE" => "Y",
									"PATH" => "/include/catalog_item_develiry_express.php"
								)
							);?>
						</div>
</li>*/?>
				</ul>
			</div>
			
			<div class="item_info_section">
<?
if (isset($arResult['OFFERS']) && !empty($arResult['OFFERS']))
{
	$canBuy = $arResult['OFFERS'][$arResult['OFFERS_SELECTED']]['CAN_BUY'];
}
else
{
	$canBuy = $arResult['CAN_BUY'];
}

if ($arResult['DISPLAY_PROPERTIES']['ZAPRETPOKUPKI']['VALUE_ENUM_ID'] == 226723 /*&& $arResult['ROOT_SECTION_ID'] == 4930*/) {
    $canBuy = false;
}

$buyBtnMessage = ($arParams['MESS_BTN_BUY'] != '' ? $arParams['MESS_BTN_BUY'] : GetMessage('CT_BCE_CATALOG_BUY'));
$addToBasketBtnMessage = ($arParams['MESS_BTN_ADD_TO_BASKET'] != '' ? $arParams['MESS_BTN_ADD_TO_BASKET'] : GetMessage('CT_BCE_CATALOG_ADD'));
$notAvailableMessage = ($arParams['MESS_NOT_AVAILABLE'] != '' ? $arParams['MESS_NOT_AVAILABLE'] : GetMessageJS('CT_BCE_CATALOG_NOT_AVAILABLE'));
$showBuyBtn = in_array('BUY', $arParams['ADD_TO_BASKET_ACTION']);
$showAddBtn = in_array('ADD', $arParams['ADD_TO_BASKET_ACTION']);

$showSubscribeBtn = false;
$compareBtnMessage = ($arParams['MESS_BTN_COMPARE'] != '' ? $arParams['MESS_BTN_COMPARE'] : GetMessage('CT_BCE_CATALOG_COMPARE'));

?>
	<div class="item_buttons">
		<span class="item_buttons_counter_block" id="<?=$arItemIDs['BASKET_ACTIONS']?>" style="display: <?=($canBuy ? '' : 'none'); ?>;">

		<div class="one_click">
			<a href="#" class="btn btn-white" onclick="return Buy1Click(<?=$arResult['ID']?>, '<?=addslashes($arResult['NAME'])?>', '<?=$minPrice['PRINT_DISCOUNT_VALUE']?>');">Купить в один клик</a>
		</div>
<?
	if ($showBuyBtn)
	{
?>
			<a href="javascript:void(0);" class="btn btn-black" id="<?=$arItemIDs['BUY_LINK']?>"><?=$buyBtnMessage?></a>
<?
	}
	if ($showAddBtn)
	{
?>
		<a href="javascript:void(0);" class="btn btn-black" id="<?=$arItemIDs['ADD_BASKET_LINK']?>"><?=$addToBasketBtnMessage; ?></a>
<?
	}
?>
		</span>
		<span id="<?=$arItemIDs['NOT_AVAILABLE_MESS']?>" class="bx_notavailable" style="display: <?=(!$canBuy ? '' : 'none')?>;"><?=$notAvailableMessage?></span>
	</div>
	<?
	if ($arParams['DISPLAY_COMPARE'])
	{
		?>
		<div class="compare"><a href="javascript:void(0);" id="<?=$arItemIDs['COMPARE_LINK']; ?>"><span></span> Добавить товар к сравнению</a></div>
	<?
	}
unset($showAddBtn, $showBuyBtn);
?>
</div>
		</div>
		
		<div class="catalog_item_left_block">
			<div class="photogallery-container" id="<?=$arItemIDs['BIG_SLIDER_ID']?>">
			<?
			if (sizeof($arResult['MORE_PHOTO']) > 0 && !empty($arResult['MORE_PHOTO'][0]['ID'])):
				reset($arResult['MORE_PHOTO']);
				$arFirstPhoto = current($arResult['MORE_PHOTO']);
			?>
			
			<div class="index-slider-list">
				<div class="index-slider-big" id="<?=$arItemIDs['BIG_IMG_CONT_ID']?>">
				<?
				foreach($arResult['MORE_PHOTO'] as $key => $arPhoto):
					$img = CFile::ResizeImageGet(
						$arPhoto['ID'],
						array('width' => 413, 'height' => 310),
						BX_RESIZE_IMAGE_PROPORTIONAL
					);
				?>
					<div class="item">
						<a href="<?=$arPhoto["SRC"]?>" title="<?=$arResult['NAME']?>" rel="photo">
						<img src="<?=$img["src"]?>"<? if($key == 0):?> id="<?=$arItemIDs['PICT']?>"<? endif?> loading="lazy" />
						</a>
					</div>
				<? endforeach;?>
				</div>
				<div class="index-slider-nav">
				<?
				foreach($arResult["MORE_PHOTO"] as $arPhoto):
					$img = CFile::ResizeImageGet(
						$arPhoto['ID'],
						array('width' => 92, 'height' => 92),
						BX_RESIZE_IMAGE_EXACT
					);
				?>
					<div class="nav-item">
						<img src="<?=$img["src"]?>" loading="lazy" alt="" />
					</div>
				<? endforeach;?>
				</div>
				<div class="clearfix"></div>
			</div>
		
			<? else:?>
			<div class="default-image" id="<?=$arItemIDs['BIG_IMG_CONT_ID']?>"><img src="<?=$templateFolder?>/images/no_photo.png" alt="<?=$arResult['NAME']?>" id="<?=$arItemIDs['PICT']?>" loading="lazy" /></div>
			<? endif?>
			</div>
		</div>
		
		<div class="catalog_item_center_block">
			<h2 class="sub_title">Характеристики</h2>
			<? if (!empty($arResult['DISPLAY_PROPERTIES']) || $arResult['SHOW_OFFERS_PROPS']): ?>
			<ul class="props">
			<?
			$arContinue = array(
				'KHIT_PRODAZH', 'NOVINKI', 'IS_DISCOUNT', 
				'CML2_ARTICLE', 'NOVINKA', 'CML2_TRAITS',
                'ZAPRETPOKUPKI', 'OLD_PRICE', 'IS_DISCOUNT', 'SALE'
			);
			foreach ($arResult['DISPLAY_PROPERTIES'] as $key => &$arOneProp)
			{
				if (in_array($key, $arContinue))
					continue;
			?>
			<li><?=$arOneProp['NAME']?> - <strong><?
				echo (
					is_array($arOneProp['DISPLAY_VALUE'])
					? implode(', ', $arOneProp['DISPLAY_VALUE'])
					: $arOneProp['DISPLAY_VALUE']
				); ?></strong></li>
			<?
			}
			unset($arOneProp);
			?>
			</ul>
			<? else:?>
			<p>Характеристики не указаны</p>
			<? endif?>


            <div class="store">
	            <?
				$APPLICATION->IncludeComponent(
		            "luxar:super",
		            "store_amount",
		            Array(
			            "CACHE_TIME" => 3600,
			            "ELEMENT_ID" => $arResult['ID'],
						"CAN_BUY" => $canBuy
		            ),
                    $component
	            );
				?>
            </div>

		</div>
		
		<div class="clearfix"></div>
	</div>

<?
$arJSParams = array(
	'CONFIG' => array(
		'USE_CATALOG' => $arResult['CATALOG'],
		'SHOW_QUANTITY' => $arParams['USE_PRODUCT_QUANTITY'],
		'SHOW_PRICE' => (isset($arResult['MIN_PRICE']) && !empty($arResult['MIN_PRICE']) && is_array($arResult['MIN_PRICE'])),
		'SHOW_DISCOUNT_PERCENT' => ($arParams['SHOW_DISCOUNT_PERCENT'] == 'Y'),
		'SHOW_OLD_PRICE' => ($arParams['SHOW_OLD_PRICE'] == 'Y'),
		'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
		'MAIN_PICTURE_MODE' => $arParams['DETAIL_PICTURE_MODE'],
		'SHOW_BASIS_PRICE' => ($arParams['SHOW_BASIS_PRICE'] == 'Y'),
		'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
		'SHOW_CLOSE_POPUP' => ($arParams['SHOW_CLOSE_POPUP'] == 'Y')
	),
	'VISUAL' => array(
		'ID' => $arItemIDs['ID'],
	),
	'PRODUCT_TYPE' => $arResult['CATALOG_TYPE'],
	'PRODUCT' => array(
		'ID' => $arResult['ID'],
		'PICT' => $arFirstPhoto,
		'NAME' => $arResult['~NAME'],
		'SUBSCRIPTION' => true,
		'PRICE' => $arResult['MIN_PRICE'],
		'BASIS_PRICE' => $arResult['MIN_BASIS_PRICE'],
		'SLIDER_COUNT' => $arResult['MORE_PHOTO_COUNT'],
		'SLIDER' => $arResult['MORE_PHOTO'],
		'CAN_BUY' => $arResult['CAN_BUY'],
		'CHECK_QUANTITY' => $arResult['CHECK_QUANTITY'],
		'QUANTITY_FLOAT' => is_double($arResult['CATALOG_MEASURE_RATIO']),
		'MAX_QUANTITY' => $arResult['CATALOG_QUANTITY'],
		'STEP_QUANTITY' => $arResult['CATALOG_MEASURE_RATIO'],
	),
	'BASKET' => array(
		'ADD_PROPS' => ($arParams['ADD_PROPERTIES_TO_BASKET'] == 'Y'),
		'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
		'PROPS' => $arParams['PRODUCT_PROPS_VARIABLE'],
		'EMPTY_PROPS' => $emptyProductProperties,
		'BASKET_URL' => $arParams['BASKET_URL'],
		'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
		'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
	)
);
if ($arParams['DISPLAY_COMPARE'])
{
	$arJSParams['COMPARE'] = array(
		'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
		'COMPARE_PATH' => $arParams['COMPARE_PATH']
	);
}
?>
	<div class="catalog-tab-list">
		<ul class="tabs">
			<li class="active"><a href="#hits">Описание товара</a></li>
			<li><a href="#acessories" style="font-size:16px;">Сопутствующие товары</a></li>
			<?php /*?><li><a href="#sezon">Сезонные товары</a></li><?php */?>
			<? if ('Y' == $arParams['USE_COMMENTS']):?><li><a href="#comments">Отзывы</a></li><? endif?>
		</ul>
		<div class="clearfix"></div>
		<div class="catalog-tab-container company-block-data">
			<div class="catalog-tab-item tab_hits active">
				<div class="bx_item_description">
				<?
				if ('html' == $arResult['DETAIL_TEXT_TYPE'])
					echo $arResult['DETAIL_TEXT'];
				else
				{
					?><p><?=$arResult['DETAIL_TEXT']?></p><?
				}
				?>
				</div>
			</div>
			<?
			$this->addExternalCss(SITE_TEMPLATE_PATH.'/components/bitrix/catalog.section/catalog_tab_slider/style.css');
			$this->addExternalJS(SITE_TEMPLATE_PATH.'/components/bitrix/catalog.section/catalog_tab_slider/script.js');
			?>
			<div class="catalog-tab-item tab_acessories">
				<div class="article-slider-container" id="slider-acessories">
<?
if ($arResult['IBLOCK_SECTION_ID'] > 0)
{
	CModule::IncludeModule("iblock");
	$arSection = CIBlockSection::GetList(
		array(),
		array(
			'IBLOCK_ID' => $arParams['IBLOCK_ID'],
			'ID' => $arResult['IBLOCK_SECTION_ID']
		),
		false,
		array('ID', 'UF_SOPUT', 'UF_SOPUT_CODE')
	)->GetNext();
	
	$arFilter = array();
	if (!empty($arSection['UF_SOPUT_CODE']))
	{
		$ex = explode(',', $arSection['UF_SOPUT_CODE']);
		foreach ($ex as &$v)
			$v = trim($v);
		
		if (sizeof($ex) > 0)
			$arFilter = array('PROPERTY_ID' => $ex);
	}
	elseif (isset($arSection['UF_SOPUT']) && sizeof($arSection['UF_SOPUT']) > 0)
	{
		$size = ceil(20 / sizeof($arSection['UF_SOPUT']));
		$ids = array();
		foreach ($arSection['UF_SOPUT'] as $SECTION_ID)
		{
			$resElements = CIBlockElement::GetList(
				array('SORT' => 'ASC'),
				array(
					'IBLOCK_ID' => $arParams['IBLOCK_ID'],
					'SECTION_ID' => $SECTION_ID,
					'!ID' => $arResult['ID'],
					'CATALOG_AVAILABLE' => 'Y',
					'ACTIVE' => 'Y',
				), false, array('nTopCount' => $size),
				array('ID')
			);
			while($row = $resElements->Fetch())
				$ids[] = $row['ID'];
		}
		
		if (sizeof($ids) > 0)
			$arFilter = array('ID' => $ids);
	}
	
	//d($arResult['IBLOCK_SECTION_ID']);
	//d($arSection);
	
	if (sizeof($arFilter) > 0)
		$GLOBALS['arFilterAcessories'] = $arFilter;
}

?>	
					<?$APPLICATION->IncludeComponent(
						"bitrix:catalog.section",
						"catalog_tab_slider",
						array(
							"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
							"IBLOCK_ID" => $arParams["IBLOCK_ID"],
							"ELEMENT_SORT_FIELD" => "SORT",
							"ELEMENT_SORT_ORDER" => "ASC",
							"ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
							"ELEMENT_SORT_ORDER2" => $arParams["ELEMENT_SORT_ORDER2"],
							"PROPERTY_CODE" => array('NOVINKI', 'IS_DISCOUNT', 'OLD_PRICE'),
							"META_KEYWORDS" => $arParams["LIST_META_KEYWORDS"],
							"META_DESCRIPTION" => $arParams["LIST_META_DESCRIPTION"],
							"BROWSER_TITLE" => $arParams["LIST_BROWSER_TITLE"],
							"SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
							"INCLUDE_SUBSECTIONS" => $arParams["INCLUDE_SUBSECTIONS"],
							"BASKET_URL" => $arParams["BASKET_URL"],
							"ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
							"PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
							"SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
							"PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
							"PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
							"FILTER_NAME" => "arFilterAcessories",
							"CACHE_TYPE" => $arParams["CACHE_TYPE"],
							"CACHE_TIME" => $arParams["CACHE_TIME"],
							"CACHE_FILTER" => $arParams["CACHE_FILTER"],
							"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
							"SET_TITLE" => $arParams["SET_TITLE"],
							"MESSAGE_404" => $arParams["MESSAGE_404"],
							"SET_STATUS_404" => $arParams["SET_STATUS_404"],
							"SHOW_404" => $arParams["SHOW_404"],
							"FILE_404" => $arParams["FILE_404"],
							"DISPLAY_COMPARE" => 'Y',
							"PAGE_ELEMENT_COUNT" => $arParams["PAGE_ELEMENT_COUNT"],
							"LINE_ELEMENT_COUNT" => $arParams["LINE_ELEMENT_COUNT"],
							"PRICE_CODE" => $arParams["PRICE_CODE"],
							"USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
							"SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
				
							"PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
							"USE_PRODUCT_QUANTITY" => $arParams['USE_PRODUCT_QUANTITY'],
							"ADD_PROPERTIES_TO_BASKET" => (isset($arParams["ADD_PROPERTIES_TO_BASKET"]) ? $arParams["ADD_PROPERTIES_TO_BASKET"] : ''),
							"PARTIAL_PRODUCT_PROPERTIES" => (isset($arParams["PARTIAL_PRODUCT_PROPERTIES"]) ? $arParams["PARTIAL_PRODUCT_PROPERTIES"] : ''),
							"PRODUCT_PROPERTIES" => array(),
				
							"DISPLAY_TOP_PAGER" => 'N',
							"DISPLAY_BOTTOM_PAGER" => 'N',
							"PAGER_TITLE" => $arParams["PAGER_TITLE"],
							"PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
							"PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
							"PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
							"PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
							"PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
							"PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
							"PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
							"PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
				
							"OFFERS_CART_PROPERTIES" => $arParams["OFFERS_CART_PROPERTIES"],
							"OFFERS_FIELD_CODE" => $arParams["LIST_OFFERS_FIELD_CODE"],
							"OFFERS_PROPERTY_CODE" => $arParams["LIST_OFFERS_PROPERTY_CODE"],
							"OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
							"OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
							"OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
							"OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
							"OFFERS_LIMIT" => $arParams["LIST_OFFERS_LIMIT"],
				
							"SECTION_ID" => "",
							"SECTION_CODE" => "",
							"SHOW_ALL_WO_SECTION" => "Y",
							"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
							"DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["element"],
							"USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
							'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
							'CURRENCY_ID' => $arParams['CURRENCY_ID'],
							'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
				
							'LABEL_PROP' => $arParams['LABEL_PROP'],
							'ADD_PICT_PROP' => $arParams['ADD_PICT_PROP'],
							'PRODUCT_DISPLAY_MODE' => $arParams['PRODUCT_DISPLAY_MODE'],
				
							'OFFER_ADD_PICT_PROP' => $arParams['OFFER_ADD_PICT_PROP'],
							'OFFER_TREE_PROPS' => $arParams['OFFER_TREE_PROPS'],
							'PRODUCT_SUBSCRIPTION' => $arParams['PRODUCT_SUBSCRIPTION'],
							'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'],
							'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'],
							'MESS_BTN_BUY' => $arParams['MESS_BTN_BUY'],
							'MESS_BTN_ADD_TO_BASKET' => $arParams['MESS_BTN_ADD_TO_BASKET'],
							'MESS_BTN_SUBSCRIBE' => $arParams['MESS_BTN_SUBSCRIBE'],
							'MESS_BTN_DETAIL' => $arParams['MESS_BTN_DETAIL'],
							'MESS_NOT_AVAILABLE' => $arParams['MESS_NOT_AVAILABLE'],
				
							'TEMPLATE_THEME' => (isset($arParams['TEMPLATE_THEME']) ? $arParams['TEMPLATE_THEME'] : ''),
							"ADD_SECTIONS_CHAIN" => "N",
							'ADD_TO_BASKET_ACTION' => $basketAction,
							'SHOW_CLOSE_POPUP' => isset($arParams['COMMON_SHOW_CLOSE_POPUP']) ? $arParams['COMMON_SHOW_CLOSE_POPUP'] : '',
							'COMPARE_PATH' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['compare'],
							'BACKGROUND_IMAGE' => (isset($arParams['SECTION_BACKGROUND_IMAGE']) ? $arParams['SECTION_BACKGROUND_IMAGE'] : ''),
							'DISABLE_INIT_JS_IN_COMPONENT' => (isset($arParams['DISABLE_INIT_JS_IN_COMPONENT']) ? $arParams['DISABLE_INIT_JS_IN_COMPONENT'] : '')
						),
						$component
					);?>
				</div>
			</div>
			<?php /*?><div class="catalog-tab-item tab_sezon">
				<div class="article-slider-container" id="slider-sezon">	
					<?$APPLICATION->IncludeComponent(
						"bitrix:catalog.section",
						"catalog_tab_slider",
						array(
							"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
							"IBLOCK_ID" => $arParams["IBLOCK_ID"],
							"ELEMENT_SORT_FIELD" => $arParams["ELEMENT_SORT_FIELD"],
							"ELEMENT_SORT_ORDER" => $arParams["ELEMENT_SORT_ORDER"],
							"ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
							"ELEMENT_SORT_ORDER2" => $arParams["ELEMENT_SORT_ORDER2"],
							"PROPERTY_CODE" => array('NOVINKI', 'IS_DISCOUNT', 'OLD_PRICE'),
							"META_KEYWORDS" => $arParams["LIST_META_KEYWORDS"],
							"META_DESCRIPTION" => $arParams["LIST_META_DESCRIPTION"],
							"BROWSER_TITLE" => $arParams["LIST_BROWSER_TITLE"],
							"SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
							"INCLUDE_SUBSECTIONS" => $arParams["INCLUDE_SUBSECTIONS"],
							"BASKET_URL" => $arParams["BASKET_URL"],
							"ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
							"PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
							"SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
							"PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
							"PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
							"FILTER_NAME" => "arFilterSezon",
							"CACHE_TYPE" => $arParams["CACHE_TYPE"],
							"CACHE_TIME" => $arParams["CACHE_TIME"],
							"CACHE_FILTER" => $arParams["CACHE_FILTER"],
							"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
							"SET_TITLE" => $arParams["SET_TITLE"],
							"MESSAGE_404" => $arParams["MESSAGE_404"],
							"SET_STATUS_404" => $arParams["SET_STATUS_404"],
							"SHOW_404" => $arParams["SHOW_404"],
							"FILE_404" => $arParams["FILE_404"],
							"DISPLAY_COMPARE" => 'Y',
							"PAGE_ELEMENT_COUNT" => $arParams["PAGE_ELEMENT_COUNT"],
							"LINE_ELEMENT_COUNT" => $arParams["LINE_ELEMENT_COUNT"],
							"PRICE_CODE" => $arParams["PRICE_CODE"],
							"USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
							"SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
				
							"PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
							"USE_PRODUCT_QUANTITY" => $arParams['USE_PRODUCT_QUANTITY'],
							"ADD_PROPERTIES_TO_BASKET" => (isset($arParams["ADD_PROPERTIES_TO_BASKET"]) ? $arParams["ADD_PROPERTIES_TO_BASKET"] : ''),
							"PARTIAL_PRODUCT_PROPERTIES" => (isset($arParams["PARTIAL_PRODUCT_PROPERTIES"]) ? $arParams["PARTIAL_PRODUCT_PROPERTIES"] : ''),
							"PRODUCT_PROPERTIES" => array(),
				
							"DISPLAY_TOP_PAGER" => 'N',
							"DISPLAY_BOTTOM_PAGER" => 'N',
							"PAGER_TITLE" => $arParams["PAGER_TITLE"],
							"PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
							"PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
							"PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
							"PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
							"PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
							"PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
							"PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
							"PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
				
							"OFFERS_CART_PROPERTIES" => $arParams["OFFERS_CART_PROPERTIES"],
							"OFFERS_FIELD_CODE" => $arParams["LIST_OFFERS_FIELD_CODE"],
							"OFFERS_PROPERTY_CODE" => $arParams["LIST_OFFERS_PROPERTY_CODE"],
							"OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
							"OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
							"OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
							"OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
							"OFFERS_LIMIT" => $arParams["LIST_OFFERS_LIMIT"],
				
							"SECTION_ID" => "",
							"SECTION_CODE" => "",
							"SHOW_ALL_WO_SECTION" => "Y",
							"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
							"DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["element"],
							"USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
							'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
							'CURRENCY_ID' => $arParams['CURRENCY_ID'],
							'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
				
							'LABEL_PROP' => $arParams['LABEL_PROP'],
							'ADD_PICT_PROP' => $arParams['ADD_PICT_PROP'],
							'PRODUCT_DISPLAY_MODE' => $arParams['PRODUCT_DISPLAY_MODE'],
				
							'OFFER_ADD_PICT_PROP' => $arParams['OFFER_ADD_PICT_PROP'],
							'OFFER_TREE_PROPS' => $arParams['OFFER_TREE_PROPS'],
							'PRODUCT_SUBSCRIPTION' => $arParams['PRODUCT_SUBSCRIPTION'],
							'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'],
							'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'],
							'MESS_BTN_BUY' => $arParams['MESS_BTN_BUY'],
							'MESS_BTN_ADD_TO_BASKET' => $arParams['MESS_BTN_ADD_TO_BASKET'],
							'MESS_BTN_SUBSCRIBE' => $arParams['MESS_BTN_SUBSCRIBE'],
							'MESS_BTN_DETAIL' => $arParams['MESS_BTN_DETAIL'],
							'MESS_NOT_AVAILABLE' => $arParams['MESS_NOT_AVAILABLE'],
				
							'TEMPLATE_THEME' => (isset($arParams['TEMPLATE_THEME']) ? $arParams['TEMPLATE_THEME'] : ''),
							"ADD_SECTIONS_CHAIN" => "N",
							'ADD_TO_BASKET_ACTION' => $basketAction,
							'SHOW_CLOSE_POPUP' => isset($arParams['COMMON_SHOW_CLOSE_POPUP']) ? $arParams['COMMON_SHOW_CLOSE_POPUP'] : '',
							'COMPARE_PATH' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['compare'],
							'BACKGROUND_IMAGE' => (isset($arParams['SECTION_BACKGROUND_IMAGE']) ? $arParams['SECTION_BACKGROUND_IMAGE'] : ''),
							'DISABLE_INIT_JS_IN_COMPONENT' => (isset($arParams['DISABLE_INIT_JS_IN_COMPONENT']) ? $arParams['DISABLE_INIT_JS_IN_COMPONENT'] : '')
						),
						$component
					);?>
				</div>
			</div><?php */?>
			<? if ('Y' == $arParams['USE_COMMENTS']):?>
			<div class="catalog-tab-item tab_comments">
				<?$APPLICATION->IncludeComponent(
					"bitrix:catalog.comments",
					"",
					array(
						"ELEMENT_ID" => $arResult['ID'],
						"ELEMENT_CODE" => "",
						"IBLOCK_ID" => $arParams['IBLOCK_ID'],
						"SHOW_DEACTIVATED" => $arParams['SHOW_DEACTIVATED'],
						"URL_TO_COMMENT" => "",
						"WIDTH" => "",
						"COMMENTS_COUNT" => "5",
						"BLOG_USE" => $arParams['BLOG_USE'],
						"FB_USE" => $arParams['FB_USE'],
						"FB_APP_ID" => $arParams['FB_APP_ID'],
						"VK_USE" => $arParams['VK_USE'],
						"VK_API_ID" => $arParams['VK_API_ID'],
						"CACHE_TYPE" => $arParams['CACHE_TYPE'],
						"CACHE_TIME" => $arParams['CACHE_TIME'],
						'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
						"BLOG_TITLE" => "",
						"BLOG_URL" => $arParams['BLOG_URL'],
						"PATH_TO_SMILE" => "",
						"EMAIL_NOTIFY" => $arParams['BLOG_EMAIL_NOTIFY'],
						"AJAX_POST" => "Y",
						"SHOW_SPAM" => "Y",
						"SHOW_RATING" => "N",
						"FB_TITLE" => "",
						"FB_USER_ADMIN_ID" => "",
						"FB_COLORSCHEME" => "light",
						"FB_ORDER_BY" => "reverse_time",
						"VK_TITLE" => "",
						"TEMPLATE_THEME" => $arParams['~TEMPLATE_THEME']
					),
					$component,
					array("HIDE_ICONS" => "Y")
				);?>
			</div>
			<? endif?>
		</div>
	</div>
</div>
<?
?>
<script type="text/javascript">
var <?=$strObName; ?> = new JCCatalogElement(<?=CUtil::PhpToJSObject($arJSParams, false, true); ?>);
BX.message({
	ECONOMY_INFO_MESSAGE: '<?=GetMessageJS('CT_BCE_CATALOG_ECONOMY_INFO'); ?>',
	BASIS_PRICE_MESSAGE: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_BASIS_PRICE') ?>',
	TITLE_ERROR: '<?=GetMessageJS('CT_BCE_CATALOG_TITLE_ERROR') ?>',
	TITLE_BASKET_PROPS: '<?=GetMessageJS('CT_BCE_CATALOG_TITLE_BASKET_PROPS') ?>',
	BASKET_UNKNOWN_ERROR: '<?=GetMessageJS('CT_BCE_CATALOG_BASKET_UNKNOWN_ERROR') ?>',
	BTN_SEND_PROPS: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_SEND_PROPS'); ?>',
	BTN_MESSAGE_BASKET_REDIRECT: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_BASKET_REDIRECT') ?>',
	BTN_MESSAGE_CLOSE: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_CLOSE'); ?>',
	BTN_MESSAGE_CLOSE_POPUP: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_CLOSE_POPUP'); ?>',
	TITLE_SUCCESSFUL: '<?=GetMessageJS('CT_BCE_CATALOG_ADD_TO_BASKET_OK'); ?>',
	COMPARE_MESSAGE_OK: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_COMPARE_OK') ?>',
	COMPARE_UNKNOWN_ERROR: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_COMPARE_UNKNOWN_ERROR') ?>',
	COMPARE_TITLE: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_COMPARE_TITLE') ?>',
	BTN_MESSAGE_COMPARE_REDIRECT: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_COMPARE_REDIRECT') ?>',
	SITE_ID: '<?=SITE_ID; ?>'
});
</script>