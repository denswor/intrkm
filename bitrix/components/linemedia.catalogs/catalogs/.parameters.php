<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}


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
/*
$arComponentParameters['PARAMETERS']['HIDE'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_HIDE_TITLE'),
	'TYPE'      => 'LIST',
	'VALUES'	=> $arCatalogs,
);
*/