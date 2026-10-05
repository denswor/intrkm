<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="shop_list_block">
    
    <?$APPLICATION->IncludeComponent(
        "bitrix:main.include",
        "",
        Array(
            "AREA_FILE_SHOW" => "file",
            "PATH" => "/include/shop_text.php",
        )
    );?>
<div id="filter_modile"><a href="#" class="btn">Выбрать города</a></div>
<script>
$('#filter_modile .btn').click(function(e) {
	
	var FilterPopup = BX.PopupWindowManager.create("FilterPopup", null, {
		autoHide: true,
		offsetLeft: 0,
		offsetTop: 0,
		overlay : true,
		draggable: {restrict:true},
		closeByEsc: true,
		closeIcon: {},
		content: BX("filter_container")
	});

	FilterPopup.show();
	
	return false;
});
</script>
    <div class="catalog-left-block" id="news_filter">
    	<?
		$arParams["FILTER_NAME"] = 'arFilterShops';
		?>
		<div id="filter_container">		
   		<?$APPLICATION->IncludeComponent(
			"bitrix:catalog.smart.filter",
			"",
			array(
				"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
				"IBLOCK_ID" => $arParams["IBLOCK_ID"],
				"SECTION_ID" => $arCurSection['ID'],
				"FILTER_NAME" => $arParams["FILTER_NAME"],
				"PRICE_CODE" => $arParams["PRICE_CODE"],
				"CACHE_TYPE" => $arParams["CACHE_TYPE"],
				"CACHE_TIME" => $arParams["CACHE_TIME"],
				"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
				"SAVE_IN_SESSION" => "Y",
				"FILTER_VIEW_MODE" => $arParams["FILTER_VIEW_MODE"],
				"XML_EXPORT" => "Y",
				"SECTION_TITLE" => "NAME",
				"SECTION_DESCRIPTION" => "DESCRIPTION",
				'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
				"TEMPLATE_THEME" => $arParams["TEMPLATE_THEME"],
				'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
				'CURRENCY_ID' => $arParams['CURRENCY_ID'],
				"SEF_MODE" => $arParams["SEF_MODE"],
				"SEF_RULE" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["smart_filter"],
				"SMART_FILTER_PATH" => $arResult["VARIABLES"]["SMART_FILTER_PATH"],
				"PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
                "DISPLAY_ELEMENT_COUNT" => "Y",
   			),
			$component,
			array('HIDE_ICONS' => 'Y')
		);?>
    </div>
	</div>

	<div class="catalog-main-block">
    <?$APPLICATION->IncludeComponent(
    	"bitrix:news.list",
    	"",
    	Array(
    		"IBLOCK_TYPE"	=>	$arParams["IBLOCK_TYPE"],
    		"IBLOCK_ID"	=>	$arParams["IBLOCK_ID"],
    		"NEWS_COUNT"	=>	$arParams["NEWS_COUNT"],
    		"SORT_BY1"	=>	$arParams["SORT_BY1"],
    		"SORT_ORDER1"	=>	$arParams["SORT_ORDER1"],
    		"SORT_BY2"	=>	$arParams["SORT_BY2"],
    		"SORT_ORDER2"	=>	$arParams["SORT_ORDER2"],
    		"FIELD_CODE"	=>	$arParams["LIST_FIELD_CODE"],
    		"PROPERTY_CODE"	=>	$arParams["LIST_PROPERTY_CODE"],
    		"DETAIL_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["detail"],
    		"SECTION_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
    		"IBLOCK_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["news"],
    		"DISPLAY_PANEL"	=>	$arParams["DISPLAY_PANEL"],
    		"SET_TITLE"	=>	$arParams["SET_TITLE"],
    		"SET_STATUS_404" => $arParams["SET_STATUS_404"],
    		"INCLUDE_IBLOCK_INTO_CHAIN"	=>	$arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
    		"CACHE_TYPE"	=>	$arParams["CACHE_TYPE"],
    		"CACHE_TIME"	=>	$arParams["CACHE_TIME"],
    		"CACHE_FILTER"	=>	$arParams["CACHE_FILTER"],
    		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
    		"DISPLAY_TOP_PAGER"	=>	$arParams["DISPLAY_TOP_PAGER"],
    		"DISPLAY_BOTTOM_PAGER"	=>	$arParams["DISPLAY_BOTTOM_PAGER"],
    		"PAGER_TITLE"	=>	$arParams["PAGER_TITLE"],
    		"PAGER_TEMPLATE"	=>	$arParams["PAGER_TEMPLATE"],
    		"PAGER_SHOW_ALWAYS"	=>	$arParams["PAGER_SHOW_ALWAYS"],
    		"PAGER_DESC_NUMBERING"	=>	$arParams["PAGER_DESC_NUMBERING"],
    		"PAGER_DESC_NUMBERING_CACHE_TIME"	=>	$arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
    		"PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
    		"DISPLAY_DATE"	=>	$arParams["DISPLAY_DATE"],
    		"DISPLAY_NAME"	=>	"Y",
    		"DISPLAY_PICTURE"	=>	$arParams["DISPLAY_PICTURE"],
    		"DISPLAY_PREVIEW_TEXT"	=>	$arParams["DISPLAY_PREVIEW_TEXT"],
    		"PREVIEW_TRUNCATE_LEN"	=>	$arParams["PREVIEW_TRUNCATE_LEN"],
    		"ACTIVE_DATE_FORMAT"	=>	$arParams["LIST_ACTIVE_DATE_FORMAT"],
    		"USE_PERMISSIONS"	=>	$arParams["USE_PERMISSIONS"],
    		"GROUP_PERMISSIONS"	=>	$arParams["GROUP_PERMISSIONS"],
    		"FILTER_NAME"	=>	$arParams["FILTER_NAME"],
    		"HIDE_LINK_WHEN_NO_DETAIL"	=>	$arParams["HIDE_LINK_WHEN_NO_DETAIL"],
    		"CHECK_DATES"	=>	$arParams["CHECK_DATES"],
            "USER_SHOP_ID" => $GLOBALS['USER_SHOP_ID']
    	),
    	$component
    );?>
    </div>
    <div class="clearfix"></div>
</div>
