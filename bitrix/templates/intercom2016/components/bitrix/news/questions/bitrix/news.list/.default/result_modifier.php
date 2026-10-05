<?php

if(CModule::IncludeModule('iblock'))
{
    foreach($arResult['ITEMS'] as $k => $arItem)
    {
        // получение инфы о разделе
        if((int)$arItem['IBLOCK_SECTION_ID']>0)
        {
            $resSection = CIBlockSection::GetByID($arItem['IBLOCK_SECTION_ID']);
            if($arSection = $resSection->Fetch()) $arResult['ITEMS'][$k]['SECTION'] = $arSection;
        }

    }
}