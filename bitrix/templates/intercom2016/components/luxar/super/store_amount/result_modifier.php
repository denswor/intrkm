<?
$arParams['CACHE_TIME'] = (int)$arParams['CACHE_TIME'];
$arParams['IBLOCK_ID'] = (int)$arParams['IBLOCK_ID'];

use \Bitrix\Main\Data\Cache,
	\Bitrix\Main\Loader,
    \Luxar\Basket\Item;

/*$cache = Cache::createInstance();
$cache_id = 'all_store_list';
$cache_path = '/';

if ($cache->initCache($arParams['CACHE_TIME'], $cache_id, $cache_path))
{
	$arStores = $cache->GetVars();
}
elseif ($cache->startDataCache()) {
	Loader::includeModule('catalog');

	$arStores = [];

	$res = CCatalogStore::GetList(
		['ID' => 'ASC'],
		['ACTIVE' => 'Y']
	);
	while($row = $res->Fetch()) {
		$arStores[$row['ID']] = $row;
	}

	$cache->endDataCache($arStores);
}

$arResult['STORE'] = $arStores;*/

Loader::includeModule('luxar.utils');

if (is_numeric($arParams['ELEMENT_ID'])) {

    $arResult = Item::get($arParams['ELEMENT_ID']);

    /*$cache = Cache::createInstance();
    $cache_id = 'store_amount_for_element_new_'.$arParams['ELEMENT_ID'];
    $cache_path = '/';

    if ($cache->initCache($arParams['CACHE_TIME'], $cache_id, $cache_path))
    {
        $arAmounts = $cache->GetVars();
    }
    elseif ($cache->startDataCache()) {
        /*Loader::includeModule('catalog');

        $arAmounts = [];

        $rsStoreProduct = \Bitrix\Catalog\StoreProductTable::getList(array(
            'filter' => [
                '=PRODUCT_ID' => $arParams['ELEMENT_ID'],
                'STORE.ACTIVE'=>'Y',
                '>AMOUNT' => 0
            ],
            'select' => ['AMOUNT','STORE_ID','STORE_TITLE' => 'STORE.TITLE', 'STORE_ADDRESS' => 'STORE.ADDRESS'],
        ));

        while($row = $rsStoreProduct->fetch()) {
            $arAmounts[] = $row;
        }*/
        /*Loader::includeModule('iblock');

        $arAmounts = [];
        $arElement = CIBlockElement::GetList(
            [],
            [
                '=ID' => $arParams['ELEMENT_ID'],
            ],
            false, false,
            [
                'PROPERTY_NALICHIENASKLADAKHDLYASAYTA'
            ]
        )->Fetch();
        if (!empty($arElement['PROPERTY_NALICHIENASKLADAKHDLYASAYTA_VALUE'])) {
            $values = explode(';', $arElement['PROPERTY_NALICHIENASKLADAKHDLYASAYTA_VALUE']);

            foreach ($values as $value) {
                $v = trim($value);

                if (!empty($v)) {
                    $counts = explode(':', $v);
                    $arAmounts[$counts[0]] = $counts[1];
                }
            }
        }

        $cache->endDataCache($arAmounts);
    }

    $arResult['AMOUNTS'] = $arAmounts;*/

}
elseif (is_array($arParams['ELEMENT_ID'])) {

    if ($USER->IsAdmin()) {

        $data = [
            'CITIES' => [],
            'AMOUNTS' => [],
            'STORES' => [],
            'PRODUCTS' => []
        ];

        $resElement = \Bitrix\Iblock\ElementTable::getList([
            'filter' => ['ID' => $arParams['ELEMENT_ID']],
            'select' => ['ID', 'NAME']
        ]);
        while($row = $resElement->fetch()) {
            $data['PRODUCTS'][$row['ID']] = $row['NAME'];
        }

        foreach ($arParams['ELEMENT_ID'] as $id) {

            $item = Item::get($id);
            foreach ($item['AMOUNT'] as $STORE_ID => $AMOUNT) {

                $addr = $item['STORES'][$STORE_ID];

                $data['AMOUNTS'][$id][$addr] = $AMOUNT;

                if (!in_array($addr, $data['STORES'])) {


                    list($city, $street, $house) = explode(', ', $addr);

                    $data['STORES'][$addr] = ['city' => $city, 'street' => $street.(!empty($house)?', <nobr>'.$house.'</nobr>':'')];

                    if (!in_array($city, $data['CITIES']))
                        $data['CITIES'][] = $city;
                }
            }

            /*foreach ($values as $value) {
                $v = trim($value);

                if (!empty($v)) {
                    list($addr, $amount) = explode(':', $v);

                    $data['AMOUNTS'][$arElement['ID']][$addr] = $amount;

                    if (!in_array($addr, $data['STORES'])) {


                        list($city, $street) = explode(', ', $addr);

                        $data['STORES'][$addr] = ['city' => $city, 'street' => $street];

                        if (!in_array($city, $data['CITIES']))
                            $data['CITIES'][] = $city;
                    }
                }
            }*/
        }

        $arResult = $data;

    }
    else {
        $cache = Cache::createInstance();
        $cache_id = 'store_amount_for_elements_new_'.implode('_', $arParams['ELEMENT_ID']);
        $cache_path = '/';

        if ($cache->initCache($arParams['CACHE_TIME'], $cache_id, $cache_path))
        {
            $data = $cache->GetVars();
        }
        elseif ($cache->startDataCache()) {
            /*Loader::includeModule('catalog');

            $data = [
                'AMOUNTS' => [],
                'STORES' => [],
                'PRODUCTS' => []
            ];


            $rsStoreProduct = \Bitrix\Catalog\StoreProductTable::getList(array(
                'filter' => [
                    '=PRODUCT_ID' => $arParams['ELEMENT_ID'],
                    'STORE.ACTIVE'=>'Y',
                    '>AMOUNT' => 0
                ],
                'select' => ['PRODUCT_ID','AMOUNT','STORE_ID','STORE_TITLE' => 'STORE.TITLE', 'STORE_ADDRESS' => 'STORE.ADDRESS'],
            ));

            while($row = $rsStoreProduct->fetch()) {
                if (!isset($data['STORES'][$row['STORE_ID']])) {
                    $data['STORES'][$row['STORE_ID']] = $row['STORE_ADDRESS'];
                }

                $data['AMOUNTS'][$row['PRODUCT_ID']][$row['STORE_ID']] = $row;
            }

            Loader::includeModule('iblock');
            $res = CIBlockElement::GetList(
                [],
                [
                    '=ID' => array_keys($data['AMOUNTS'])
                ], false, false,
                ['ID', 'NAME']
            );
            while($row = $res->Fetch()) {
                $data['PRODUCTS'][$row['ID']] = $row['NAME'];
            }*/

            Loader::includeModule('iblock');

            $data = [
                'CITIES' => [],
                'AMOUNTS' => [],
                'STORES' => [],
                'PRODUCTS' => []
            ];

            $res = CIBlockElement::GetList(
                [],
                [
                    '=ID' => $arParams['ELEMENT_ID'],
                ],
                false, false,
                [
                    'ID', 'NAME', 'PROPERTY_NALICHIENASKLADAKHDLYASAYTA'
                ]
            );
            while($arElement = $res->Fetch()) {
                if (!empty($arElement['PROPERTY_NALICHIENASKLADAKHDLYASAYTA_VALUE'])) {
                    $values = explode(';', $arElement['PROPERTY_NALICHIENASKLADAKHDLYASAYTA_VALUE']);

                    $data['PRODUCTS'][$arElement['ID']] = $arElement['NAME'];

                    foreach ($values as $value) {
                        $v = trim($value);

                        if (!empty($v)) {
                            list($addr, $amount) = explode(':', $v);

                            $data['AMOUNTS'][$arElement['ID']][$addr] = $amount;

                            if (!in_array($addr, $data['STORES'])) {


                                list($city, $street) = explode(', ', $addr);

                                $data['STORES'][$addr] = ['city' => $city, 'street' => $street];

                                if (!in_array($city, $data['CITIES']))
                                    $data['CITIES'][] = $city;
                            }
                        }
                    }
                }
            }

            $cache->endDataCache($data);
        }

        $arResult = $data;
    }

}