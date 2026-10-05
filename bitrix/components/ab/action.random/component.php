<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

CModule::IncludeModule('iblock');

// список ИД Магазинов в городе
$resShops = CIBlockElement::GetList(
    array('SORT' => 'ASC'),
    array(
        'ACTIVE' => 'Y',
        'IBLOCK_ID' => 8,
        'PROPERTY_CITY' => $arParams['CITY']
    ),
    false,
    false,
    array('ID', 'IBLOCK_ID')
);

$shopsID = array();

while($arShop = $resShops->GetNext(true,false))
{
    $shopsID[] = $arShop['ID'];
}
if(InGroup(UG_OPT)){
    $iblockactions = 45;
}else{
    $iblockactions = 35;
}
$res = CIBlockElement::GetList(
    array('SORT' => 'ASC'),
    array(
        'ACTIVE' => 'Y',
        'IBLOCK_ID' => $iblockactions,
        '>DATE_ACTIVE_TO' => date('d.m.Y'),

        array(
            'LOGIC' => 'OR',
            array('PROPERTY_ALLSHOPS_VALUE' => 'Y'),
            array('PROPERTY_SHOPS' => $shopsID)
        )
    ),
    false,
    false,
    array('ID', 'IBLOCK_ID', 'NAME', 'DETAIL_PICTURE', 'DETAIL_PAGE_URL')
);

while($arRes = $res->GetNext(true,false))
{
    if($arRes['DETAIL_PICTURE']>0) $arRes['DETAIL_PICTURE'] = CFile::GetFileArray($arRes['DETAIL_PICTURE']);
    $arResult['ACTIONS'][] = $arRes;
}

/*$arResult['ACTION_SELECTED'] = $arResult['ACTIONS'][rand(0, count($arResult['ACTIONS'])-1 )];
$arResult['ACTION_SELECTED_SECOND'] = $arResult['ACTIONS'][rand(0, count($arResult['ACTIONS'])-1 )];*/

//Две случайные акции
$rand_keys = array_rand($arResult['ACTIONS'], 2);

$arResult['ACTION_SELECTED'] = $arResult['ACTIONS'][$rand_keys[0]];
$arResult['ACTION_SELECTED_SECOND'] = $arResult['ACTIONS'][$rand_keys[1]];

//echo "<pre>";print_r($arResult);echo "</pre>";

$this->IncludeComponentTemplate();
