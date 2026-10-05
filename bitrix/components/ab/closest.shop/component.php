<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

if ($this->StartResultCache(false))
{
    $shop_id = $GLOBALS['USER_SHOP_ID'];

    if($shop_id > 0)
    {
        if(CModule::IncludeModule("iblock"))
        {
            $res = CIBlockElement::GetList(
                array('SORT' => 'ASC'),
                array(
                    'ID' => $shop_id
                )
            );

            if($rsRes = $res->GetNextElement())
            {
                $arResult['SHOP'] = $rsRes->GetFields();
                $arResult['SHOP']['PROPERTIES'] = $rsRes->GetProperties();

                if($arResult['SHOP']['PREVIEW_PICTURE'] > 0) $arResult['SHOP']['PREVIEW_PICTURE'] = CFile::GetFileArray($arResult['SHOP']['PREVIEW_PICTURE']);
                if($arResult['SHOP']['DETAIL_PICTURE'] > 0) $arResult['SHOP']['DETAIL_PICTURE'] = CFile::GetFileArray($arResult['SHOP']['DETAIL_PICTURE']);

                if((int)$arResult['SHOP']['PROPERTIES']['CITY']['VALUE'] > 0)
                {
                    $resCity = CIBlockElement::GetByID($arResult['SHOP']['PROPERTIES']['CITY']['VALUE']);
                    $arResult['CITY'] = $resCity->GetNext();
                }
            }

        }
    }

    $this->IncludeComponentTemplate();
}
