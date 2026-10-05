<?php

CModule::IncludeModule('iblock');
CModule::IncludeModule('catalog');

$this->__component->SetResultCacheKeys(array("SECTION_NAME"));

$arWorkingHours = array();
if(!empty($arResult['PROPERTIES']['WORKING_HOURS']['VALUE'])) $arWorkingHours[] = $arResult['PROPERTIES']['WORKING_HOURS']['VALUE'];
if(!empty($arResult['PROPERTIES']['WORKING_HOURS_2']['VALUE'])) $arWorkingHours[] = $arResult['PROPERTIES']['WORKING_HOURS_2']['VALUE'];
$arResult['WORKING_HOURS'] = implode(', ', $arWorkingHours);


if($arResult['PROPERTIES']['CITY']['VALUE'] > 0)
{
    $resCity = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ID' => $arResult['PROPERTIES']['CITY']['VALUE']
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'NAME', 'PROPERTY_NAME2')
    );

    $arResult['CITY'] = $resCity->Fetch();

    $arResult['BALLOON_CONTENT'] = "г. {$arResult['CITY']['NAME']}";
    if(!empty($arResult['PROPERTIES']['ADDRESS']['VALUE'])) $arResult['BALLOON_CONTENT'] .= ", {$arResult['PROPERTIES']['ADDRESS']['VALUE']}<br>";
    if(!empty($arResult['WORKING_HOURS'])) $arResult['BALLOON_CONTENT'] .= "{$arResult['WORKING_HOURS']}<br>";
    $arResult['BALLOON_CONTENT'] .= "<a href='{$arResult['DETAIL_PAGE_URL']}'>подробнее о магазине</a>";

	// связанные услуги
	if(!empty($arResult['PROPERTIES']['SERVICES']['VALUE']))
	{
		$res = CIBlockElement::GetList(
			array("SORT" => "ASC"),
			array("=ID" => $arResult['PROPERTIES']['SERVICES']['VALUE'], "IBLOCK_ID" => $arResult['PROPERTIES']['SERVICES']['LINK_IBLOCK_ID']),
			false,
			false,
			array('ID', 'IBLOCK_ID', 'PREVIEW_PICTURE', 'NAME', 'PROPERTY_ARTICLE')
		);
	
		while($arRes = $res->GetNext(true,false))
		{
			$arRes['PREVIEW_PICTURE'] = CFile::GetFileArray($arRes['PREVIEW_PICTURE']);
	
			if($arRes['PROPERTY_ARTICLE_VALUE'] > 0)
			{
				$resArticle = CIBlockElement::GetByID($arRes['PROPERTY_ARTICLE_VALUE']);
				$arArticle = $resArticle->GetNext();
				$arRes['ARTICLE_LINK'] = $arArticle['DETAIL_PAGE_URL'];
			}
	
			$arResult['SERVICES'][] = $arRes;
		}
	}

    // есть ли другие магазины в городе
   /* $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ACTIVE' => 'Y',
            'IBLOCK_ID' => 8,
            'PROPERTY_CITY' => $arResult['PROPERTIES']['CITY']['VALUE'],
            'PROPERTY_IS_OFFICE' => false
        )
    );	

    while($shop = $res->GetNextElement(true,false))
    {		
        $shopInfo = array();
        $shopInfo = $shop->GetFields();

        if($shopInfo['ID'] == $arResult['ID']) continue;

        $shopInfo['PROPERTIES'] = $shop->GetProperties();

        if($shopInfo['DETAIL_PICTURE'] > 0)
        {
             $arItem['DETAIL_PICTURE'] = CFile::ResizeImageGet(
				$arItem['DETAIL_PICTURE']['ID'],
				array('width'=>207, 'height'=>187)
			);
        }

        $arWorkingHours = array();

        if(!empty($shopInfo['PROPERTIES']['WORKING_HOURS']['VALUE'])) $arWorkingHours[] = $shopInfo['PROPERTIES']['WORKING_HOURS']['VALUE'];
        if(!empty($shopInfo['PROPERTIES']['WORKING_HOURS_2']['VALUE'])) $arWorkingHours[] = $shopInfo['PROPERTIES']['WORKING_HOURS_2']['VALUE'];

        $shopInfo['WORKING_HOURS'] = implode(', ', $arWorkingHours);

        $shopInfo['BALLOON_CONTENT'] = "г. {$arResult['CITY']['NAME']}";
        if(!empty($shopInfo['PROPERTIES']['ADDRESS']['VALUE'])) $shopInfo['BALLOON_CONTENT'] .= ", {$shopInfo['PROPERTIES']['ADDRESS']['VALUE']}<br>";
        if(!empty($shopInfo['WORKING_HOURS'])) $shopInfo['BALLOON_CONTENT'] .= "{$shopInfo['WORKING_HOURS']}<br>";
        $shopInfo['BALLOON_CONTENT'] .= "<a href='{$shopInfo['DETAIL_PAGE_URL']}'>подробнее о магазине</a>";

        // есть ли акции в магазине
        $shopInfo['HAS_ACTIONS'] = 0 < CIBlockElement::GetList(
            array('ACTIVE_FROM' => 'ASC'),
            array(
                'ACTIVE' => 'Y',
                'IBLOCK_ID' => 35,
                '>DATE_ACTIVE_TO' => date('d.m.Y'),
                array(
                    'LOGIC' => 'OR',
                    array('PROPERTY_ALLSHOPS_VALUE' => 'Y'),
                    array('PROPERTY_SHOPS' => $shopInfo['ID'])
                )
            ),
            array()
        );


        $arResult['CITY_SHOPS'][] = $shopInfo;
    }*/
}