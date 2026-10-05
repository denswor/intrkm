<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError(GetMessage('LM_CATALOGS_MODULE_NOT_INSTALLED'));
    return;
}

// Менеджер каталогов.
$manager = new Linemedia\Catalogs\Manager();

// Доступыне каталоги.
$catalogs = $manager->getList(array('filter' => array('PARENT' => null)));

$arCatalogs = array();
foreach ($catalogs as $catalog) {
    $arCatalogs[$catalog['code']] = $catalog['title'];
}


$fields = array();

if ($arCurrentValues['CATALOG']) {
	// Каталог.
	$catalog = new Linemedia\Catalogs\Catalog($arCurrentValues['CATALOG']);
	
	// Доступные поля.
	$fields = $catalog->getFullAvailableFields();
}

$arFields = array();
foreach ($fields as $code => $field) {
	$arFields[$code] = $field['title'];
}
unset($arFields['id']);


/*
 * Параметры компонента.
 */
$arComponentParameters = array('PARAMETERS' => array());

// Каталог.
$arComponentParameters['PARAMETERS']['CATALOG'] = array(
    'PARENT'            => 'BASE',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_CATALOG_TITLE'),
    'TYPE'              => 'LIST',
    'VALUES'            => $arCatalogs,
    'REFRESH'           => 'Y',
);

// ID элемента.
$arComponentParameters['PARAMETERS']['ELEMENT_ID'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_ELEMENT_TITLE'),
	'TYPE'              => 'STRING',
	'DEFAULT'           => '={$_REQUEST["ELEMENT_ID"]}',
	'REFRESH'           => 'N',
);


// Скрытые поля.
$arComponentParameters['PARAMETERS']['HIDE'] = array(
	'PARENT'            => 'BASE',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_HIDE_TITLE'),
	'TYPE'              => 'LIST',
	'MULTIPLE'			=> 'Y',
	'VALUES'			=> $arFields
);


// URL элемента.
$arComponentParameters['PARAMETERS']['URL'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_ELEMENT_URL_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').'#CODE#/view/#ELEMENT_ID#/',
);


// URL раздела.
$arComponentParameters['PARAMETERS']['SECTION_URL'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_SECTION_URL_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').'#CODE#/section/#ELEMENT_ID#/',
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
		$configurators[$configurator['CODE']] = $configurator['NAME']. ' |'. $configurators_iblock_id.'|';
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


// Установка загаловка.
$arComponentParameters['PARAMETERS']['SET_TITLE'] = array(
	'PARENT'            => 'ADDITIONAL_SETTINGS',
	'NAME'              => GetMessage('LM_CATALOGS_PARAM_SET_TITLE_TITLE'),
	'TYPE'              => 'CHECKBOX',
	'DEFAULT'           => 'Y',
);


// Добавление цепочки навигации.
$arComponentParameters['PARAMETERS']['ADD_NAV_CHAIN'] = array(
    'PARENT'            => 'ADDITIONAL_SETTINGS',
    'NAME'              => GetMessage('LM_CATALOGS_PARAM_ADD_NAV_CHAIN_TITLE'),
    'TYPE'              => 'CHECKBOX',
    'DEFAULT'           => 'Y',
);

$arComponentParameters['PARAMETERS']['CACHE_TIME'] = array('DEFAULT' => 3600);

