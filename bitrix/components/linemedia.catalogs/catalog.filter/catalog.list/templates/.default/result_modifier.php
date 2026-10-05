<?php

$settings = $arResult['CATALOG']->GetSettings();

if (!empty($arResult['ITEMS'])) {
    foreach ($arResult['ITEMS'] as &$arItem) {
        /*
         * ????????? ???????? ??????????? ??? ??????.
         */
        $image = $arItem[$arParams['IMAGE']];
        
        if (empty($image)) {
            $arItem['PREVIEW_IMAGE'] = '/bitrix/themes/.default/icons/linemedia.catalogs/no_image.png';
        } else {
            $preview     = $settings['settings']['UPLOAD'].md5($image).'.'.pathinfo($image, PATHINFO_EXTENSION);
            $destination = $_SERVER['DOCUMENT_ROOT'].$preview;
             
            CFile::ResizeImageFile($_SERVER['DOCUMENT_ROOT'].$image, $destination, array('width' => 75, 'height' => 75));
            
            $arItem['PREVIEW_IMAGE'] = $preview;
        }
    }
}