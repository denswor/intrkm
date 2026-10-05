<?php

CModule::IncludeModule('iblock');

$this->__component->SetResultCacheKeys(array("SECTION_NAME","ALTER_TITLE_SERV"));


// привязываем автосервисы
if( ($arResult['PROPERTIES']['ALLSERVICE']['VALUE'] != 'Y') && !empty($arResult['PROPERTIES']['SERVICE']['VALUE']))
{
    $resShops = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ACTIVE' => 'Y',
            'IBLOCK_ID' => 38,
            'ID' => $arResult['PROPERTIES']['SERVICE']['VALUE']
        )
    );

    while($resShop = $resShops->GetNextElement())
    {
        $arShop = $resShop->GetFields();
        $arShop['PROPERTIES'] = $resShop->GetProperties();

        $arWorkingHours = array();

        if(!empty($arShop['PROPERTIES']['WORKING_HOURS']['VALUE'])) $arWorkingHours[] = $arShop['PROPERTIES']['WORKING_HOURS']['VALUE'];
        if(!empty($arShop['PROPERTIES']['WORKING_HOURS_2']['VALUE'])) $arWorkingHours[] = $arShop['PROPERTIES']['WORKING_HOURS_2']['VALUE'];

        $arShop['WORKING_HOURS'] = implode(', ', $arWorkingHours);

        $arResult['SERVICE'][] = $arShop;
    }
}

// связанные статьи
if(!empty($arResult['PROPERTIES']['RELATED_ARTICLES']['VALUE']) && is_array($arResult['PROPERTIES']['RELATED_ARTICLES']['VALUE']))
{
    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ACTIVE' => 'Y',
            '=ID' => $arResult['PROPERTIES']['RELATED_ARTICLES']['VALUE']
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'NAME', 'DETAIL_PAGE_URL', 'DATE_CREATE', 'PROPERTY_SOURCE')
    );

    while($arRes = $res->GetNext(true,false))
    {
        preg_match("/\d{2}\.\d{2}\.\d{4}/", $arRes['DATE_CREATE'], $match);
        $arRes['DATE_CREATE'] = $match[0];
        $arResult['RELATED'][] = $arRes;
    }
}

// услуги автосервиса
if(!empty($arResult['PROPERTIES']['PRICE']['VALUE']) && is_array($arResult['PROPERTIES']['PRICE']['VALUE']))
{
    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ACTIVE' => 'Y',
            '=ID' => $arResult['PROPERTIES']['PRICE']['VALUE']
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'IBLOCK_SECTION_ID', 'NAME', 'PROPERTY_PRICE', 'PROPERTY_PRICE_INO', 'PROPERTY_PRICE_GAZEL')
    );

    $iblock_sections = array();

    while($arRes = $res->GetNext(true,false))
    {
        if($arRes['IBLOCK_SECTION_ID'] > 0) $iblock_sections[] = $arRes['IBLOCK_SECTION_ID'];
        $arResult['SERVICES'][] = $arRes;
    }

    $arSections = array();

    if(!empty($iblock_sections))
    {
        $resSection = CIBlockSection::GetList(
            array('LEFT_MARGIN' => 'ASC'),
            array(
                'ID' => $iblock_sections
            )
        );

        while($arSection = $resSection->GetNext())
        {
            foreach($arResult['SERVICES'] as $k => $service)
            {
                if($service['IBLOCK_SECTION_ID'] == $arSection['ID'])
                {
                    $arSection['SERVICES'][] = $service;
                    unset($arResult['SERVICES'][$k]);
                }
            }
            $arSections[] = $arSection;
        }

    }

    $arResult['SERVICE_SECTIONS'] = $arSections;


    // крайняя дата изменения
    $res = CIBlockElement::GetList(
        array('timestamp_x' => 'DESC'),
        array(
            'ACTIVE' => 'Y',
            'IBLOCK_ID' => 5
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'TIMESTAMP_X')
    );

    if($arRes = $res->GetNext(true,false))
    {
        $arResult['SERVICES_DATE'] = CIBlockFormatProperties::DateFormat("d.m.Y", MakeTimeStamp($arRes['TIMESTAMP_X'], CSite::GetDateFormat()));
    }
}


