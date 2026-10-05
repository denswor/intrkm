<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if (!IsModuleInstalled('linemedia.auto')) { ?>
	<? ShowError(GetMessage('LM_CATALOGS_MODULE_AUTO_NOT_INSTALL')) ?>
	<? return ?>
<? } ?>

<? if (in_array($arResult['PAGE'], array('index', 'list'))) { ?>

	<? 	// ????????????.
	    $APPLICATION->IncludeComponent("linemedia.catalogs:catalog.appliance", "lm_cat_to", array(
	        'CATALOG' 	  => $arResult['VARIABLES']['CODE'],
	        'FILTER_NAME' => 'F',
	    ), false);
    ?>
	
    <?	// ?????? ????????.
	    $APPLICATION->IncludeComponent("linemedia.catalogs:catalog.section.tree", "lm_cat_to", array(
			'CATALOG' 	      => $arResult['VARIABLES']['CODE'],
	    	'DEPTH'			  => 1,
	    	'START_CURRENT'	  => 'N',
	    	'INCLUDE_ELEMENT' => 'N',
	    	'ADD_NAV_CHAIN'	  => 'N',
			'SEARCH_URL' => "/auto/search/",
			'ACTION_VAR' => "act",
	    ), false);
    ?>
    
    <?	// ?????? ????????? ???????.
	   /*  $APPLICATION->IncludeComponent("linemedia.catalogs:catalog.list", "lm_cat_to", array(
	        'CATALOG' 	  => $arResult['VARIABLES']['CODE'],
	        'ELEMENT_URL' => '',
	        'SECTION_URL' => '',
	        'SECTION_ID'  => $arResult['VARIABLES']['SECTION_ID'],
	        'FILTER_NAME' => 'F',
	    ), false); */
    ?>
    
<? } elseif (in_array($arResult['PAGE'], array('short-element', 'long-element'))) { ?>
	
	<?	// ??????? ????????.
	    $APPLICATION->IncludeComponent("linemedia.catalogs:catalog.element", "", array(
	        'CATALOG' 	  => $arResult['VARIABLES']['CODE'],
	        'URL' 		  => $arParams['SEF_FOLDER'] . $arResult['VARIABLES']['CODE'],
	        'ELEMENT_ID'  => $arResult['VARIABLES']['ELEMENT_ID'],
	        'SECTION_URL' => $arParams['SEF_FOLDER'] . $arResult['VARIABLES']['CODE'] . '/section/#SECTION_ID#/',
	    	'HIDE' 		  => array('sort', 'modified'),
	    ), false);
	?>
	
<? } ?>