<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

global $USER;
global $USER_FIELD_MANAGER;

$arResult["USER"]["UF_BALANCE"] = $USER_FIELD_MANAGER->GetUserFieldValue("USER", "UF_BALANCE", $USER->GetID());
$arResult["USER"]["UF_CREDIT"] = $USER_FIELD_MANAGER->GetUserFieldValue("USER", "UF_CREDIT", $USER->GetID());

$arResult["USER"]["UF_BALANCE"] = number_format($arResult["USER"]["UF_BALANCE"], 2, '.', '');
$arResult["USER"]["UF_CREDIT"] = number_format($arResult["USER"]["UF_CREDIT"], 2, '.', '');

$arBasket = GetBasketList();
$arResult["TOTAL_PRICE"] = 0;
foreach($arBasket as $arBasketItem) 
{
	$arResult["TOTAL_PRICE"] += $arBasketItem["PRICE"] * $arBasketItem["QUANTITY"];
}
$arResult["TOTAL_PRICE"] = number_format($arResult["TOTAL_PRICE"], 2, '.', '');

