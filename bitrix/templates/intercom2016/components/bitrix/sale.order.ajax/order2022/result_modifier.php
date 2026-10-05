<?
global $buildStore;

$resFil = CIBlockElement::GetList(array(), array( 'IBLOCK_ID' => 8, 'ACTIVE' => 'Y', 'PROPERTY_DOSTAVKA_VALUE' => 'да'), false, false, array('ID', 'NAME', 'PROPERTY_LOCATION', "PROPERTY_DOSTAVKA", 'PROPERTY_NOT_PAY_ONLINE', 'PROPERTY_EXT_NAME'));
$arStores = [];
while ($store = $resFil->GetNext()) $arStores[] = $store;

if (!empty($arResult['GRID']['ROWS'])) {
    $buildStore = array_map(function($item) use($arStores) {
        $arElement = CIBlockElement::GetList([], ['ID' => $item['data']['PRODUCT_ID']], false, false, ['ID', 'NAME', 'PROPERTY_NALICHIENASKLADAKHDLYASAYTA' ])->fetch();
        $props = explode(';', $arElement['PROPERTY_NALICHIENASKLADAKHDLYASAYTA_VALUE']);
        $arStore = array_map(function($val) use ($arStores, $arElement){
            if(empty($val)) return;
            $arVal = explode(':', $val);
            // if($arVal[0] == 'г.Челябинск, ул.Победы пр-кт 390а' && $arElement['ID'] == 131579) return;
            // if($arVal[0] == 'г.Челябинск, ул.Блюхера 101' && $arElement['ID'] == 131579) return;

            $st = array_filter($arStores, function($stVal) use ($arVal) {
                if($stVal['PROPERTY_EXT_NAME_VALUE'] == $arVal[0]) return $stVal;
            }, ARRAY_FILTER_USE_BOTH);
            return ['NAME' => $arVal[0], 'COUNT' => $arVal[1], 'STORE' => $st ? current($st) : array() ];
        }, $props);
        $arStore = array_filter($arStore);
        $arStore = array_values($arStore);

        $rsStoreProduct = \Bitrix\Catalog\StoreProductTable::getList(array(
            'filter' => array('=PRODUCT_ID'=>$item['data']['PRODUCT_ID'],'STORE.ACTIVE'=>'Y', 'STORE_ID' => 3),
        ));
        $CAN_BUY = 0;
        if($arStoreProduct=$rsStoreProduct->fetch())
        {
            $CAN_BUY = $arStoreProduct['AMOUNT'];
        }
        return ['PRODUCT_ID' => $item['data']['PRODUCT_ID'], "ID" =>  $item['data']['ID'], 'NAME' => $arElement['NAME'], 'AVAILABLE' => $arStore, 'CAN_BUY' => $CAN_BUY];
    }, $arResult['GRID']['ROWS']);
    $buildStore = array_values($buildStore);

    $arResult['IDs'] = [];
    array_map(function($val) use (&$arResult) {
        $arResult['IDs'][] = $val['PRODUCT_ID'];
    }, $buildStore);
    if(isset($_GET['dev'])) {

        // echo '<pre>'; print_r($buildStore); echo '</pre>';
    }
}



