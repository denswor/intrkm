<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

try {
	$manager = new Linemedia\Catalogs\Manager();
} catch (Exception $e) {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
	return;
}

$catalogs = $manager->GetList(array('filter' => array('PARENT' => null)));

/*
 * ?????? ?????????.
 */
$arCatalogs = array();
foreach ($catalogs as $catalog) {
	$arCatalogs[$catalog['CODE']] = $catalog['settings']['TITLE'];
}


$catalogman = null;

if (!empty($arCurrentValues['CATALOG'])) {
	try {
		$catalogman = new Linemedia\Catalogs\CatalogManager($arCurrentValues['CATALOG'], $arCurrentValues['CATALOG']);
	} catch (Exception $e) {
		ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
		return;
	}
}


/*
 * ???? ??? ?????, ??????? ? ???????????.
 */
$arAutoProps = array();
if (!is_null($catalogman)) {
	$arAutoProps = $catalogman->GetSpecificFields(array('string', 'integer', 'article', 'brand'));
	foreach ($arAutoProps as &$arAutoProp) {
		$arAutoProp = $arAutoProp['title'];
	}
}


/*
 * ????????? ??????????.
 */
$arComponentParameters = array('PARAMETERS' => array());

// ??? ??? ????????????.
$arComponentParameters['PARAMETERS']['CODE'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_CODE_TITLE'),
    'TYPE'              => 'STRING',
    'DEFAULT'           => 'APPLIANCE',
);

// ?????????.
$arComponentParameters['PARAMETERS']['HEADER'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_HEADER_TITLE'),
    'TYPE'              => 'STRING',
    'DEFAULT'           => GetMessage('LM_CATALOGS_APPLIANCE_HEADER'),
);

// ????????????.
$arComponentParameters['PARAMETERS']['SUBHEADER'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_SUBHEADER_TITLE'),
    'TYPE'              => 'STRING',
    'DEFAULT'           => GetMessage('LM_CATALOGS_APPLIANCE_SUBHEADER'),
);

// ???????.
$arComponentParameters['PARAMETERS']['CATALOG'] = array(
		'PARENT'            => 'BASE',
		'NAME'              => GetMessage('LM_CATALOGS_PARAM_CATALOG_TITLE'),
		'TYPE'              => 'LIST',
		'VALUES'            => $arCatalogs,
		'DEFAULT'           => '={$_REQUEST["CATALOG"]}',
		'ADDITIONAL_VALUES' => 'N',
		'REFRESH'           => 'Y',
);

if (!empty($catalogman)) {

	// ?????.
	$arComponentParameters['PARAMETERS']['BRAND'] = array(
			'PARENT'            => 'BASE',
			'NAME'              => GetMessage('LM_CATALOGS_PARAM_BRAND_TITLE'),
			'TYPE'              => 'LIST',
			'VALUES'            => $arAutoProps,
			'MULTIPLE'          => 'N',
			'DEFAULT'           => '',
			'ADDITIONAL_VALUES' => 'N',
			'REFRESH'           => 'N',
	);
	
	// ??????.
	$arComponentParameters['PARAMETERS']['MODEL'] = array(
			'PARENT'            => 'BASE',
			'NAME'              => GetMessage('LM_CATALOGS_PARAM_MODEL_TITLE'),
			'TYPE'              => 'LIST',
			'VALUES'            => $arAutoProps,
			'MULTIPLE'          => 'N',
			'DEFAULT'           => '',
			'ADDITIONAL_VALUES' => 'N',
			'REFRESH'           => 'N',
	);
	
	// ???????????.
	$arComponentParameters['PARAMETERS']['MODIF'] = array(
			'PARENT'            => 'BASE',
			'NAME'              => GetMessage('LM_CATALOGS_PARAM_MODIF_TITLE'),
			'TYPE'              => 'LIST',
			'VALUES'            => $arAutoProps,
			'MULTIPLE'          => 'N',
			'DEFAULT'           => '',
			'ADDITIONAL_VALUES' => 'N',
			'REFRESH'           => 'N',
	);
}

// ?????????? ?????????????.
$arComponentParameters['PARAMETERS']['UNIQID'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_UNIQID_TITLE'),
    'TYPE'              => 'STRING',
);

/*
$arComponentParameters['PARAMETERS']['AJAX'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_AJAX_TITLE'),
    'TYPE'              => 'CHECKBOX',
    'DEFAULT'           => 'N'
);
*/
