<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

$manager  = new Linemedia\Catalogs\Manager();
$catalogs = $manager->getList();

$arCatalogs = array();
foreach ($catalogs as $catalog) {
	$arCatalogs[$catalog['code']] = $catalog['title'];
}
unset($manager, $catalogs, $catalog);


// TODO: ??????? ??????????? ?????????? ???????????.
$arFilterTypes = array(
	'none' 		=> GetMessage('LM_CATALOGS_FILTER_TYPE_NONE'),
	'text' 		=> GetMessage('LM_CATALOGS_FILTER_TYPE_TEXT'),
	'checkbox' 	=> GetMessage('LM_CATALOGS_FILTER_TYPE_CHECKBOX'),
	'select' 	=> GetMessage('LM_CATALOGS_FILTER_TYPE_SELECT'),
	'multiple' 	=> GetMessage('LM_CATALOGS_FILTER_TYPE_MULTIPLE'),
	'slider' 	=> GetMessage('LM_CATALOGS_FILTER_TYPE_SLIDER'),
); 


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
    'DEFAULT'           => '={$_REQUEST["CATALOG"]}',
    'ADDITIONAL_VALUES' => 'N',
    'REFRESH'           => 'Y',
);


// ??????.
$arComponentParameters['PARAMETERS']['FILTER'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_FILTER_TITLE'),
    'TYPE'              => 'STRING',
    'DEFAULT'           => 'F',
);


// ??????.
$arComponentParameters['PARAMETERS']['SECTION_ID'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_SECTION_TITLE'),
    'TYPE'              => 'STRING',
    'DEFAULT'           => '={$_REQUEST["SECTION_ID"]}',
    'REFRESH'           => 'N',
);

// ????????? ?????????? ??????.
$arComponentParameters['PARAMETERS']['GLOBAL_FILTER'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_GLOBAL_FILTER_TITLE'),
	'TYPE'              => 'CHECKBOX',
	'DEFAULT'           => 'Y',
);


