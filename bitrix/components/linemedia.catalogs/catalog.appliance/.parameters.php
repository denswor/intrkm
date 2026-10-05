<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError(GetMessage('LM_CATALOGS_MODULE_NOT_INSTALLED'));
    return;
}

// ????????.
$manager = new Linemedia\Catalogs\Manager();

// ????????.
$catalogs = $manager->getList(array('filter' => array('PARENT' => null)));

$arCatalogs = array("" => GetMessage('LM_CATALOGS_PARAM_ANY_CATALOG'));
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

// ???????? ???????.
$arComponentParameters['PARAMETERS']['FILTER_NAME'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_FILTER_NAME_TITLE'),
	'TYPE'              => 'STRING',
	'DEFAULT'           => 'F',
);
