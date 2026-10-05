<?php

CModule::IncludeModule('iblock');
CModule::IncludeModule('catalog');

$this->__component->SetResultCacheKeys(array("SECTION_NAME"));

// получение инфы о разделе
if((int)$arResult['IBLOCK_SECTION_ID']>0)
{
    $resSection = CIBlockSection::GetByID($arResult['IBLOCK_SECTION_ID']);
    if($arSection = $resSection->GetNext(true, false)) {
        $arResult['SECTION'] = $arSection;

        $arResult['SECTION_NAME'] = $arSection['NAME'];
        $arResult['SECTION_URL'] = $arSection['SECTION_PAGE_URL'];
    }

}

// алгоритм показа картинки
// 1. превью статьи
// 2. детальная картинка статьи

if((int)$arResult['DETAIL_PICTURE']['ID'] > 0)
{
    $arResult['DETAIL_PICTURE'] = ABResizeImageGet($arResult['DETAIL_PICTURE']['ID'], array('width'=>200, 'height'=>170) );
}
elseif((int)$arResult['PREVIEW_PICTURE']['ID'] > 0)
{
    $arResult['DETAIL_PICTURE'] = ABResizeImageGet($arResult['PREVIEW_PICTURE']['ID'], array('width'=>200, 'height'=>170) );
}
/*elseif((int)$arResult['SECTION']['PICTURE'] > 0)
{
    $arResult['DETAIL_PICTURE'] = ABResizeImageGet($arResult['SECTION']['PICTURE'], array('width'=>200, 'height'=>170) );
}
else
{
    $arResult['DETAIL_PICTURE'] = GetDefaultPicture();
}*/

// связанные статьи
if(!empty($arResult['PROPERTIES']['RELATED']['VALUE']) && is_array($arResult['PROPERTIES']['RELATED']['VALUE']))
{
    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ACTIVE' => 'Y',
            '=ID' => $arResult['PROPERTIES']['RELATED']['VALUE']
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

// связанные разделы магазина
if(!empty($arResult['PROPERTIES']['RELATED_SHOP_SECTION']['VALUE']) && is_array($arResult['PROPERTIES']['RELATED_SHOP_SECTION']['VALUE']))
{
    $res = CIBlockSection::GetList(
        array("SORT" => "ASC"),
        array("=ID" => $arResult['PROPERTIES']['RELATED_SHOP_SECTION']['VALUE'])
    );

    while($arRes = $res->GetNext(true,false))
    {
        $arResult['RELATED_SHOP_SECTION'][] = $arRes;
    }

}

//print "<pre>".print_r($arResult['PROPERTIES']['RELATED_PRODUCTS'],1)."</pre>";

// связанные товары магазина
if(!empty($arResult['PROPERTIES']['RELATED_PRODUCTS']['VALUE']) && is_array($arResult['PROPERTIES']['RELATED_PRODUCTS']['VALUE']))
{
    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ACTIVE' => 'Y',
            '=ID' => $arResult['PROPERTIES']['RELATED_PRODUCTS']['VALUE']
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'NAME', 'DETAIL_PAGE_URL', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'CATALOG_QUANTITY')
    );

    while($arRes = $res->GetNext(true,false))
    {

        if((int)$arRes['PREVIEW_PICTURE'] > 0)
        {
            $arRes['PREVIEW_PICTURE'] = ABResizeImageGet($arRes['PREVIEW_PICTURE'], array('width' => 70, 'height'=>103));
        }
        elseif((int)$arRes['DETAIL_PICTURE'] > 0)
        {
            $arRes['PREVIEW_PICTURE'] = ABResizeImageGet($arRes['DETAIL_PICTURE'], array('width' => 70, 'height'=>103));
        }
        else
        {
            $arRes['PREVIEW_PICTURE'] = GetDefaultPicture();
        }


        $arRes['PRICE'] = CPrice::GetBasePrice($arRes['ID']);
        $arResult['RELATED_PRODUCTS'][] = $arRes;
    }
}

// связанные услуги автосервиса
if(!empty($arResult['PROPERTIES']['RELATED_SERVICE']['VALUE']) && is_array($arResult['PROPERTIES']['RELATED_SERVICE']['VALUE']))
{
    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ACTIVE' => 'Y',
            '=ID' => $arResult['PROPERTIES']['RELATED_SERVICE']['VALUE']
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'NAME', 'DETAIL_PAGE_URL', 'PROPERTY_PRICE')
    );

    while($arRes = $res->GetNext(true,false))
    {
        $arResult['RELATED_SERVICE'][] = $arRes;
    }
}



