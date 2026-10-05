<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
if(!empty($arResult['USER_NAME']))
{
    $arResult['DISPLAY_NAME'] = $arResult['USER_NAME'];
}
else
{
    $arResult['DISPLAY_NAME'] = $arResult['USER_LOGIN'];
}

global $USER;
global $USER_FIELD_MANAGER;

$arResult["USER"]["UF_BALANCE"] = $USER_FIELD_MANAGER->GetUserFieldValue("USER", "UF_BALANCE", $USER->GetID());
