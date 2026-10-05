<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

CModule::IncludeModule("iblock");
CModule::IncludeModule("sale");

if ($this->StartResultCache(false))
{
    $arResult = array();

    // получаем содержимое корзины
    $dbBasketItems = CSaleBasket::GetList(
        array(
                "NAME" => "ASC",
                "ID" => "ASC"
            ),
        array(
                "FUSER_ID" => CSaleBasket::GetBasketUserID(),
                "LID" => SITE_ID,
                "ORDER_ID" => "NULL"
            ),
        false,
        false,
        array("ID", "CALLBACK_FUNC", "MODULE",
              "PRODUCT_ID", "QUANTITY", "DELAY",
              "CAN_BUY", "PRICE", "WEIGHT")
    );

    $weight = 0;
    $i = 0;
    while($arItems = $dbBasketItems->Fetch())
    {
        $rsEl = CIBlockElement::GetByID($arItems['PRODUCT_ID']);
        $arEl = $rsEl->GetNext();

        $arResult["BASKET"][$i] = $arItems;
        $arResult["BASKET"][$i]['PRODUCT_NAME'] = $arEl['NAME'];
        $arResult["BASKET"][$i]['WEIGHT'] = $arItems['WEIGHT']/1000;
        $weight += $arItems['WEIGHT']*$arItems['QUANTITY'];
        $i++;
    }
    $arResult['WEIGHT'] = $weight/1000;

    if(empty($arResult["BASKET"][0])) $result_weight = 1.8;
    else $result_weight = $arResult['WEIGHT'];

    // получаем название города
    $rsCity = CSaleLocation::GetList(false, array("ID" => $_SESSION["USER_CITY_ID"], "LID" => "ru"));
    if($arCity = $rsCity->GetNext())
    {
        $arResult['CITY_NAME'] = $arCity['CITY_NAME'];
        $handlers = ab_edost::edost_calc($arCity['CITY_NAME'], $result_weight, $err, $status);
        $GLOBALS['handlers'] = $handlers;
        // формируем способы доставки и их стоимость
        $i = 0;
        foreach($handlers as $delivery)
        {
            $arResult['ITEMS'][$i]['NAME'] = $delivery['NAME'];
            $arResult['ITEMS'][$i]['PRICE'] = $delivery['PRICE_STR'];
            $arResult['ITEMS'][$i]['TIME'] = $delivery['TIME'];
            $arResult['ITEMS'][$i]['GET_METHOD'] = $delivery['GET_METHOD'];
            $i++;
        }
    }

    if(!empty($arResult['ITEMS'][0]))
    {
        $this->IncludeComponentTemplate();
    }
}
