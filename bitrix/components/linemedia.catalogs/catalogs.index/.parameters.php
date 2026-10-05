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


/*
 * ????????? ??????????.
 */
$arComponentParameters = array('PARAMETERS' => array());

// ???????.
$arComponentParameters['PARAMETERS']['URL'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_URL_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').'#CODE#/',
);


// ?????? ????????.
$arComponentParameters['PARAMETERS']['HIDE'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_HIDE_TITLE'),
	'TYPE'      => 'LIST',
	'VALUES'	=> $arCatalogs,
	'MULTIPLE'	=> 'Y',
);

// ?????????? ?????????? ?????????.
$arComponentParameters['PARAMETERS']['SHOW_ELEMENTS_QUANTITY'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_SHOW_ELEMENTS_QUANTITY_TITLE'),
	'TYPE'      => 'CHECKBOX',
	'DEFAULT'	=> 'N',
	'REFRESH'	=> 'Y',
);

if ($arCurrentValues['SHOW_ELEMENTS_QUANTITY'] == 'Y') {
	// ???????? ???????.
	$arComponentParameters['PARAMETERS']['FILTER_NAME'] = array(
		'PARENT'    => 'BASE',
		'NAME'      => GetMessage('LM_CATALOGS_PARAM_FILTER_NAME_TITLE'),
		'TYPE'      => 'STRING',
		'DEFAULT'	=> 'arElementsFilter',
	);
	
	// ?????? ???????? ??? ?????????.
	$arComponentParameters['PARAMETERS']['HIDE_EMPTY_CATALOGS'] = array(
		'PARENT'    => 'BASE',
		'NAME'      => GetMessage('LM_CATALOGS_PARAM_HIDE_EMPTY_CATALOGS_TITLE'),
		'TYPE'      => 'CHECKBOX',
		'DEFAULT'	=> 'N',
		'REFRESH'	=> 'Y',
	);
	
	if ($arCurrentValues['HIDE_EMPTY_CATALOGS'] == 'Y') {
		// ????? ??? ?????????? ?????????.
		$arComponentParameters['PARAMETERS']['EMPTY_TEXT'] = array(
			'PARENT'    => 'BASE',
			'NAME'      => GetMessage('LM_CATALOGS_PARAM_EMPTY_TEXT_TITLE'),
			'TYPE'      => 'STRING',
			'DEFAULT'	=> GetMessage('LM_CATALOGS_PARAM_EMPTY_TEXT_DEFAULT'),
		);
	}
}

