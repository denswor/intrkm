<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

$cache_id = 'AB_BANNER.LIST' . $APPLICATION->GetCurDir();

if ($this->StartResultCache(false, $cache_id))
{
    if(CModule::IncludeModule("iblock"))
    {
        $resIBLOCK = CIBlock::GetByID($arParams['IBLOCK_ID']);
        $arIBLOCK = $resIBLOCK->GetNext();

        $dir = $APPLICATION->GetCurDir();

        $arDirTmp = explode('/', $dir);

        $i = 1;
        foreach($arDirTmp as $value)
        {
            if(!empty($value))
            {
                $arDir[$i] = $value;
                $i++;
            }
        }

        $section_id = GetSectionByPath(1, $arDir, '');

        $res = CIBlockElement::GetList(
            array('SORT' => 'ASC'),
            array(
                'ACTIVE' => 'Y',
                'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                'SECTION_ID' => $section_id
            ),
            false,
            false,
            array('ID', 'NAME', 'PREVIEW_TEXT', 'PREVIEW_PICTURE', 'PROPERTY_HREF', 'PROPERTY_TYPE', 'DETAIL_PAGE_URL', 'PROPERTY_SWF', 'PROPERTY_SWF_WIDTH', 'PROPERTY_SWF_HEIGHT')
        );

        while($arRes = $res->GetNext())
        {
            if($arRes['PREVIEW_PICTURE'] > 0) $arRes['PREVIEW_PICTURE'] = CFile::GetFileArray($arRes['PREVIEW_PICTURE']);

            if($arRes['PROPERTY_SWF_VALUE'] > 0)
            {
                $arRes['SWF'] = CFile::GetFileArray($arRes['PROPERTY_SWF_VALUE']);
                $arRes['WIDTH'] = $arRes['PROPERTY_SWF_WIDTH_VALUE'];
                $arRes['HEIGHT'] = $arRes['PROPERTY_SWF_HEIGHT_VALUE'];
            }

            $arRes['EDIT_LINK'] = '/bitrix/admin/iblock_element_edit.php?type='.$arIBLOCK['IBLOCK_TYPE_ID'].'&lang=ru&IBLOCK_ID='.$arParams['IBLOCK_ID'].'&ID='.$arRes['ID'].'&filter_section=0&bxpublic=Y&from_module=iblock&return_url='.urlencode($APPLICATION->GetCurUri());
            $arRes['DELETE_LINK'] = '/bitrix/admin/iblock_list_admin.php?IBLOCK_ID=15&type='.$arIBLOCK['IBLOCK_TYPE_ID'].'&lang=ru&action=delete&ID=E'.$arRes['ID'].'&return_url='.urlencode($APPLICATION->GetCurUri());

            $arResult['ITEMS'][] = $arRes;
        }

    }


    $this->IncludeComponentTemplate();
}

function GetSectionByPath($i, $arDir, $parentID)
{
    if(empty($arDir[$i])) return $parentID;

    $res = CIBlockSection::GetList(
        array(),
        array(
            'GLOBAL_ACTIVE' => 'Y',
            'DEPTH_LEVEL' => $i,
            'SECTION_ID' => $parentID,
            'IBLOCK_ID' => $arParams['IBLOCK_ID'],
            'NAME' => $arDir[$i]
        )
    );

    if($arRes = $res->GetNext())
    {
        $parentID = GetSectionByPath(++$i, $arDir, $arRes['ID']);
    }

    return $parentID;
}