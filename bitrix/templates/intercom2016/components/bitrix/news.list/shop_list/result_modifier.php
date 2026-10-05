<?php

if(CModule::IncludeModule('iblock'))
{
    foreach($arResult['ITEMS'] as $k => &$arItem)
    {
        // алгоритм показа картинки
        // 1. превью статьи
        // 2. детальная картинка статьи
        // 3. картинка раздела
        // 4. дефолтная
        if((int)$arItem['DETAIL_PICTURE']['ID'] > 0)
        {
            $arItem['DETAIL_PICTURE'] = CFile::ResizeImageGet(
				$arItem['DETAIL_PICTURE']['ID'],
				array('width'=>207, 'height'=>187)
			);
        }
		else
			$arItem['DETAIL_PICTURE']['src'] = '/bitrix/templates/intercom2016/components/bitrix/catalog.section/block/images/no_photo.png';

        $arWorkingHours = array();

		if(!empty($arItem['PROPERTIES']['WORKING_HOURS']['VALUE'])) $arWorkingHours[] = $arItem['PROPERTIES']['WORKING_HOURS']['VALUE'];
		if(!empty($arItem['PROPERTIES']['WORKING_HOURS_2']['VALUE'])) $arWorkingHours[] = $arItem['PROPERTIES']['WORKING_HOURS_2']['VALUE'];
		if(!empty($arItem['PROPERTIES']['WORKING_HOURS_3']['VALUE'])) $arWorkingHours[] = $arItem['PROPERTIES']['WORKING_HOURS_3']['VALUE'];

		//$arResult['ITEMS'][$k]['WORKING_HOURS'] = implode(', ', $arWorkingHours);
		$arResult['ITEMS'][$k]['WORKING_HOURS_1'] = $arWorkingHours[0];
		$arResult['ITEMS'][$k]['WORKING_HOURS_2'] = $arWorkingHours[1];
		$arResult['ITEMS'][$k]['WORKING_HOURS_3'] = $arWorkingHours[2];

        // есть ли акции в магазине
        $arResult['ITEMS'][$k]['HAS_ACTIONS'] = 0 < CIBlockElement::GetList(
            array('ACTIVE_FROM' => 'ASC'),
            array(
                'ACTIVE' => 'Y',
                'IBLOCK_ID' => 35,
                '>DATE_ACTIVE_TO' => date('d.m.Y'),

                array(
                    'LOGIC' => 'OR',
                    array('PROPERTY_ALLSHOPS_VALUE' => 'Y'),
                    array('PROPERTY_SHOPS' => $arItem['ID'])
                )
            ),
            array()
        );

    }


}