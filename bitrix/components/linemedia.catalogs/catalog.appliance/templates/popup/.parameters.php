<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();$arTemplateParameters = array(	'SELECTOR' => array(		'NAME'		=> GetMessage('LM_CATALOGS_APPLIANCE_SELECTOR'),		'TYPE'		=> 'STRING',		'DEFAULT'	=> '.lm-catalogs-appliance',	),	'ATTRIBUTE' => array(
		'NAME'		=> GetMessage('LM_CATALOGS_APPLIANCE_ATTRIBUTE'),
		'TYPE'		=> 'STRING',
		'DEFAULT'	=> 'href',
	),	'REDIRECT' => array(
		'NAME'		=> GetMessage('LM_CATALOGS_APPLIANCE_REDIRECT'),
		'TYPE'		=> 'CHECKBOX',
		'DEFAULT'	=> 'N',
	),);