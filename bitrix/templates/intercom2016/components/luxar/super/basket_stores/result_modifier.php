<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Bitrix\Main\Loader,
    Bitrix\Sale,
    Luxar\Basket\Item,
    Bitrix\Main\Application,
    Bitrix\Main\Web\Cookie;

Loader::includeModule('sale');
Loader::includeModule('iblock');
Loader::includeModule('luxar.basket');


$arResult['STORES'] = [];
$arResult['PRODUCTS'] = [];
$arResult['CURRENT'] = Application::getInstance()->getContext()->getRequest()->getCookie("CURRENT_SHOP");

$basket = Sale\Basket::loadItemsForFUser(
    Sale\Fuser::getId(),
    Bitrix\Main\Context::getCurrent()->getSite()
);

$stores = Item::getStores();
foreach ($stores as $id => $store) {
    $arResult['STORES'][$id] = [
        'NAME' => $store,
        'COUNT' => 0,
        'PERCENT' => 0,
    ];
}

$itemsCount = 0;
$basketSum = 0;
foreach ($basket as $item) {
    $bItem = Item::get($item->getField('PRODUCT_ID'));
    $itemsCount++;
    //d($bItem);

    foreach($bItem['STORES'] as $sID => $STORE) {
        /*if (!isset($arResult['STORES'][$sID])) {
            $arResult['STORES'][$sID] = [
                'NAME' => $STORE,
                'COUNT' => 0,
                'PERCENT' => 0,
            ];
        }*/

        if ($bItem['AMOUNT'][$sID] >= $item->getField('QUANTITY')) {
            $arResult['STORES'][$sID]['COUNT']++;
        }
    }

    $arResult['PRODUCTS'][$item->getField('PRODUCT_ID')] = [
        'ID' => $item->getField('PRODUCT_ID'),
        'NAME' => $item->getField('NAME'),
        'DETAIL_PAGE_URL' => $item->getField('DETAIL_PAGE_URL'),
        'QUANTITY' => floatval($item->getField('QUANTITY')),
        'HAS' => $bItem,
    ];

    if ($item->canBuy() && !$item->isDelay()) {
        $basketSum+= $item->getFinalPrice();
    }
}

if (isset($_GET['shop']) && isset($arResult['STORES'][$_GET['shop']])) {
    $arResult['CURRENT'] = (int)$_GET['shop'];

    $cookie = new Cookie("CURRENT_SHOP", $arResult['CURRENT']);
    $cookie->setDomain($_SERVER['HTTP_HOST']);
    Application::getInstance()->getContext()->getResponse()->addCookie($cookie);

    LocalRedirect('/order/');
    die();
}

foreach ($arResult['STORES'] as &$STORE) {
    if ($STORE['COUNT'] > 0)
        $STORE['PERCENT'] = ceil($STORE['COUNT'] / $itemsCount * 100);
}

uasort($arResult['STORES'], function ($a, $b) {
    if ($a['PERCENT'] == $b['PERCENT']) {
        return 0;
    }
    return ($a['PERCENT'] < $b['PERCENT']) ? 1 : -1;
});


if (empty($arResult['CURRENT'])) {
    foreach ($arResult['STORES'] as $sID => $STORE) {
        if ($sID == Item::$MAIN_STORE) {
            continue;
        }
        $arResult['CURRENT'] = $sID;
        break;
    }

    $cookie = new Cookie("CURRENT_SHOP", $arResult['CURRENT']);
    $cookie->setDomain($_SERVER['HTTP_HOST']);
    Application::getInstance()->getContext()->getResponse()->addCookie($cookie);
}

$arResult['SHOPS'] = [];
$res = CIBlockElement::GetList(
    [],
    [
        'IBLOCK_ID' => 8,
        'ACTIVE' => 'Y',
        '=PROPERTY_STORE_ID' => array_keys($arResult['STORES']),
    ], false, false,
    [
        'ID', 'NAME', 'PREVIEW_PICTURE', 'PROPERTY_STORE_ID', 'PROPERTY_ADDRESS',
        'PROPERTY_PHONE', 'PROPERTY_MOBILE_PHONE', 'PROPERTY_WORKING_HOURS',
        'PROPERTY_LOCATION'
    ]
);
while ($row = $res->Fetch()) {
    $row['PREVIEW_PICTURE'] = CFile::GetFileArray($row['PREVIEW_PICTURE']);
    $row['coord'] = explode(',', $row['PROPERTY_LOCATION_VALUE']);
    $row['PERCENT'] = $arResult['STORES'][$row['PROPERTY_STORE_ID_VALUE']]['PERCENT'];
    $arResult['SHOPS'][] = $row;
}

$arResult['SHOW_DELIVERY_TABS'] = false;
$arResult['DELIVERY'] = 5;


if ($basketSum >= 3000) {
    $arResult['SHOW_DELIVERY_TABS'] = true;

    if (
        isset($_GET['DELIVERY'])
        && in_array($_GET['DELIVERY'], [5,8])
    ) {
        $arResult['DELIVERY'] = $_GET['DELIVERY'];
        $cookie = new Cookie("DELIVERY", $arResult['DELIVERY']);
        $cookie->setDomain($_SERVER['HTTP_HOST']);
        Application::getInstance()->getContext()->getResponse()->addCookie($cookie);

        LocalRedirect('/order/');
        die();
    }
    else {
        $arResult['DELIVERY'] = \Bitrix\Main\Application::getInstance()->getContext()->getRequest()->getCookie("DELIVERY");
        if (!$arResult['DELIVERY']) {
            $arResult['DELIVERY'] = 5;
        }
    }
}


$cookie = new Cookie("DELIVERY", $arResult['DELIVERY']);
$cookie->setDomain($_SERVER['HTTP_HOST']);
Application::getInstance()->getContext()->getResponse()->addCookie($cookie);