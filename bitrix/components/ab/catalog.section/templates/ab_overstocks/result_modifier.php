<?php

CModule::IncludeModule('iblock');
CModule::IncludeModule('catalog');

$this->__component->SetResultCacheKeys(array("ID", "NAME", "ID_LIST", "CACHED_TPL", "PRODUCT_ID"));

$arResult['SHOW_PROPERTIES'] = GetSectionPropertyCodes($arResult['ID']);
// ---------------------------------------------------------------------------------------------------------------------

$min_order = GetMinOrderForSection($arResult['ID'], $arResult['IBLOCK_ID']);

foreach($arResult['ITEMS'] as &$arItem)
{
    if($arItem['PREVIEW_PICTURE']['ID'] > 0)
    {
        $arItem['PREVIEW_PICTURE'] = ABResizeImageGet($arItem['PREVIEW_PICTURE']['ID'], array('width' => 110, 'height' => 200));
    }
    elseif($arItem['DETAIL_PICTURE']['ID'] > 0)
    {
        $arItem['PREVIEW_PICTURE'] = ABResizeImageGet($arItem['DETAIL_PICTURE']['ID'], array('width' => 110, 'height' => 200));
    }
    else
    {
        $arItem['PREVIEW_PICTURE'] = GetDefaultPicture();
    }
    
    $arItem['ENROUTE'] = $arItem['PROPERTIES']['ENROUTE_STATUS']['VALUE'];
                
	if($arItem['ENROUTE'] == 1) {
		$arItem['STOCK'] = 'Поступление в <br />течение 10 дней';					
	}
	else{
		$arItem['STOCK'] = 'Под заказ <br />(доставка 14 дней)';
	}

    // заглушки пока
    $arItem['IS_ACTION'] = false;

    $arItem['IS_TUNING'] = !empty($arItem['PROPERTIES']['TUNING']['VALUE']);

    if(!empty($arItem['PROPERTIES']['PICTURE_ALT']['VALUE']))
    {
        $arItem['PICTURE_ALT'] = $arItem['PROPERTIES']['PICTURE_ALT']['VALUE'];
    }
    else
    {
        $arItem['PICTURE_ALT'] = $arResult['NAME'];
    }

    $arResult['ID_LIST'][] = $arItem['ID'];

    // характеристики товара

    // ограничиваем список отображаемых свойств товара
    $props4show = array("CML2_ARTICLE", "MANUFACTURER");

    foreach($arResult['SHOW_PROPERTIES'] as $property_code)
    {
        if(!in_array($property_code, $props4show)) continue;

        if( is_array($arItem['PROPERTIES'][$property_code]) && !empty($arItem['PROPERTIES'][$property_code]['VALUE']) )
        {
            $arItem['FEATURES'][] = array(
                'NAME' => $arItem['PROPERTIES'][$property_code]['NAME'],
                'VALUE' => $arItem['PROPERTIES'][$property_code]['VALUE']
            );
        }
    }

    $arItem['FEATURES'][] = array('NAME' => 'Минимальный заказ', 'VALUE' => $min_order . ' шт');

    //ParseTextProperties($arItem['~PREVIEW_TEXT'], $arItem['FEATURES']);

    $arResult['ID_LIST'][] = $arItem['ID'];

}

$arResult['BASE_PRICE_ID'] = GetBasePriceID();
$arResult['WHOLESALE_PRICE_ID'] = GetWholesalePriceID();

if(InGroup(UG_OPT)){
    $arResult['SHOW_MINIMIZED'] = 3;
}else{
    $arResult['SHOW_MINIMIZED'] = 1;
}


//if($_SESSION['CATALOG_MINIMIZED']) $arResult['SHOW_MINIMIZED'] = true;
/*
if($_SESSION['CATALOG_MINIMIZED'] == 1){
    $arResult['SHOW_MINIMIZED'] = 1;
}else if($_SESSION['CATALOG_MINIMIZED'] == 2){
    $arResult['SHOW_MINIMIZED'] = 2;
}else if($_SESSION['CATALOG_MINIMIZED'] == 3){
    $arResult['SHOW_MINIMIZED'] = 3;
}else{
    if(InGroup(UG_OPT)){
        $arResult['SHOW_MINIMIZED'] = 3;
    }else{
        $arResult['SHOW_MINIMIZED'] = 1;
    }
}*/
