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


// URL ????????.
$arComponentParameters['PARAMETERS']['ELEMENT_URL'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_ELEMENT_URL_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').'#CODE#/view/#ELEMENT_ID#/',
);


// URL ???????.
$arComponentParameters['PARAMETERS']['SECTION_URL'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_SECTION_URL_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').'#CODE#/section/#ELEMENT_ID#/',
);


// ??????? ??????.
$arComponentParameters['PARAMETERS']['DEPTH'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_DEPTH_TITLE'),
	'TYPE'              => 'STRING',
	'DEFAULT'           => '0',
	'REFRESH'           => 'N',
);


// ??????.
$arComponentParameters['PARAMETERS']['FILTER_ELEMENTS'] = array(
	'PARENT'	=> 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_FILTER_ELEMENTS_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'   => 'F',
);

// ??????.
$arComponentParameters['PARAMETERS']['FILTER_SECTIONS'] = array(
	'PARENT'	=> 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_FILTER_SECTIONS_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'   => 'F',
);


// ?????? ?? ???????? ???????.
$arComponentParameters['PARAMETERS']['START_CURRENT'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_START_CURRENT_TITLE'),
	'TYPE'              => 'CHECKBOX',
	'DEFAULT'           => 'N',
	'REFRESH'           => 'N',
);


// ???????? 1-? ??????? ? ?????????.
$arComponentParameters['PARAMETERS']['INCLUDE_ELEMENT'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_INCLUDE_ELEMENT_TITLE'),
	'TYPE'              => 'CHECKBOX',
	'DEFAULT'           => 'N',
	'REFRESH'           => 'N',
);


// ?????????? ?????? ?? ?????? ???????.
$nonEmptyVarsList = array(
	'N' => GetMessage('LM_CATALOG_SHOW_NON_EMPTY_N'),
	'A' => GetMessage('LM_CATALOG_SHOW_NON_EMPTY_A'),
	'Y' => GetMessage('LM_CATALOG_SHOW_NON_EMPTY_Y'),
);

$arComponentParameters['PARAMETERS']['SHOW_NON_EMPTY'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_SHOW_NON_EMPTY_TITLE'),
	'TYPE'              => 'LIST',
	'VALUES'			=> $nonEmptyVarsList,
	'DEFAULT'           => 'N',
	'REFRESH'           => 'N',
);


// ????????? ? ??????? ?????????.
$arComponentParameters['PARAMETERS']['ADD_NAV_CHAIN'] = array(
    'PARENT'            => 'ADDITIONAL_SETTINGS',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_ADD_NAV_CHAIN_TITLE'),
    'TYPE'              => 'CHECKBOX',
    'DEFAULT'           => 'Y',
);


$arComponentParameters['PARAMETERS']['CACHE_TIME'] = array('DEFAULT' => 3600);

