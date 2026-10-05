<?php

$gross_price = 0;
$cnt = 0;
$cnt_delayed = 0;

foreach($arResult['ITEMS'] as $arItem)
{
    if($arItem['DELAY'] != 'Y' && $arItem['CAN_BUY'] == 'Y')
    {
        $gross_price = $gross_price + (int)$arItem['PRICE'] * (int)$arItem['QUANTITY'];
        $cnt = $cnt + (int)$arItem['QUANTITY'];
        $arResult['CURRENCY'] = $arItem['CURRENCY'];
    }

    if($arItem['DELAY'] == 'Y' && $arItem['CAN_BUY'] == 'Y')
    {
        $cnt_delayed = $cnt_delayed + (int)$arItem['QUANTITY'];
    }
}

$arResult['GROSS_PRICE'] = $gross_price;
$arResult['CNT'] = $cnt;
$arResult['CNT_DELAYED'] = $cnt_delayed;