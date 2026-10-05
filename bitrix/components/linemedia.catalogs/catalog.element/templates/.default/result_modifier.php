<?php

if ($arResult['ITEM']['fields']['image']['value']) {
    // ???????.
    $height = 300;
    $width  = 300;
    
    $image = $arResult['ITEM']['fields']['image']['value'];
    
    // images linemedia
    if (strpos($image, 'http') === 0) {
	    $arResult['ITEM']['fields']['image']['preview'] = $image . "?w=$width&h=$height";
    } else {
    	$source_filename = $_SERVER['DOCUMENT_ROOT'] . $image;
	    $image_name = basename($image);
		
	    if (file_exists($source_filename)) {
            $preview_folder = dirname($source_filename) . '/preview';
            if (!file_exists($preview_folder)) {
                mkdir($preview_folder, 0777, true);
            }
            $preview_filename = dirname($image) . '/preview/' . $image_name;
            $preview_fullfilename = $preview_folder . '/' . $image_name; 
            CFile::ResizeImageFile($source_filename, $preview_fullfilename, array('width' => $width, 'height' => $height), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
			
            $arResult['ITEM']['fields']['image']['preview'] = $preview_filename;
	    }
    }
} else {
	$arResult['ITEM']['fields']['image']['preview'] = '/bitrix/themes/.default/icons/linemedia.catalogs/no_image_element.jpg';
}

foreach ($arResult['ITEM']['PROPS'] as $key => $field) {
	foreach ($field['values'] as $val_id => $val) {
		foreach ($val as $column_id => $column) {
			
			if ($column['type'] == 'image') {
				
			    /*
			     * ????????? ???????? ??????????? ??? ??????.
			     */
			    $image = $column['value'];
			    if (empty($image)) {
			    	continue;
			    }
			    
		        // ???????.
		        $height = 100;
		        $width  = 100;
		        
		        if (strpos($image, 'http') === 0) {
		        	$arResult['ITEM']['PROPS'][$key]['values'][$val_id][$column_id]['preview'] = $image . "?w=$width&h=$height";
		        } else {
			        $source_filename = $_SERVER['DOCUMENT_ROOT'] . $image;
			        $image_name = basename($image);
			        
			        if (!file_exists($source_filename)) {
			            continue;
			        } else {
			            $preview_folder = dirname($source_filename) . '/preview';
		                if (!file_exists($preview_folder)) {
		                    mkdir($preview_folder, 0777, true);
		                }
			            
			            $preview_filename = dirname($image) . '/preview/' . $image_name;
			            $preview_fullfilename = $preview_folder . '/' . $image_name; 
			            CFile::ResizeImageFile($source_filename, $preview_fullfilename, array('width' => $width, 'height' => $height), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
			            
			            $arResult['ITEM']['PROPS'][$key]['values'][$val_id][$column_id]['preview'] = $preview_filename;
			        }
		        }
			}
		}
	}
}