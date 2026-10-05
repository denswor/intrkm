<?
$arResult['USER'] = array(
	'NAME' => '',
	'PHONE' => '',
	'CITY' => $_SESSION['USER_CITY_ID'],
);
if ($USER->IsAuthorized())
{
	$arUser = CUser::GetByID($USER->GetID())->Fetch();
	
	$arResult['USER']['NAME'] = $USER->GetFullName();
	$arResult['USER']['PHONE'] = $arUser['PERSONAL_PHONE'];
}

$cache = new CPHPCache();
$cache_time = 3600;
$cache_id = 'filial_list_'.LANGUAGE_ID;
$cache_path = '/';
if ($cache_time > 0 && $cache->InitCache($cache_time, $cache_id, $cache_path))
{
	$arFilials = $cache->GetVars();
}
if (!is_array($arFilials))
{
	CModule::IncludeModule("iblock");
	
	$arFilials = array(
		'CITIES' => array(),
		'FILIALS' => array(),
		'FILIAL_STORE' => array(),
	);
	
	// Города
	$res = CIBlockElement::GetList(
		array(),
		array(
			'IBLOCK_ID' => 7,
			'ACTIVE' => 'Y'
		), false, false,
		array('ID', 'NAME')
	);
	while ($arCity = $res->Fetch())
	{
		// Магазины
		$resFil = CIBlockElement::GetList(
			array(),
			array(
				'IBLOCK_ID' => 8,
				'ACTIVE' => 'Y',
				'PROPERTY_CITY' => $arCity['ID'],
			    'PROPERTY_DOSTAVKA_VALUE' => 'да',
                '!PROPERTY_STORE_ID' => false,
			), false, false,
			array(
				'ID', 'NAME', 'PROPERTY_LOCATION', 'PROPERTY_DOSTAVKA',
                'PROPERTY_STORE_ID'
			)
		);
		while ($arFilial = $resFil->GetNext())
		{
			$arFilial['coord'] = explode(',', $arFilial['PROPERTY_LOCATION_VALUE']);
			unset($arFilial['PROPERTY_LOCATION_VALUE']);
			$arFilials['FILIALS'][$arCity['ID']][$arFilial['ID']] = $arFilial;
            $arFilials['FILIAL_STORE'][$arFilial['PROPERTY_STORE_ID_VALUE']] = ['city' => $arCity['ID'], 'filial' => $arFilial['ID']];
		}
		
		if (!$arFilials['FILIALS'][$arCity['ID']] || sizeof($arFilials['FILIALS'][$arCity['ID']]) < 1)
			continue;
		
		$arFilials['CITIES'][$arCity['ID']] = $arCity;
	}
	
	if ($cache_time > 0)
	{
		$cache->StartDataCache($cache_time, $cache_id, $cache_path);
		$cache->EndDataCache($arFilials);
	}
}

if (!empty($arParams['ELEMENT_ID'])) {

    $newFilials = [];
    $needApply = true;
    \Bitrix\Main\Loader::includeModule('catalog');
    $resAmounts = CCatalogStoreProduct::GetList(
        [],
        [
            'PRODUCT_ID' => (int)$arParams['ELEMENT_ID'],
            '>AMOUNT' => 0
        ]
    );

    while($arAmount = $resAmounts->Fetch()) {

        if ($arAmount['STORE_ID'] == 3) {
            // Если есть на складе WMS, то доставить можно куда угодно
            $needApply = false;
            break;
        }

        $store = $arFilials['FILIAL_STORE'][$arAmount['STORE_ID']];

        if ($store)
            $newFilials[$store['city']][$store['filial']] = $arFilials['FILIALS'][$store['city']][$store['filial']];
    }
    if ($needApply) {
        $arFilials['FILIALS'] = $newFilials;
    }

    \Bitrix\Main\Loader::includeModule('luxar.utils');
    $arResult['ITEM'] = \Luxar\Basket\Item::get($arParams['ELEMENT_ID']);
}

$arResult['FILIALS'] = $arFilials;
