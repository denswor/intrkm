<?php

if (!empty($arResult['ITEMS'])) {
    foreach ($arResult['ITEMS'] as &$arItem) {
        /*
         * ????????? ???????? ?????????? ?? ??????.
         */
        $arItem['PREVIEW_IMAGE'] = $image = $arItem['fields']['image']['value'];
        
        if (empty($image)) {
            $arItem['PREVIEW_IMAGE'] = '/bitrix/themes/.default/icons/linemedia.catalogs/no_image.png';
            $arItem['NOIMAGE'] = true;
        } else {
            // ???????.
            $height = 140;
            $width  = 150;
            
            // images linemedia
		    if (strpos($image, 'http') === 0) {
			    $arItem['PREVIEW_IMAGE'] = $image . "?w=$width&h=$height";
		    } else {
		    	$source_filename = $_SERVER['DOCUMENT_ROOT'] . $image;
	            $image_name = basename($image);
	            
	            if (!file_exists($source_filename)) {
		            $arItem['NOIMAGE'] = true;
		            $arItem['PREVIEW_IMAGE'] = '/bitrix/themes/.default/icons/linemedia.catalogs/no_image.png';
	            } else {
		            $preview_folder = dirname($source_filename) . '/preview';
	                if (!file_exists($preview_folder)) {
	                	mkdir($preview_folder, 0777, true);
	                }  
		            
		            $preview_filename = dirname($image) . '/preview/' . $image_name;
		            $preview_fullfilename = $preview_folder . '/' . $image_name; 
		            CFile::ResizeImageFile($source_filename, $preview_fullfilename, array('width' => $width, 'height' => $height), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
		            
		            $arItem['PREVIEW_IMAGE'] = $preview_filename;
	            }
            }
        }
    }
}