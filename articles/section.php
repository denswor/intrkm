<?php

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule('iblock');

$section_id = intval($_GET['SECTION_ID']);

if($section_id > 0)
{
    $res = CIBlockSection::GetList(
        array('ID' => 'ASC'),
        array(
            'IBLOCK_ID' => 11,
            'UF_OLD_ID' => $section_id
        )
    );

    if($arRes = $res->GetNext())
    {
        header("HTTP/1.1 301 Moved Permanently");
        header("Location: " .$arRes['SECTION_PAGE_URL'] );
        return;
    }

}

// ------------------------------------------------------

$element_id = intval($_GET['ELEMENT_ID']);

if($element_id > 0)
{
    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'IBLOCK_ID' => 11,
            '=PROPERTY_OLD_ID' => $element_id
        ),
        false,
        false,
        array( 'ID', 'IBLOCK_ID', 'DETAIL_PAGE_URL' )
    );

    while($arRes = $res->GetNext(true,false))
    {
        header("HTTP/1.1 301 Moved Permanently");
        header("Location: " .$arRes['DETAIL_PAGE_URL'] );
        return;
    }
}


header("HTTP/1.1 301 Moved Permanently");
header("Location: /info/articles/" );
