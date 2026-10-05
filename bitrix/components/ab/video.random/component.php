<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

CModule::IncludeModule('iblock');
$video_iblock = 43;

$res = CIBlockElement::GetList(
    Array("RAND" => "ASC"),
    array(
        'ACTIVE' => 'Y',
        'IBLOCK_ID' => $video_iblock,
        "PROPERTY_SHOW_IN_HEADER" => 'Y'
//        '>DATE_ACTIVE_TO' => date('d.m.Y'),
    ),
    false,
    false,
    array('ID', 'IBLOCK_ID', 'NAME', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'DETAIL_PAGE_URL', 'PROPERTY_VIDEO_LINK', 'PROPERTY_SHOW_IN_HEADER')
);

//while($arRes = $res->GetNext(true,false))
//{
//    if($arRes['PREVIEW_PICTURE']>0) $arRes['PREVIEW_PICTURE'] = CFile::GetFileArray($arRes['PREVIEW_PICTURE']);
//    $arResult['ACTIONS'][] = $arRes;
//}

////Две случайные акции
//$rand_keys = array_rand($arResult['ACTIONS'], 2);
//
//$arResult['ACTION_SELECTED'] = $arResult['ACTIONS'][$rand_keys[0]];

$video = $res->GetNext(true,false);

if($video['DETAIL_PICTURE'] > 0) {
    $video['PICTURE'] = CFile::GetFileArray($video['DETAIL_PICTURE']);
}
elseif($video['PREVIEW_PICTURE'] > 0) {
    $video['PICTURE'] = CFile::GetFileArray($video['PREVIEW_PICTURE']);
}

$arResult['VIDEO'] = $video;

$this->IncludeComponentTemplate();
