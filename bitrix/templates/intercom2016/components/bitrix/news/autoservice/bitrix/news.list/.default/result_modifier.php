<?php

if(CModule::IncludeModule('iblock'))
{
    foreach($arResult['ITEMS'] as $k => $arItem)
    {
        if((int)$arItem['PREVIEW_PICTURE']['ID'] > 0)
        {
            $arResult['ITEMS'][$k]['PREVIEW_PICTURE'] = ABResizeImageGet($arResult['ITEMS'][$k]['PREVIEW_PICTURE']['ID'], array('width'=>110/*, 'height'=>98*/) );
        }
        else
        {
            $arResult['ITEMS'][$k]['PREVIEW_PICTURE'] = GetDefaultPicture();
        }

    }


}