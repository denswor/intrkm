<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); 
	
$APPLICATION->SetAdditionalCSS($this->GetFolder() . '/js/fancybox/source/jquery.fancybox.css');
$APPLICATION->AddHeadScript($this->GetFolder() . '/js/fancybox/source/jquery.fancybox.pack.js');	
?>

<? if (!empty($arResult['ITEM'])) { ?>
    <div class="lm-catalogs-element-wrapper">
        <div class="body">
            <div class="image">
                <? if ($arResult['ITEM']['fields']['image']) { ?>
	                <a href="<?= htmlspecialchars($arResult['ITEM']['fields']['image']['value']) ?>" id="main-image">
	                    <img src="<?= htmlspecialchars($arResult['ITEM']['fields']['image']['preview']) ?>" />
	                </a>
                <? } ?>
            </div>
            <div class="properties">
                <ul class="props">
					<? foreach ($arResult['ITEM']['fields'] as $key => $field) {
	                        if (in_array($key, array('image', 'code', 'section_id', 'description'))) { // used before
	                        	continue;
	                        }
	                        
	                        if (IsModuleInstalled('linemedia.auto') && $arParams['MODULE_AUTO_USE'] && $key == 'price') {
		                        continue;
	                        }
	                        
	                        // TUNING: ?????????? ???????? ??? ???????? ???????.
	
	                        if ($arParams['CATALOG'] == 'tuning') {
	
	                        	if (in_array($key, array('descsmall', 'descbig', 'url'))) {
	
	                        		continue;
	
	                        	}
	
	                        }
	                        
	                        if ($field['type'] == 'image') {
	                            if ($field['value'] !== $arResult['ITEM']['fields']['image']) {
	                                ?><li><b><?= htmlspecialchars($field['title']) ?></b> <img src="<?= htmlspecialchars($field['value']) ?>"></li><?
	                            }
	                        } else {
	                            ?><li><b><?= htmlspecialchars($field['title']) ?></b> <?= htmlspecialchars($field['value']) ?></li><?
	                                }
	                            }
						?>
                </ul>
				
                <ul class="props props-multiple">
                    <? foreach ($arResult['ITEM']['PROPS'] as $key => $field) { ?>
                   
                    <? 
                    	if ($field['type'] == 'image') {
                    		continue;
                    	}
                    	if (count($field['values']) == 0) {
                    		continue;
                    	}
					?>
                        <li>
                        	<b><?= $field['title'] ?></b>
                        	
                        	<? if ($key == 'appliance') { ?>
                            	<a href="" onclick="javascript:void(0);" id="appliance-toggle">
                            		<?= GetMessage('LM_CATALOGS_SHOW_ALL') ?>
                            		<span>&#9660;</span>
                            	</a>
                            	<div id="appliance-wrapper" style="display: none;">
                            <? } ?>
                        	
	                        <? foreach ($field['values'] as $val) { ?>
	                            <ul class="subprop">
		                            <? foreach ($val as $column) { ?>
		                            	<? if ($field['title'] == $column['title']) { ?>
		                                	<li><?= htmlspecialchars($column['value']) ?></li>
		                                <? } else { ?>
			                                <li><?= htmlspecialchars($column['title']) ?>: <?= htmlspecialchars($column['value']) ?></li>
		                                <? } ?>
		                            <? } ?>
	                            </ul>
	                        <? } ?>
	                        
	                        <? if ($key == 'appliance') { ?>
                            	</div>
                            <? } ?>
                        </li>
					<? } ?>
                </ul>
                
                <? // galleries
                foreach ($arResult['ITEM']['PROPS'] as $key => $field) {
                    	
                	if ($field['type'] !== 'image') {
                		continue;
                	}
                    ?><div class="images"><h4><?= $field['title'] ?></h4><?
                    foreach ($field['values'] as $val) {
                        foreach ($val as $column) {
							echo '
                            	<a href="'.htmlspecialchars($column['value']).'" class="fancybox" rel="'.$key.'">
                            	<img src="'.htmlspecialchars($column['preview']).'" >
                            	</a>
                            ';
                        }
                    }
                    ?></div><?
                }
                ?>
				
                <? if (IsModuleInstalled('linemedia.auto') && $arParams['MODULE_AUTO_USE']) { ?>
                    <div class="lm-catalogs-use-module-linemedia-auto">
                        <? // Поиск по артикулу. 
							$APPLICATION->IncludeComponent(
	                            "linemedia.auto:search.results", "", 
	                        	array(
		                            "ACTION_VAR" => "act", // ???????? ?????????? ??? ??????????? ????????
		                            "QUERY" => $arResult['ITEM']['fields']['article']['value'], // ?????? ???????
		                            "PART_ID" => null, // ID ???????? (????? ???????? ???????? ??? ??????)
		                            "BRAND_TITLE" => $arResult['ITEM']['fields']['brand_title']['value'], // ???????? ??????
		                            "EXTRA" => null, // ?????????????? ????????? ????????? ???????
		                            "AUTH_URL" => "/auth/", // ???? ? ???????? ???????????
		                            "BASKET_URL" => "/auto/cart/", // ???? ? ???????? ? ????????
		                            "VIN_URL" => "/auto/vin/", // ???????? ??????? ?? VIN
		                            "INFO_URL" => "/auto/part-detail/#BRAND#/#ARTICLE#/", // ???????? ?????????? ? ??????
		                            "PATH_NOTEPAD" => "/auto/notepad/", // ???????? ????????
		                            "TITLE" => "Поиск по запросу #QUERY#", // ?????? ????????? ???????? (???????? ?????? #QUERY#)
		                            "HIDE_FIELDS" => array(// ?? ???????? ????
		                                0 => "title",
		                                1 => "article",
		                                2 => "brand",
		                                3 => "info",
		                                4 => "quantity",
		                                5 => "weight",
		                                6 => "supplier",
		                                7 => "modified",
		                                8 => "notepad",
		                                9 => "stats",
		                            ),
		                            "SHOW_CUSTOM_FIELDS" => "", // ?????????? ???????????????? ????
		                            "USE_GROUP_SEARCH" => "N", // ???????????? ????????? ?????
		                            "SHOW_SUPPLIER" => "", // ?????????? ???? ?????????? ??? ?????
		                            "REMAPPING" => "N", // ?????????? ??????? ????????? ? ??????
		                            "SHOW_BLOCKS" => "results", // ??????????? ????? ? ??????????? ??????
		                            "MERGE_GROUPS" => "N", // ?????????? ?????? ? ????
		                            "ANTI_BOTS" => "Y", // ???????? ?????? ?? ???????? ????????????????????? ?????????????? (?????????????)
		                            "SORT" => "title", // ??????????
		                            "ORDER" => "asc", // ??????????? ??????????
		                            "LIMIT" => "0", // ??????????? ?????? ????????? ?? ?????????? (0 - ??? ???????????)
		                            "SHOW_ANALOGS" => "Y", // ???????? ???????
		                            "NO_SHOW_WORDFORMS" => "Y", // ?? ???????? ???????? ????????? ?????????
		                            "SHOW_ANALOGS_STATISTICS" => "N", // ???????? ?????????? ?? ????????? ? Linemedia Api ????????
		                            "USE_REQUEST_FORM" => "N", // ?????????? ????? ??????? ??????,???? ?????? ?? ???????
		                            "SET_TITLE" => "N", // ????????????? ????????? ????????
		                            "QUANTITY_ROUNDING" => "2", // ????????? ?????????? ?? ?????? ????? ???????(0 --????????? ?? ??????)
		                            "SEARCH_MODIFICATION_SET" => $arParams['SEARCH_CONFIGURATOR_SET']
								),
	                        	$component
	                        );
                        ?>
                    </div>
                <? } ?>
            </div>
            <div class="clearfix"></div>
        </div>

        <? if ($arResult['ITEM']['fields']['description']['value']) { ?>
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#descr" data-toggle="tab"><?= GetMessage('LM_CATALOGS_DESCRIPTION') ?></a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="descr">
                    <?= $arResult['ITEM']['fields']['description']['value'] ?>
                </div>
            </div>
        <? } ?>
    </div>
<? } ?>

<script type="text/javascript">
    $(document).ready(function() {
        if ($(".fancybox").length) {
	    	$(".fancybox").fancybox();
        }
        if ($("#main-image").length) {
			$("#main-image").fancybox();
        }
		
		$('#appliance-toggle').click(function(e) {
			e.preventDefault();
			$('#appliance-wrapper').toggle();
			if ($('#appliance-wrapper').is(':visible')) {
				$(this).children('span').html('&#9650;');
			} else {
				$(this).children('span').html('&#9660;');
			}
		});
    });
</script>