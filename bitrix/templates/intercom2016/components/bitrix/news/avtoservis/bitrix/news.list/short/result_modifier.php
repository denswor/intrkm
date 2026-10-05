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
				array('width'=>247, 'height'=>155)
			);
        }

        $arWorkingHours = array();

		if(!empty($arItem['PROPERTIES']['WORKING_HOURS']['VALUE'])) $arWorkingHours[] = $arItem['PROPERTIES']['WORKING_HOURS']['VALUE'];
		if(!empty($arItem['PROPERTIES']['WORKING_HOURS_2']['VALUE'])) $arWorkingHours[] = $arItem['PROPERTIES']['WORKING_HOURS_2']['VALUE'];
		if(!empty($arItem['PROPERTIES']['WORKING_HOURS_3']['VALUE'])) $arWorkingHours[] = $arItem['PROPERTIES']['WORKING_HOURS_3']['VALUE'];
		$arResult['ITEMS'][$k]['WORKING_HOURS'] = $arWorkingHours;
    }
}