<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

if ($this->StartResultCache(false))
{

    CModule::IncludeModule('sale');

    if($arParams['CITY'] > 0)
    {
        $arCity = CSaleLocation::GetByID($arParams['CITY'], 'ru');
        if(is_array($arCity)) $arResult['CITY'] = $arCity['CITY_NAME'];
    }

    $this->IncludeComponentTemplate();
}
