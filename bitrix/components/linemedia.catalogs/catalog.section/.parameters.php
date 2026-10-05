<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError(GetMessage('LM_CATALOGS_MODULE_NOT_INSTALLED'));
    return;
}

try {
	$manager = new Linemedia\Catalogs\Manager();
} catch (Exception $e) {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
	return;
}

try {
	$catalogs = $manager->GetList(array('filter' => array('PARENT' => null))); // , 'SECTION' => true)));
} catch (Exception $e) {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
	return;
}

/*
 * ????????.
 */
$arCatalogs = array();
foreach ($catalogs as $catalog) {
    $arCatalogs[$catalog['CODE']] = $catalog['settings']['TITLE'];
}

$catalogman = null;

if (!empty($arCurrentValues['CATALOG'])) {
	try {
		$catalogman = new Linemedia\Catalogs\CatalogManager($arCurrentValues['CATALOG'], 'sections');
	} catch (Exception $e) {
		ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
		return;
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
 * ????????? ????????.
 */
$arShowProps = array();
if (!is_null($catalogman)) {
    $arShowProps = $catalogman->GetSpecificShowFields();
}

/*
 * ??????? ??????????.
 */
$arSortOrder = array('ASC' => GetMessage('LM_CATALOGS_SORT_ASC'), 'DESC' => GetMessage('LM_CATALOGS_SORT_DESC'));



/*
 * ????????? ??????????.
 */
$arComponentParameters = array('PARAMETERS' => array());

// ???????.
$arComponentParameters['PARAMETERS']['CATALOG'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_CATALOG_TITLE'),
    'TYPE'              => 'LIST',
    'VALUES'            => $arCatalogs,
    'REFRESH'           => 'Y',
);

// ??????.
$arComponentParameters['PARAMETERS']['SECTION'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_SECTION_TITLE'),
    'TYPE'              => 'STRING',
    'DEFAULT'           => '={$_REQUEST["SECTION"]}',
    'REFRESH'           => 'N',
);

if (!empty($catalogman)) {
	
    // ???????????.
    $arComponentParameters['PARAMETERS']['IMAGE'] = array(
        'PARENT'            => 'BASE',
        'NAME'              => GetMessage('LM_CATALOGS_PARAM_IMAGE_TITLE'),
        'TYPE'              => 'LIST',
        'VALUES'            => $arImageProps,
        'DEFAULT'           => '',
        'ADDITIONAL_VALUES' => 'N',
        'REFRESH'           => 'N',
    );
	
    // ???? ???????.
    $arComponentParameters['PARAMETERS']['SECTION_FIELD'] = array(
    	'PARENT'            => 'BASE',
    	'NAME'              => GetMessage('LM_CATALOGS_PARAM_SECTION_FIELD_TITLE'),
    	'TYPE'              => 'LIST',
    	'VALUES'			=> array_merge(array('ID' => 'ID'), $arShowProps),
    	'DEFAULT'			=> 'ID'
    );
    
    // ?????? URL ??? ???????.
    $demofolder = COption::getOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/');
    
    $arComponentParameters['PARAMETERS']['URL'] = array(
        'PARENT'            => 'BASE',
        'NAME'              => GetMessage('LM_CATALOGS_PARAM_URL_TITLE'),
        'TYPE'              => 'STRING',
        'DEFAULT'           => $demofolder.$catalogman->GetCode().'/?SECTION=#SECTION#',
    );
}


// ????????? ? ??????? ?????????.
$arComponentParameters['PARAMETERS']['ADD_NAV_CHAIN'] = array(
    'PARENT'            => 'ADDITIONAL_SETTINGS',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_ADD_NAV_CHAIN_TITLE'),
    'TYPE'              => 'CHECKBOX',
    'DEFAULT'           => 'Y',
);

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

$arComponentParameters['PARAMETERS']['CACHE_TIME'] = array('DEFAULT' => 3600);

