<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule('catalog');
CModule::IncludeModule("sale");

$id = intval($_REQUEST['id']);
$count = intval($_REQUEST['count']);


$dbBasketItems = CSaleBasket::GetList(
    array(),
    array(
        "FUSER_ID" => CSaleBasket::GetBasketUserID(),
        "LID" => SITE_ID,
        "ORDER_ID" => "NULL",
        "PRODUCT_ID" => $id
    ),
    false,
    false,
    array("ID","PRODUCT_ID","QUANTITY")
);

if($arBasketItems = $dbBasketItems->Fetch()){
    $arFields = array(
        "QUANTITY" => $count
    );
    CSaleBasket::Update($arBasketItems['ID'], $arFields);
}
else
{
	if($id>0)
	{
		ABAdd2BasketByProductID($id, $count);
	}
}