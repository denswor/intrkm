<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError(GetMessage('LM_CATALOGS_MODULE_NOT_INSTALLED'));
    return;
}


$arTemplateParameters['PARAMETERS'] = array();


// ????? ? ?????????? ??????.
$arTemplateParameters['PARAMETERS']['SEARCH_URL'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_SEARCH_URL_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> '/auto/search/',
);


// ?????????? ?? ??? ??????.
$arTemplateParameters['PARAMETERS']['TO_COUNT'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_TO_COUNT_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> '15',
);


// ???????? ?????????? ??? ??????????? ????????.
$arTemplateParameters['PARAMETERS']['ACTION_VAR'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_ACTION_VAR_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> 'act',
);