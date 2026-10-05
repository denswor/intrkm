<?
\Bitrix\Main\Loader::includeModule('luxar.berezka');

Luxar\Berezka\Basket::checkRealBasket();

$arResult = \Luxar\Berezka\Basket::get();

$arResult['SUM'] = 0;

$linkData = [];

foreach ($arResult['BASKET'] as $k => &$item) {

    $arElement = CIBlockElement::GetList(
        [],
        ['ID' => $item['PRODUCT_ID'], 'ACTIVE' => 'Y'],
        false, false,
        ['ID', 'NAME', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'DETAIL_PAGE_URL', 'PROPERTY_ID']
    )->GetNext();
    if (!$arElement || $item['IS_DEL'] == 'Y') {
        unset($arResult['BASKET'][$k]);
        continue;
    }

    if (empty($arElement['PREVIEW_PICTURE']) && !empty($arElement['DETAIL_PICTURE'])) {
        $arElement['PREVIEW_PICTURE'] = $arElement['DETAIL_PICTURE'];
    }

    $arElement['PREVIEW_PICTURE'] = CFile::GetFileArray($arElement['PREVIEW_PICTURE']);

    $item['PRODUCT'] = $arElement;

    $arResult['SUM']+= $item['PRICE'] * $item['QUANTITY'];

    $linkData[] = $arElement['PROPERTY_ID_VALUE'].'*'.$item['QUANTITY'].'*'.$item['PRICE'];
}

$arResult['ART_LIST'] = implode('~', $linkData);

$arResult['LINK'] = 'https://ectru.ru/data/eatcart?seller=intercom&artlist='.$arResult['ART_LIST'];