<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

/*
 * Параметры компонента.
 */
$arComponentParameters = array('PARAMETERS' => array());


// Шаблон URL к каталогу.
$arComponentParameters['PARAMETERS']['URL'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_URL_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').'#CODE#/',
);


// Выбор конфигуратора поиска.
if (CModule::IncludeModule('linemedia.auto') && CModule::IncludeModule('iblock')) {
	
	$configurators_iblock_id = COption::GetOptionInt('linemedia.auto', 'LM_AUTO_IBLOCK_CONFIGURATOR');
	
	$configurators = array('empty' => '');
	$sections = CIBlockSection::GetList(
		array(),
		array('IBLOCK_ID' => $configurators_iblock_id, 'ACTIVE' => 'Y'),
		false,
		false,
		array('CODE', 'NAME')
	);
	while ($configurator = $sections->Fetch()) {
		if ($configurator['CODE'] == 'admin') {
			continue;
		}
		$configurators[$configurator['CODE']] = $configurator['NAME'];
	}
	
	$arComponentParameters['PARAMETERS']['SEARCH_CONFIGURATOR_SET'] = array(
		'TYPE'      => 'LIST',
		'PARENT'    => 'BASE',
		'VALUES'    => $configurators,
		'NAME'      => GetMessage('LM_CATALOGS_AUTO_SEARCH_CONFIGURATOR'),
		'REFRESH'   => 'Y',
	);
	
	$arComponentParameters['PARAMETERS']['IGNORE_REMOTE_SUPPLIERS'] = array(
			'TYPE'      => 'CHECKBOX',
			'PARENT'    => 'BASE',
			'NAME'      => GetMessage('LM_CATALOGS_IGNORE_REMOTE_SUPPLIERS'),
			'DEFAULT'   => 'Y',
	);
}


// SEF MODE.
$arComponentParameters['PARAMETERS']['SEF_MODE'] = array();

// Текущая папка.
$arComponentParameters['PARAMETERS']['SEF_FOLDER'] = array(
	'PARENT'	=> 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_SEF_FOLDER_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'   => '/catalogs/',
);