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

}