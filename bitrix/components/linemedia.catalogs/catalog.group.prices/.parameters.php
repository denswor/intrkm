<?php

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError(GetMessage('LM_CATALOGS_MODULE_NOT_INSTALLED'));
    return;
}

// ????????.
$manager = new Linemedia\Catalogs\Manager();

// ????????.
$catalogs = $manager->getList(array('filter' => array('PARENT' => null)));

$arCatalogs = array('' => GetMessage('LM_CATALOGS_CHOOSE'));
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

/// ??????? ????????.
if (!empty($arCurrentValues['CATALOG'])) {
	
	// ????????? ???????.
	$catalog = new Linemedia\Catalogs\Catalog($arCurrentValues['CATALOG']);
	
	if ($catalog->isExists() && $catalog->isEnabled()) {
		$result = $catalog->getSectionList(array('order' => array('title' => 'asc')));
		
		$sections = array('' => GetMessage('LM_CATALOGS_CHOOSE'));
		while ($section = $result->Fetch()) {
			$sections[$section['id']] = $section['title'];
		}
		
		// ??????.
		$arComponentParameters['PARAMETERS']['SECTION_ID'] = array(
			'PARENT'    => 'BASE',
			'NAME'      => GetMessage('LM_CATALOGS_PARAM_SECTION_TITLE'),
			'TYPE'      => 'LIST',
			'VALUES'    => $sections,
			'REFRESH'	=> 'N',
		);
	}
}

// ????????.
$arComponentParameters['PARAMETERS']['TITLE'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_TITLE_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> '',
);

// ???????????.
$arComponentParameters['PARAMETERS']['IMAGE'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_IMAGE_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> '',
);

// URL.
$arComponentParameters['PARAMETERS']['URL'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_URL_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> '',
);

// ???????? ???????.
$arComponentParameters['PARAMETERS']['FILTER_NAME'] = array(
	'PARENT'    => 'BASE',
	'NAME'      => GetMessage('LM_CATALOGS_PARAM_FILTER_NAME_TITLE'),
	'TYPE'      => 'STRING',
	'DEFAULT'	=> 'arrFilter',
);

