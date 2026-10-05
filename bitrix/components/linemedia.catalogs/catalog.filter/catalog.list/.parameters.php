<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

$manager = new Linemedia\Catalogs\Manager();

$catalogs = $manager->GetList(array('filter' => array('PARENT' => null, 'SECTION' => false)));

$sections = $manager->GetList(array('filter' => array('PARENT' => null, 'SECTION' => true)));

/*
 * ?????? ?????????.
 */
$arCatalogs = array();
foreach ($catalogs as $catalog) {
    $arCatalogs[$catalog['CODE']] = $catalog['settings']['TITLE'];
}


/*
 * ?????? ????????.
 */
$arSections = array();
foreach ($sections as $section) {
	$arSections[$section['ID']] = $section['settings']['TITLE'];
}


$catalogman = null;

if (!empty($arCurrentValues['CATALOG'])) {
    $catalogman = new Linemedia\Catalogs\CatalogManager($arCurrentValues['CATALOG'], $arCurrentValues['CATALOG']);
}


/*
 * ?????? ????????????.
 */
$subcatalogs = array();
$arSubCatalogs = array();
if (!is_null($catalogman)) {
    $subcodes = $catalogman->GetRelatedCatalogs();
    foreach ($subcodes as $subcode) {
        $subcatalogs[$subcode] = new Linemedia\Catalogs\CatalogManager($arCurrentValues['CATALOG'], $subcode);
        $arSubCatalogs[$subcode] = $subcatalogs[$subcode]->GetTitle();
    }
}


/*
 * ???????????.
 */
$arImageProps = array();
if (!is_null($catalogman)) {
    $arImageProps = $catalogman->GetSpecificFields('image');
    foreach ($arImageProps as &$arImageProp) {
        $arImageProp = $arImageProp['title'];
    }
}

/*
 * ????.
 */
$arPriceProps = array();
if (!is_null($catalogman)) {
    $arPriceProps = $catalogman->GetSpecificFields('price');
    foreach ($arPriceProps as &$arPriceProp) {
        $arPriceProp = $arPriceProp['title'];
    }
}

/*
 * ???????????? ????????.
 */
$arShowProps = array();
if (!is_null($catalogman)) {
    $arShowProps = $catalogman->GetSpecificShowFields();
}

/*
 * ????????.
 */
$arProps = array();
if (!is_null($catalogman)) {
    $arProps = $catalogman->GetSpecificFields();
    foreach ($arProps as &$arProp) {
        $arProp = $arProp['title'];
    }
}



/*
 * ??????????? ??????????.
 */
$arSortOrder = array('ASC' => GetMessage('LM_CATALOGS_SORT_ASC'), 'DESC' => GetMessage('LM_CATALOGS_SORT_DESC'));

/*
 * ?????? ???????.
 */
$arComponentParameters = array('PARAMETERS' => array());

// ???????.
$arComponentParameters['PARAMETERS']['CATALOG'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_CATALOG_TITLE'),
    'TYPE'              => 'LIST',
    'VALUES'            => $arCatalogs,
    //'DEFAULT'           => '={$_REQUEST["CATALOG"]}',
    'ADDITIONAL_VALUES' => 'N',
    'REFRESH'           => 'Y',
);


// ??????.
$arComponentParameters['PARAMETERS']['SECTION_ID'] = array(
		'PARENT'            => 'BASE',
		'NAME'              => GetMessage('LM_CATALOGS_PARAM_SECTION_ID_TITLE'),
		'TYPE'              => 'LIST',
		'VALUES'            => $arSections,
		'DEFAULT'           => '={$_REQUEST["SECTION_ID"]}',
		'ADDITIONAL_VALUES' => 'Y',
		'REFRESH'           => 'Y',
);


// ??????.
$arComponentParameters['PARAMETERS']['FILTER'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_FILTER_TITLE'),
    'TYPE'              => 'STRING',
    'DEFAULT'           => 'arrFilter',
);

// ??????????? ??? ??????.
$arComponentParameters['PARAMETERS']['IMAGE'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_IMAGE_TITLE'),
    'TYPE'              => 'LIST',
    'VALUES'            => $arImageProps,
    'DEFAULT'           => '',
    'ADDITIONAL_VALUES' => 'N',
    'REFRESH'           => 'N',
);

// ????????? ????.
$arComponentParameters['PARAMETERS']['PRICE'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_PRICE_TITLE'),
    'TYPE'              => 'LIST',
    'VALUES'            => $arPriceProps,
    'DEFAULT'           => '',
    'ADDITIONAL_VALUES' => 'N',
    'REFRESH'           => 'N',
);

// ???????? ??? ??????????? ? ??????.
$arComponentParameters['PARAMETERS']['PROPS'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_PROPS_TITLE'),
    'TYPE'              => 'LIST',
    'VALUES'            => $arShowProps,
    'MULTIPLE'          => 'Y',
    'DEFAULT'           => '',
    'ADDITIONAL_VALUES' => 'N',
    'REFRESH'           => 'N',
);

// ??????????? ?? ???????????? ? ????.
$arComponentParameters['PARAMETERS']['USE_APPLIANCE'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_USE_APPLIANCE_TITLE'),
    'TYPE'              => 'CHECKBOX',
    'DEFAULT'           => 'Y',
    'REFRESH'           => 'Y',
);

/*
 * ???????? ???????????? ? ????.
 */
if ($arCurrentValues['USE_APPLIANCE'] != 'N') {
    
    // ??? ??? ???????????? ? ???? (?????).
    $arComponentParameters['PARAMETERS']['CODE_APPLIANCE'] = array(
        'PARENT'            => 'BASE',
        'NAME'              => GetMessage('LM_CATALOGS_PARAM_CODE_APPLIANCE_TITLE'),
        'TYPE'              => 'STRING',
        'DEFAULT'           => 'APPLIANCE',
    );
    
    // ??? ??? ???????????? ? ???? (?????).
    $arComponentParameters['PARAMETERS']['FIELD_APPLIANCE'] = array(
        'PARENT'            => 'BASE',
        'NAME'              => GetMessage('LM_CATALOGS_PARAM_FIELD_APPLIANCE_TITLE'),
        'TYPE'              => 'LIST',
        'VALUES'            => $arSubCatalogs,
        'MULTIPLE'          => 'N',
        'DEFAULT'           => '',
        'ADDITIONAL_VALUES' => 'N',
        'REFRESH'           => 'Y',
    );
    
    /*
     * TecDoc.
     */
    $arTecDocBrandProps = array();
    $arTecDocModelProps = array();
    $arTecDocModifProps = array();
    if (!empty($arCurrentValues['FIELD_APPLIANCE'])) {
        $catman = new Linemedia\Catalogs\CatalogManager($arCurrentValues['CATALOG'], $arCurrentValues['FIELD_APPLIANCE']);
        $arTecDocBrandProps = $catman->GetSpecificFields(array('t_b_id'));
        foreach ($arTecDocBrandProps as &$arTecDocProp) {
            $arTecDocProp = $arTecDocProp['title'];
        }
        $arTecDocModelProps = $catman->GetSpecificFields(array('t_mod_id'));
        foreach ($arTecDocModelProps as &$arTecDocProp) {
            $arTecDocProp = $arTecDocProp['title'];
        }
        $arTecDocModifProps = $catman->GetSpecificFields(array('t_mdf_id'));
        foreach ($arTecDocModifProps as &$arTecDocProp) {
            $arTecDocProp = $arTecDocProp['title'];
        }
    }
    
    // ??? ??? ???????????? ? ???? (?????).
    $arComponentParameters['PARAMETERS']['BRAND_APPLIANCE'] = array(
        'PARENT'            => 'BASE',
        'NAME'              => GetMessage('LM_CATALOGS_PARAM_APPLIANCE_BRAND_TITLE'),
        'TYPE'              => 'LIST',
        'VALUES'            => $arTecDocBrandProps,
    );
    
    // ??? ??? ???????????? ? ???? (??????).
    $arComponentParameters['PARAMETERS']['MODEL_APPLIANCE'] = array(
        'PARENT'            => 'BASE',
        'NAME'              => GetMessage('LM_CATALOGS_PARAM_APPLIANCE_BRAND_TITLE'),
        'TYPE'              => 'LIST',
        'VALUES'            => $arTecDocModelProps,
    );
    
    // ??? ??? ???????????? ? ???? (???????????).
    $arComponentParameters['PARAMETERS']['MODIF_APPLIANCE'] = array(
        'PARENT'            => 'BASE',
        'NAME'              => GetMessage('LM_CATALOGS_PARAM_APPLIANCE_BRAND_TITLE'),
        'TYPE'              => 'LIST',
        'VALUES'            => $arTecDocModifProps,
    );
    
    /*
    // ???? ??? ???????????? ? ????.
    $arComponentParameters['PARAMETERS']['FIELD_APPLIANCE'] = array(
        'PARENT'            => 'BASE',
        'NAME'              => GetMessage('LM_CATALOGS_PARAM_FIELD_APPLIANCE_TITLE'),
        'TYPE'              => 'LIST',
        'VALUES'            => $arTecDocProps,
        'MULTIPLE'          => 'N',
    );
    */
}

// ?????? URL ??? ????????.
$arComponentParameters['PARAMETERS']['URL'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_URL_TITLE'),
    'TYPE'              => 'STRING',
	'DEFAULT'           => '/'.$catalogman->GetCode().'/detail.php?ELEMENT_ID=#ELEMENT_ID#',
);


// ???????? ??? ??????????? ? ?? ????????????.
foreach ($subcatalogs as $subcode => $subcatalog) {
    $settings = $subcatalog->GetSettings();
    $arComponentParameters['PARAMETERS']['PROPS_'.mb_strtoupper($subcode)] = array(
        'PARENT'            => 'BASE_PROPS',
        'NAME'              => GetMessage('LM_CATALOGS_PARAM_PROPS_TITLE').': "'.$settings['settings']['TITLE'].'"',
        'TYPE'              => 'LIST',
        'VALUES'            => $subcatalog->GetSpecificShowFields(),
        'MULTIPLE'          => 'Y',
        'DEFAULT'           => '',
        'ADDITIONAL_VALUES' => 'N',
        'REFRESH'           => 'N',
    );
}


// ??????????.
$arComponentParameters['PARAMETERS']['SORT'] = array(
    'PARENT'            => 'ADDITIONAL_SETTINGS',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_SORT_TITLE'),
    'TYPE'              => 'LIST',
    'VALUES'            => array_merge(array('ID' => 'ID'), $arShowProps),
);

// ??????? ??????????.
$arComponentParameters['PARAMETERS']['ORDER'] = array(
    'PARENT'            => 'ADDITIONAL_SETTINGS',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_ORDER_TITLE'),
    'TYPE'              => 'LIST',
    'VALUES'            => $arSortOrder,
);

// ?????????? ????????? ?? ????????.
$arComponentParameters['PARAMETERS']['ELEMENTS_COUNT'] = array(
    'PARENT'            => 'ADDITIONAL_SETTINGS',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_ELEMENTS_COUNT_TITLE'),
    'TYPE'              => 'STRING',
    'DEFAULT'           => '30',
);
