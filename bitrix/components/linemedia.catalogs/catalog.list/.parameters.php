<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError(GetMessage('LM_CATALOGS_MODULE_NOT_INSTALLED'));
    return;
}

// ????????.
$manager = new Linemedia\Catalogs\Manager();

// ????????.
$catalogs = $manager->getList(array('filter' => array('PARENT' => null)));

$arCatalogs = array();
foreach ($catalogs as $catalog) {
    $arCatalogs[$catalog['code']] = $catalog['title'];
}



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
$arComponentParameters['PARAMETERS']['SECTION_ID'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_SECTION_TITLE'),
	'TYPE'              => 'STRING',
	'DEFAULT'           => '={$_REQUEST["SECTION_ID"]}',
	'REFRESH'           => 'N',
);


// URL ???????.
$arComponentParameters['PARAMETERS']['SECTION_URL'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_SECTION_URL_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').'#CODE#/section/#ELEMENT_ID#/',
);


// ??????.
$arComponentParameters['PARAMETERS']['FILTER'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_FILTER_TITLE'),
    'TYPE'              => 'STRING',
    'DEFAULT'           => 'F',
);

// ?????????? ?????????.
$arComponentParameters['PARAMETERS']['COUNT'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_COUNT_TITLE'),
	'TYPE'              => 'STRING',
	'DEFAULT'           => '0',
);


if (IsModuleInstalled('linemedia.auto')) {
	// ????????????? ???????? ?? ?????? linemedia.auto.
	$arComponentParameters['PARAMETERS']['USE_AUTO_PRICE'] = array(
		'PARENT'        => 'BASE',
		'NAME'          => GetMessage('LM_CATALOGS_PARAM_USE_AUTO_PRICE_TITLE'),
		'TYPE'          => 'CHECKBOX',
		'DEFAULT'       => 'N',
		'REFRESH'       => 'Y',
	);
}

$arComponentParameters['PARAMETERS']['CACHE_TIME'] = array('DEFAULT' => 3600);

