<? include(dirname(__FILE__) . '/header.php'); IncludeTemplateLangFile(__FILE__);?>

<table class="tecdoc brands">
	<tbody>
	    <tr>
	        <td>
	        <?
	        
	        $letters_in_column = count($arResult['BRANDS']) / $arParams['COLUMNS_COUNT'];
	        $letters_in_column = round($letters_in_column);
	        
	        $letters = 0;
	        $out = '';
	        foreach($arResult['BRANDS'] AS $letter => $brands)
	        {
		        
		        if(count($brands) < 1)
		        	continue;
		        
		        $out .= '<h2 class="letter">' . $letter . '</h2>';
		        
		        $out .= '<ul>';
		        foreach($brands AS $brand)
		        {
		        	
		        	if($arResult['EDIT_MODE'] == false AND $brand['hidden'] == 'Y')
		        		continue;
		        	
		        	if($brand['hidden'] == 'Y')
		        		$out .= '<li class="hidden">';
			        else
			        	$out .= '<li>';
			        
			        /*
			        * Режим правки
			        */
			        if($arResult['EDIT_MODE'])
			        {
				        $out .= '<input type="checkbox" name="' . $arResult['type'] . '[' . htmlspecialchars($brand['manuId']) . ']" value="Y" ' . ($brand['hidden'] != 'Y' ? 'checked':'') . ' />';
				        $out .= '<a href="javascript:;" class="tecdoc-item-edit" data-id="' . htmlspecialchars($brand['manuId']) . '" data-mod-id="' . $brand['lm_mod_id'] . '"><img src="' . $this->GetFolder() . '/images/edit.png" alt=""/></a>';
				        
				        if($brand['lm_mod_id'])
					$out .=  '<a href="javascript:;" class="tecdoc-item-deletet" data-mod-id="' . $brand['lm_mod_id'] . '"><img src="' . $this->GetFolder() . '/images/delete.png" alt=""/></a>';
			        }
			        
			        /*
			        * Может есть лого?
			        */
			        $logo_filename = '/upload/linemedia.auto/images/logo/' . strtolower($brand['manuName']) . '.png';
			        if(!file_exists($_SERVER['DOCUMENT_ROOT'] . $logo_filename))
			        {
				        $out .= '<div class="car-logo ' . htmlspecialchars(strtolower($brand['manuName'])) . '"></div>';
			        } else {
			        	$out .= '<div class="car-logo ' . htmlspecialchars(strtolower($brand['manuName'])) . ' selflogo" style="background-image:url(' . htmlspecialchars($logo_filename) . ')"></div>';
			        }

				    $out .= '<a class="m_select" href="' . $arParams['SEF_FOLDER'] . htmlspecialchars($brand['manuId']) . '/"> ' . htmlspecialchars($brand['manuName']) . '</a>';
			        
			        $out .= '</li>';
		        }
		        $out .= '</ul>';
		        
		        
		        
		        if($letters % $letters_in_column == 0 && $letters > 0)
		        	$out .= '</td><td>';
		        
		        $letters ++;
	        }
	        
	        echo $out;
	        ?>
	        
	        </td>
	    </tr>
	</tbody>
</table>



<? include(dirname(__FILE__) . '/footer.php'); ?>