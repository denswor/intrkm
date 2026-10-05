<?php 

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}


if (!function_exists('sections_map')) {
	function sections_map(&$sections, $arParams, $catalog, $data = array())
	{	
		foreach ($sections as $k => &$section) {
			
			// ?????????? ??????? ???????.
			if ($data['exclude-empty']) {
				$data['filter'] = (array) $data['filter'];
				if ($catalog->isSectionEmpty($section['id'], $data['filter'])) {
					$section['empty'] = true;
					unset($sections[$k]);
				}
			}
			//echo $section['id'], ' ', $section['title'], ' - ', intval($section['empty']), '<hr/><br/>';
			
			$section['url'] = str_replace(
				array('#CODE#', '#SECTION_ID#', '#SECTION_CODE#'),
				array($arParams['CATALOG'], $section['id'], $section['code']),
				$arParams['SECTION_URL']
			);
			
			if (!empty($section['image'])) {
				$section['image'] = $catalog->getPublicFilePath($section['image']);
			}
			if (!empty($section['children'])) {
				$section['children'] = sections_map($section['children'], $arParams, $catalog, $data);
			}
		}
		return $sections;
	}
}



// ???????.
$arParams['CATALOG'] = trim($arParams['CATALOG']);

// ?????? URL ???????.
$arParams['SECTION_URL'] = trim($arParams['SECTION_URL']);

// ?????? URL ????????.
$arParams['ELEMENT_URL'] = trim($arParams['ELEMENT_URL']);

// ???????????.
$arParams['DEPTH'] = intval($arParams['DEPTH']);

if (!$arParams['CACHE_TIME']) {
	$arParams['CACHE_TIME'] = 7 * 86400;
}

if (!empty($arParams['CATALOG'])) {
	$arResult['CATALOG'] = $catalog = new \Linemedia\Catalogs\Catalog($arParams['CATALOG']);
} else {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
	return;
}

if (!$catalog->isExists()) {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_EXISTS'));
	return;
}

if (!$catalog->isEnabled()) {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_ENABLE'));
	return;
}

// ??????.
$arParams['SECTION_ID'] = intval($arParams['SECTION_ID']);

// ???????? ? ????????.
$arParams['START_CURRENT'] = ($arParams['START_CURRENT'] != 'N') ? ('Y') : ('N');

// ???????? ???????.
$arParams['INCLUDE_ELEMENT'] = ($arParams['INCLUDE_ELEMENT'] == 'Y') ? ('Y') : ('N');

// ?????????? ?? ?????? ???????.
$arParams['SHOW_NON_EMPTY'] = strval($arParams['SHOW_NON_EMPTY']);

$arFilterElements = (array) $GLOBALS[$arParams['FILTER_ELEMENTS']];
$arFilterSections = (array) $GLOBALS[$arParams['FILTER_SECTIONS']];

// ??????? ??????.
if (!empty($arParams['SECTION_ID'])) {
	$arResult['CURRENT'] = $catalog->getSectionById($arParams['SECTION_ID'])->Fetch();
}

/*
 * ????????? ? ??????????? ??????.
 */
if ($this->StartResultCache($arParams['CACHE_TIME'], array($arParams['SECTION_ID'], $arResult['START_CURRENT'], $arParams['INCLUDE_ELEMENT'], $arFilterElements))) {
	
	$root = ($arParams['START_CURRENT'] == 'Y') ? ($arParams['SECTION_ID']) : (0);
	
	$data = array();
	
	/*
	 * ?????????? ????????, ? ??????? ??????????? ????????.
	 */
	switch ($arParams['SHOW_NON_EMPTY']) {
		case 'Y':
			$data['exclude-empty'] = true;
			$data['filter'] = array();
			break;
		case 'A':
			// ???????????? ????????????.
			$appliance_info = $catalog->getApplianceInfo();
			
			switch ($appliance_info['type']) {
				case 'lm_cars_dictionary':
					$filter_appliance = array('appliance.brand_id' => true, 'appliance.model_id' => true, 'appliance.modification_id' => true);
					break;
				case 'self_fields':
					$prefix = (($appliance_info['property']) ? ($appliance_info['property'].'.') : (''));
					
					$filter_appliance = array(
						$prefix . $appliance_info['fields']['brand_id'] => true,
						$prefix . $appliance_info['fields']['model_id'] => true,
						$prefix . $appliance_info['fields']['modification_id'] => true,
					);
					break;
			}
			
			// ????? ?????? ?? ????????????.
			$isset = array_intersect_key($arFilterElements, $filter_appliance);
			if (!empty($isset)) {
				$data['exclude-empty'] = true;
				$data['filter'] = $arFilterElements;
			}
			break;
		case 'N':
		default:
			break;
	}
	
	// ?????? ????????.
	$arResult['TREE'] = sections_map($catalog->getSectionsTree($root, $arParams['DEPTH'], 0, $arFilterSections), $arParams, $catalog, $data);
	
	// ????? ??????? ??????.
	if (!empty($arParams['SECTION'])) {
		foreach ($arResult['TREE'] as &$section) {
			if ($arResult['CURRENT']['id'] == $section['id']) {
				$section['selected'] = true;
				break;
			}
		}
	}
	
	// ????????? ???????? ??? ??????? ????????.
	if ($arParams['INCLUDE_ELEMENT'] == 'Y') {
		foreach ($arResult['TREE'] as &$section) {
			$sids   = array_keys($catalog->getRecursiveChildrenSections($section['id']));
			$sids []= $section['id'];
			
			$section['element'] = $catalog->getList(array(
				'filter' => array('!image' => '', 'section_id' => $sids),
				'limit'  => 1
			))->Fetch();			
		}
	}
	
	if ($arParams['SECTION_ID'] > 0) {
		// ???? ?? ?????.
		$arResult['PARENTS'] = (array) $catalog->getParentSectionsChain($arParams['SECTION_ID']);
		
		// ???????????? ??????.
		$arResult['PARENT'] = end($arResult['PARENTS']);
	}
	
	// ??????????? ??????? ??????????.
	$this->IncludeComponentTemplate();
}


/*
 * ??????? ?????????.
 */
/*
if ($arParams['ADD_NAV_CHAIN'] == 'Y') {
    $sections = array_reverse((array) $catalog->getParentSectionsChain($arParams['SECTION_ID']));
    foreach ($sections as $section) {
    	$url = str_replace(
			array('#CODE#', '#SECTION_ID#', '#SECTION_CODE#'),
			array($arParams['CATALOG'], $section['id'], $section['code']),
			$arParams['SECTION_URL']
    	);
        $APPLICATION->AddChainItem($section['title'], $url);
    }
}
*/
 
return $arResult['TREE'];
