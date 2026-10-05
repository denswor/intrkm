<?php 

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

if (!CModule::IncludeModule('highloadblock')) {
    ShowError('HLBLOCK_MODULE_NOT_INSTALLED');
    return;
}

/*
 * ?????????.
 */



// ???????.
$arParams['CATALOG'] = trim($arParams['CATALOG']);

if (!empty($arParams['CATALOG'])) {
    $arResult['CATALOG_MANAGER'] = new Linemedia\Catalogs\CatalogManager($arParams['CATALOG'], $arParams['CATALOG']);
} else {
    ShowError('LM_CATALOGS_CATALOG_NOT_FOUND');
    return;
}

// ??????.
$arParams['SECTION_ID'] = intval($arParams['SECTION_ID']);

// ??????.
$arParams['FILTER'] = trim($arParams['FILTER']);

if (empty($arParams['FILTER']) || !preg_match("/^[A-Za-z_][A-Za-z01-9_]*$/", $arParams['FILTER'])) {
    $arrFilter = array();
} else {
    $arrFilter = $GLOBALS[$arParams['FILTER']];
    if (!is_array($arrFilter)) {
        $arrFilter = array();
    }
}


// ???????????.
$arImageProps = array();
if (!is_null($catalogman)) {
    $arImageProps = $catalogman->GetSpecificFields('image');
    foreach ($arImageProps as &$arImageProp) {
        $arImageProp = $arImageProp['title'];
    }
}

// ????.
$arPriceProps = array();
if (!is_null($catalogman)) {
    $arPriceProps = $catalogman->GetSpecificFields('price');
    foreach ($arPriceProps as &$arPriceProp) {
        $arPriceProp = $arPriceProp['title'];
    }
}

// ?????? ??? URL.
$arParams['URL'] = trim($arParams['URL']);
if (empty($arParams['URL'])) {
    $arParams['URL'] = '/'.$arParams['CATALOG'].'/detail.php?ELEMENT_ID=#ELEMENT_ID#';
}

// ????????.
$arProps = array();
if (!is_null($catalogman)) {
    $arProps = $catalogman->GetSpecificFields();
    foreach ($arProps as &$arProp) {
        $arProp = $arProp['title'];
    }
}

// ??????????? ??? ??????.
$arParams['IMAGE'] = trim($arParams['IMAGE']);
if (empty($arParams['IMAGE'])) {
    $arParams['IMAGE'] = reset($arImageProps);
}

// ???? ? ??????.
$arParams['PRICE'] = trim($arParams['PRICE']);
if (empty($arParams['PRICE'])) {
    $arParams['PRICE'] = reset($arPriceProps);
}

// ????????.
$arParams['PROPS'] = (array) $arParams['PROPS'];

// ??????????? ?? ???????????? ? ????.
$arParams['USE_APPLIANCE'] = ($arParams['USE_APPLIANCE'] != 'N') ? ('Y') : ('N');
if (empty($arParams['USE_APPLIANCE'])) {
    $arParams['USE_APPLIANCE'] = 'Y';
}

// ???? ??? ???????????? ? ????.
$arParams['CODE_APPLIANCE'] = trim($arParams['CODE_APPLIANCE']);

// ???? ??? ???????????? ? ????.
$arParams['FIELD_APPLIANCE'] = trim($arParams['FIELD_APPLIANCE']);

// ??????? ??? ???????????? ? ????.
if (!empty($arParams['FIELD_APPLIANCE'])) {
    $arResult['CATALOG_APPLIANCE'] = new Linemedia\Catalogs\CatalogManager($arParams['CATALOG'], $arParams['FIELD_APPLIANCE']);
}


// ??????????.
$arParams['SORT'] = trim($arParams['SORT']);
if (empty($arParams['SORT'])) {
    $arParams['SORT'] = 'ID';
}

// ?????????? ????????? ?? ????????.
$arParams['ELEMENTS_COUNT'] = (int) $arParams['ELEMENTS_COUNT'];

// ??????????.
$arParams['SORT'] = trim($arParams['SORT']);
if (empty($arParams['SORT'])) {
    $arParams['SORT'] = 'ID';
}

// ??????? ??????????.
$arParams['ORDER'] = trim($arParams['ORDER']);
if (empty($arParams['ORDER'])) {
    $arParams['ORDER'] = 'DESC';
}



// ??????????.
$arFilter = array();

// ????????????? ???????????? ? ????.
if ($arParams['USE_APPLIANCE'] == 'Y') {
    if (!empty($arParams['CODE_APPLIANCE']) && !empty($arParams['FIELD_APPLIANCE'])) {
        $appliance = json_decode($_COOKIE['LM_CATALOGS_'.$arParams['CODE_APPLIANCE']], true);
        if (!empty($appliance)) {
            if (!empty($arParams['FIELD_APPLIANCE'])) {
                $parentapp  = $arParams['FIELD_APPLIANCE'].'.';
            }
            
            if (!empty($appliance['brand']) && !empty($arParams['BRAND_APPLIANCE'])) {
                $arFilter[$parentapp . $arParams['BRAND_APPLIANCE']] = $appliance['brand'];
            }
            if (!empty($appliance['model']) && !empty($arParams['MODEL_APPLIANCE'])) {
                $arFilter[$parentapp . $arParams['MODEL_APPLIANCE']] = $appliance['model'];
            }
            if (!empty($appliance['modif']) && !empty($arParams['MODIF_APPLIANCE'])) {
                $arFilter[$parentapp . $arParams['MODIF_APPLIANCE']] = $appliance['modif'];
            }
        }
    }
}

/*
 * ?????? ?? ????????.
 */
$filter = new Linemedia\Catalogs\Filter($arParams['CATALOG'], $arParams['CATALOG']); 

/*
 * ???????.
 */
$catalog = $filter->GetCatalog();

/*
 * ?????????????? ?????? ??? ??????.
 */
$arrFilter = $filter->ProcessData($arrFilter);



// ??????????? ????????.
$arFilter = array_merge($arFilter, $arrFilter);


// ??????????.
$arOrder = array($arParams['SORT'] => $arParams['ORDER']);

$arResult['CATALOG'] = $catalog;
$arResult['FILTER']  = $filter;
$arResult['FIELDS']  = $catalog->GetFields('userfield');

/*
 * ?????? ????????????.
 */
$subcatalogs = $catalog->GetManager()->GetRelatedCatalogs();

$arParams['SUBPROPS'] = array();
foreach ($subcatalogs as $subcode) {
    $arSubParams = $arParams['PROPS_'.mb_strtoupper($subcode)];
    if (!empty($arSubParams)) {
        $arParams['SUBPROPS'][$subcode] = $arSubParams;
    }
}

/*
 * ?????? ?????????.
 */
$result = $catalog->GetList(array(
    // 'select'    => array_reduce($subcatalogs, function($r, $x) {$r []= $x.'.*'; return $r;}, array('*')),
    'filter'    => $arFilter,
    'order'     => $arOrder,
));

$arResult['NAV'] = new CDBResult($result);
// $arResult['NAV']->InitFromArray($result);
$arResult['NAV']->NavStart($arParams['ELEMENTS_COUNT']);

$arResult['ITEMS'] = array();
while ($item = $arResult['NAV']->Fetch()) {
	if (!empty($arParams['SUBPROPS'])) {
		//$item['PROPS'] = $catalog->GetElementProperties($item['ID'], array_reduce($subcatalogs, function($r, $x) {$r []= $x.'.*'; return $r;}, array('*')));
	}
	$item['DETAIL_URL'] = str_replace(array('#ELEMENT_ID#', '#ELEMENT_CODE#'), array($item['ID'], $item['UF_CODE']), $arParams['URL']);
	
    $arResult['ITEMS'][$item['ID']] = $item;
}

// ?????????? ??????? ??????????.
$this->IncludeComponentTemplate();

