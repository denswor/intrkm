<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if (in_array($arResult['PAGE'], array('index', 'list'))) { ?>
	
	<?	// Применимость.
	    $APPLICATION->IncludeComponent("linemedia.catalogs:catalog.appliance", "", array(
	        'CATALOG' 	  => $arResult['VARIABLES']['CODE'],
	        'FILTER_NAME' => 'F',
	    ), $component);
    ?>
    
    <?	// Дерево разделов каталога.
	    $APPLICATION->IncludeComponent("linemedia.catalogs:catalog.section.tree", "", array(
			'CATALOG' 	      => $arResult['VARIABLES']['CODE'],
			'ELEMENT_URL' 	  => $arParams['SEF_FOLDER'] . $arResult['VARIABLES']['CODE'] . '/view/#ELEMENT_ID#/',
			'SECTION_URL' 	  => $arParams['SEF_FOLDER'] . $arResult['VARIABLES']['CODE'] . '/section/#SECTION_ID#/',
			'SECTION_ID'  	  => $arResult['VARIABLES']['SECTION_ID'],
	    	'DEPTH'			  => 1,
	    	'FILTER_NAME'	  => 'F',
	    	'START_CURRENT'	  => 'Y',
	    	'INCLUDE_ELEMENT' => 'Y',
	    	'SHOW_NON_EMPTY'  => 'Y',
	    	'ADD_NAV_CHAIN'	  => 'Y',
	    ), $component);
    ?>
    
    <?	// Фильтр каталога.
	    $APPLICATION->IncludeComponent("linemedia.catalogs:catalog.filter", "", array(
			'CATALOG' 		=> $arResult['VARIABLES']['CODE'],
	    	'FILTER_NAME' 	=> 'F',
	    	'SECTION_ID'	=> $arResult['VARIABLES']['SECTION_ID'],
	    	'FIELDS'  		=> array(),
	    	'GLOBAL_FILTER' => 'Y',
	    ), $component);
    ?>
    
    <?	// Список элемнетов каталога.
	    $APPLICATION->IncludeComponent("linemedia.catalogs:catalog.list", "", array(
	        'CATALOG' => $arResult['VARIABLES']['CODE'],
	        'ELEMENT_URL' => $arParams['SEF_FOLDER'] . $arResult['VARIABLES']['CODE'] . '/view/#ELEMENT_ID#/',
	        'SECTION_URL' => $arParams['SEF_FOLDER'] . $arResult['VARIABLES']['CODE'] . '/section/#SECTION_ID#/',
	        'SECTION_ID'  => $arResult['VARIABLES']['SECTION_ID'],
	        'FILTER_NAME' => 'F',
	    	'COUNT'		  => $arParams['ELEMENTS_COUNT'],
	    ), $component);
    ?>
    
<? } elseif (in_array($arResult['PAGE'], array('short-element', 'long-element'))) { ?>
	
	<?	// Элемент каталога.
	    $APPLICATION->IncludeComponent("linemedia.catalogs:catalog.element", "", array(
	        'CATALOG' 	  				=> $arResult['VARIABLES']['CODE'],
	        'URL' 		  				=> $arParams['SEF_FOLDER'] . $arResult['VARIABLES']['CODE'],
	        'ELEMENT_ID'  				=> $arResult['VARIABLES']['ELEMENT_ID'],
	        'SECTION_URL' 				=> $arParams['SEF_FOLDER'] . $arResult['VARIABLES']['CODE'] . '/section/#SECTION_ID#/',
	    	'HIDE' 		  				=> array('sort', 'modified'),
	    	'SEARCH_CONFIGURATOR_SET' 	=> $arParams['SEARCH_CONFIGURATOR_SET'],
    		'IGNORE_REMOTE_SUPPLIERS' 	=> $arParams['IGNORE_REMOTE_SUPPLIERS'],
	    ), $component);
	?>
	
<? } ?>