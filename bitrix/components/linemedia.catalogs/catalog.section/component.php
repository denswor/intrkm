<?php 

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError(GetMessage('LM_CATALOGS_MODULE_NOT_INSTALLED'));
    return;
}

if (!CModule::IncludeModule('highloadblock')) {
    ShowError(GetMessage('HLBLOCK_MODULE_NOT_INSTALLED'));
    return;
}

/*
 * ?????????.
 */



// ???????.
$arParams['CATALOG'] = trim($arParams['CATALOG']);

if (!empty($arParams['CATALOG'])) {
	try {
    	$arResult['CATALOG_MANAGER'] = new Linemedia\Catalogs\CatalogManager($arParams['CATALOG'], 'sections');
	} catch (Exception $e) {
		ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
		return;
	}
} else {
    ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
    return;
}

// ??????.
$arParams['SECTION'] = trim($arParams['SECTION']);

// ???? ???????.
$arParams['SECTION_FIELD'] = trim($arParams['SECTION_FIELD']);
if (empty($arParams['SECTION_FIELD'])) {
	$arParams['SECTION_FIELD'] = 'ID';
}

$arParams['URL'] = trim($arParams['URL']);
if (empty($arParams['URL'])) {
    $arParams['URL'] = '/'.$arParams['CATALOG'].'/?SECTION=#SECTION#';
}

// ???????? ???????????? ??????.
$arParams['INCLUDE_PARENTS'] = ($arParams['INCLUDE_PARENTS'] == 'Y') ? ('Y') : ('N');

// ???????????.
$arImageProps = array();
if (!is_null($catalogman)) {
    $arImageProps = $catalogman->GetSpecificFields('image');
    foreach ($arImageProps as &$arImageProp) {
        $arImageProp = $arImageProp['title'];
    }
}

// ??????????.
$arParams['SORT'] = trim($arParams['SORT']);
if (empty($arParams['SORT'])) {
    $arParams['SORT'] = 'ID';
}

// ????????? ? ??????? ?????????.
$arParams['ADD_NAV_CHAIN'] = ($arParams['ADD_NAV_CHAIN'] != 'N') ? ('Y') : ('N');

// ?????????? ????????? ?? ????????.
$arParams['ELEMENTS_COUNT'] = (int) $arParams['ELEMENTS_COUNT'];

// ???????? ?????? ???????.
$arParams['INCLUDE_FIRST_ELEMENT'] = ($arParams['INCLUDE_FIRST_ELEMENT'] == 'Y') ? ('Y') : ('N');

// ??????????.
$arParams['SORT'] = trim($arParams['SORT']);
if (empty($arParams['SORT'])) {
    $arParams['SORT'] = 'ID';
}

// ??????? ??????????.
$arParams['ORDER'] = trim($arParams['ORDER']);
if (empty($arParams['ORDER'])) {
    $arParams['ORDER'] = 'DESC';
}

$arParams['CACHE_TIME'] = (int) $arParams['CACHE_TIME'];

if ($arParams['CACHE_TIME'] <= 0) {
	$arParams['CACHE_TIME'] = 3600;
}

 
// ??????????.
$arFilter = array();

/*
 * ??????? ? ??????????.
 */
if ($arParams['INCLUDE_FIRST_ELEMENT'] == 'Y')  {
	try {
		$elcatalog = new Linemedia\Catalogs\Catalog($arParams['CATALOG'], $arParams['CATALOG']);
	} catch (Exception $e) {
		return;
	}
}


/*
 * ?????? ?? ????????.
 */
try {
	$filter = new Linemedia\Catalogs\Filter($arParams['CATALOG'], 'sections');
} catch (Exception $e) {
	return;
} 

/*
 * ???????.
 */
$catalog = $filter->GetCatalog();

/*
 * ?????????????? ?????? ??? ??????.
 */
$arrFilter = $filter->ProcessData($arrFilter);


// ??????????? ????????.
$arFilter = array_merge($arFilter, $arrFilter);


// ??????????.
$arOrder = array($arParams['SORT'] => $arParams['ORDER']);



/*
 * ????????? ???????????? ??????.
 */
$section = $catalog->GetElementByField($arParams['SECTION_FIELD'], $arParams['SECTION']);

/*
 * ??????? ??????.
 */
$arResult['CURRENT'] = $catalog->GetElementByField($arParams['SECTION_FIELD'], $arParams['SECTION']);

// ???????? ? ??????.
$arFilter = array('UF_SECTION' => $arParams['SECTION']);

// ??????????? ????????.
$arFilter = array_merge($arFilter, $arrFilter);

/*
 * ??????????? ??????.
 */
if ($this->StartResultCache($arParams['CACHE_TIME'], array($arFilter))) {

	/*
	 * ?????? ?????????.
	 */
	$result = $catalog->GetList(array(
		'filter'    => $arFilter,
		'order'     => $arOrder,
	));

	$arResult['NAV'] = new CDBResult($result);
	$arResult['NAV']->NavStart($arParams['ELEMENTS_COUNT']);

	$arResult['ITEMS'] = array();
	while ($item = $arResult['NAV']->Fetch()) {
		$item['SECTION_URL'] = str_replace(array('#SECTION#'), array($item[$arParams['SECTION_FIELD']]), $arParams['URL']);
		
		// ???????? ??????? ????????.
		if ($arParams['INCLUDE_FIRST_ELEMENT'] == 'Y' && !empty($elcatalog)) {
			$item['FIRST'] = $elcatalog->GetElementByField('UF_SECTION', $item[$arParams['SECTION_FIELD']]);
			
			// ????????.
			if (!empty($item['FIRST'])) {
				$fields = $elcatalog->GetFields('userfield');
				
				// ????????????? ???????? ??????? ????????.
				foreach ($fields as $field) {
					if ($field->get('type') == Linemedia\Catalogs\Types\Property::TYPE) {
						try {
							$subcatalog = new Linemedia\Catalogs\Catalog($arParams['CATALOG'], $field->GetCode());
						} catch (Exception $e) {
							continue;
						}
						
						$arParamsProp = $arParams['PROPS_'.mb_strtoupper($field->GetCode())];
						
						// ??????? ?? ???????????? ???????.
						if (empty($arParamsProp)) {
							continue;
						}
						
						$property  = $elcatalog->GetElementProperty($item['FIRST']['ID'], $field->GetCode());
						$subfields = $subcatalog->GetFields('userfield');
						
						while ($prop = $property->Fetch()) {
							foreach ($prop as $key => &$value) {
								if (empty($subfields[$key])) {
									continue;
								}
								if (!in_array($key, $arParamsProp)) {
									unset($prop[$key]);
								}
								if (in_array($subfields[$key]->get('type'), array(Linemedia\Catalogs\Types\File::TYPE, Linemedia\Catalogs\Types\Image::TYPE))) {
									$value = $elcatalog->GetManager()->GetOption('UPLOAD') . $value;
								}
							}
							$item['FIRST']['PROPS'][$field->GetUserFieldCode()]['VALUES'] []= $prop;
						}
					}
				}
			}
		}
		
		$arResult['ITEMS'][$item['ID']] = $item;
	}


	// ???????????? ??????.
	$arResult['PARENT'] = $catalog->GetElementByField($arParams['SECTION_FIELD'], $arResult['CURRENT']['UF_SECTION']);
	if (!empty($arResult['PARENT'])) {
		$arResult['PARENT']['SECTION_URL'] = str_replace(array('#SECTION#'), array($arResult['PARENT'][$arParams['SECTION_FIELD']]), $arParams['URL']);
	}

	// ?????? ???????????? ??????.
	if ($arParams['INCLUDE_PARENTS'] == 'Y') {
		$arResult['PARENTS'][$arResult['PARENT']['ID']] = $arParent = $arResult['PARENT'];
		
		if (!empty($arParent['UF_SECTION'])) {
			do {
				$arParent = $catalog->GetElementByField($arParams['SECTION_FIELD'], $arParent['UF_SECTION']);
				$arParent['SECTION_URL'] = str_replace(array('#SECTION#'), array($arParent[$arParams['SECTION_FIELD']]), $arParams['URL']);
				$arResult['PARENTS'][$arParent['ID']] = $arParent;
			} while (!empty($arParent['UF_SECTION']));
		}
	}

	$arResult['PARENTS'] = array_filter($arResult['PARENTS']);

	// ?????????? ??????? ??????????.
	$this->IncludeComponentTemplate();
}


/*
 * ??????? ?????????.
 */
if ($arParams['ADD_NAV_CHAIN'] == 'Y') {
    $section = $arResult['CURRENT'];
    
    $sections = array();
    while (!empty($section)) {
        $section['SECTION_URL'] = str_replace(array('#SECTION#'), array($section[$arParams['SECTION_FIELD']]), $arParams['URL']);
        $sections []= $section;
        
        $section = $catalog->GetElementByField($arParams['SECTION_FIELD'], $section['UF_SECTION']);
    }
    $sections = array_reverse($sections);
    
    foreach ($sections as $section) {
        if ($section[$arParams['SECTION_FIELD']] != $arResult['CURRENT'][$arParams['SECTION_FIELD']]) {
            $link = $section['SECTION_URL'];
        } else {
            $link = null;
        }
        $APPLICATION->AddChainItem($section['UF_TITLE'], $link);
    }
}

return $arResult;