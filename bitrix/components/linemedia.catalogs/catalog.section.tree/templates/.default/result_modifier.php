<?php

if (!empty($arResult['TREE'])) {
	foreach ($arResult['TREE'] as &$arItem) {
        /*
         * ?????? ???????? ??????????? ??? ??????.
         */
        $image = $arResult['CATALOG']->getPublicFilePath($arItem['element']['image']);
        
        if (empty($image)) {
            $arItem['element-image'] = '/bitrix/themes/.default/icons/linemedia.catalogs/no_image.png';
            $arItem['nomiage'] = true;
        } else {
            // ???????.
        	$width  = 120;
        	$height = 90;
            
        	// images linemedia
        	if (strpos($image, 'http') === 0) {
        		$arItem['element-image'] = $image . "?w=$width&h=$height";
        	} else {
        		$source_filename = $_SERVER['DOCUMENT_ROOT'] . $image;
	            $image_name = basename($image);
	            
	            if (!file_exists($source_filename)) {
		            $arItem['element-image'] = '/bitrix/themes/.default/icons/linemedia.catalogs/no_image.png';
		            $arItem['nomiage'] = true;
	            } else {
		            $preview_folder = '/upload/linemedia.catalogs/sources/'.$arParams['CATALOG'].'/images/preview/';// . $width . 'x' . $height;
		            $preview_fullfolder = $_SERVER['DOCUMENT_ROOT'] . $preview_folder;
		            
		            if (!file_exists(dirname($preview_fullfolder))) {
		            	mkdir(dirname($preview_fullfolder), 0777, true);
		            }
		            if (!file_exists($preview_fullfolder)) {
		            	mkdir($preview_fullfolder, 0777, true);
		            }
		            
		            $preview_filename = $preview_folder . '/' . $image_name;
		            $preview_fullfilename = $preview_fullfolder . '/' . $image_name;
		            CFile::ResizeImageFile($source_filename, $preview_fullfilename, array('width' => $width, 'height' => $height), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
		            
		            $arItem['element-image'] = $preview_filename;
	            }
        	}
        }
    }
}