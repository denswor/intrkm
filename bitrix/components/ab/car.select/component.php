<?php

if(CModule::IncludeModule('iblock'))
{
    if( intval($arParams['MARKA']) > 0)
    {
        $arResult['MODE'] = 1;

        // загрузка исключительно моделей для аяксовых запросов
        $res = CIBlockElement::GetList(
            array('SORT' => 'ASC', 'NAME' => 'ASC'),
            array(
                'ACTIVE' => 'Y',
                '=IBLOCK_ID' => CARS_IBLOCK,
                '=SECTION_ID' => intval($arParams['MARKA'])
            ),
            false,
            false,
            array('ID', 'IBLOCK_ID', 'NAME')
        );

        while($arRes = $res->GetNext(true,false))
        {
            $arResult['MODEL'][] = $arRes;
        }
    }
    else
    {
        $arResult['MODE'] = 0;

        // тут возвращаем только марки

        $res = CIBlockSection::GetList(
            array('SORT' => 'ASC', 'NAME' => 'ASC'),
            array(
                "ACTIVE" => "Y",
                "DEPTH_LEVEL" => 1,
                'IBLOCK_ID' => CARS_IBLOCK
            )
        );

        while($arRes = $res->GetNext(true,false))
        {
            $arResult['MARKA'][] = $arRes;
        }

        $arResult['TUNING'] = car::getTuningStatus();

    }

}


$this->IncludeComponentTemplate();