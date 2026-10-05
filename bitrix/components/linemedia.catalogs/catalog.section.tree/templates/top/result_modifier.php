<?php

$settings = $arResult['CATALOG']->GetSettings();

if (!empty($arResult['TREE'])) {
	foreach ($arResult['TREE'] as &$arItem) {
        /*
         * ?????? ???????? ??????????? ??? ??????.
         */
        $image = $arItem['ELEMENT']['UF_IMAGE'];
        
        if (empty($image)) {
            $arItem['PREVIEW_IMAGE'] = '/bitrix/themes/.default/icons/linemedia.catalogs/no_image.png';
            $arItem['NOIMAGE'] = true;
        } else {        	
            // ???????.
        	$width  = 120;
        	$height = 90;
            
            $source_filename = $_SERVER['DOCUMENT_ROOT'] . $image;
            
            $image_name = basename($image);
            
            if (!file_exists($source_filename)) {
	            $arItem['NOIMAGE'] = true;
	            $arItem['PREVIEW_IMAGE'] = '/bitrix/themes/.default/icons/linemedia.catalogs/no_image.png';
            } else {
	            $preview_folder = $settings['settings']['UPLOAD'] . 'preview/' . $width . 'x' . $height;
	            $preview_fullfolder = $_SERVER['DOCUMENT_ROOT'] . $preview_folder;
	            if (!file_exists($preview_fullfolder)) {
	            	mkdir($preview_fullfolder, 0777, true);
	            }
	            
	            $preview_filename = $preview_folder . '/' . $image_name; 
	            $preview_fullfilename = $preview_fullfolder . '/' . $image_name; 
	            CFile::ResizeImageFile($source_filename, $preview_fullfilename, array('width' => $width, 'height' => $height), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
	            
	            $arItem['PREVIEW_IMAGE'] = $preview_filename;
            }
        }
    }
}