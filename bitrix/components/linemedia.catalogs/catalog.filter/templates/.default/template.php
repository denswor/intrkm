<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<?
$APPLICATION->SetAdditionalCSS($this->GetFolder().'/js/css/ion.rangeSlider.css');
$APPLICATION->SetAdditionalCSS($this->GetFolder().'/js/css/ion.rangeSlider.skinFlat.css');
$APPLICATION->AddHeadScript($this->GetFolder().'/js/ion.rangeSlider.js');
?>

<form method="get" id="lm-catalogs-filter-form" action="<?= $APPLICATION->GetCurPage() ?>">
	<? if (!empty($arParams['SECTION_CODE']) && !empty($arParams['SECTION_VALUE'])) { ?>
		<input type="hidden" name="<?= $arParams['SECTION_CODE'] ?>" value="<?= $arParams['SECTION_VALUE'] ?>" />
	<? } ?>
    <div class="lm-catalogs-filter-wrapper pull-right">
    	<div id="lm-catalogs-filter-selected-wrapper" class="lm-catalogs-selected" style="display: none;">
			<span id="lm-catalogs-filter-selected-link" class="lm-catalogs-selected-link">
				<?= GetMessage('LM_CATALOG_FILTER_SELECTED') ?>:
				<span id="lm-catalogs-filter-selected-count"></span>
			</span>
		</div>
    	
        <b class="s-h-filter"><?= GetMessage('LM_CATALOGS_FILTER_TITLE') ?></b>
        <div class="lm-catalogs-fields <?= (!empty($_REQUEST[$arParams['FILTER_NAME']])) ? ('open') : ('') ?>">
            <? foreach ($arResult['FILTERS'] as $code => $filter) { ?>
				<? $name = $filter['name'] ?>
				<? if (empty($filter['values']) && $filter['type'] != 'text') continue; ?>
				
                <div class="lm-catalogs-field<?= ($arResult['FIELDS'][$code]['type'] == 'boolean') ? (' lm-catalogs-field-boolean') : ('') ?>" data-filter="<?= $name ?>">
                    <span class="header-title"><?= $filter['title'] ?>:</span>
                    
                    <? if ($filter['type'] == 'text') { ?>
                        <input type="text" name="<?= htmlspecialchars($arParams['FILTER_NAME']) ?>[<?= $name ?>]" value="<?= htmlspecialchars($arResult['FILTER_VALUES'][$name]) ?>" />
                    <? } ?>
                    
                    <? if ($filter['type'] == 'number') { ?>
                        <input type="text" name="<?= htmlspecialchars($arParams['FILTER_NAME']) ?>[<?= $name ?>]" value="<?= intval($arResult['FILTER_VALUES'][$name]) ?>" />
                    <? } ?>
                    
                    <? if ($filter['type'] == 'checkbox') { ?>
                        <? if (count($filter['values']) <= 15) { ?>
                            <? foreach ($filter['values'] as $item) { ?>
                            	<label class="lm-catalogs-label lm-catalogs-label-checkbox lm-catalogs-filter-value" data-value="<?= $item ?>">
                                    <input type="checkbox" name="<?= htmlspecialchars($arParams['FILTER_NAME']) ?>[<?= $name ?>][]" value="<?= $item ?>" <?= (in_array($item, $arResult['FILTER_VALUES'][$name])) ? ('checked') : ('') ?>>
                                    <? if ($arResult['FIELDS'][$code]['type'] != 'boolean') { ?>
                                    	<span><?= $item ?></span>
                                    <? } ?>
                                </label>
                            <? } ?>
                        <? } else { ?>
                            <? $filter['type'] = 'select'; ?>
                            <? $filter['multiple'] = true; ?>
                        <? } ?>
                    <? } ?>
                    
                    <? if (in_array($filter['type'], array('select', 'multiselect'))) { ?>
                    	<? if ($filter['type'] == 'multiselect') { $filter['multiple'] = true; } ?>
                        <select name="<?= htmlspecialchars($arParams['FILTER_NAME']) ?>[<?= $name ?>]<?= ($filter['multiple']) ? ('[]') : ('') ?>" <?= ($filter['multiple']) ? ('size="5" multiple="multiple"') : ('') ?>>
                            <? if (!$filter['multiple']) { ?>
                                <option value="">- <?= GetMessage('LM_CATALOGS_FILTER_ALL') ?> -</option>
                            <? } ?>
                            <? foreach ($filter['values'] as $item) { ?>
                                <option class="lm-catalogs-filter-value" data-value="<?= $item ?>" value="<?= $item ?>" <?= (in_array($item, $arResult['FILTER_VALUES'][$name])) ? ('selected') : ('') ?>>
                                    <?= $item ?>
                                </option>
                            <? } ?>
                        </select>
                    <? } ?>
                    
                    <? if ($filter['type'] == 'slider') { ?>
                    <div class="lm-catalogs-filter-sliderwrap">
                        <!--<div class="lm-catalogs-filter-slideholder">
                            <? $amin = min($filter['values']) ?>
                            <? $amax = max($filter['values']) ?>
                            <? $min = ($arResult['FILTER_VALUES'][$name]['min']) ? ($arResult['FILTER_VALUES'][$name]['min']) : ($amin); ?>
                            <? $max = ($arResult['FILTER_VALUES'][$name]['max']) ? ($arResult['FILTER_VALUES'][$name]['max']) : ($amax); ?>
                            
                            <input type="hidden" class="abs-min" value="<?= $amin ?>" />
                            <input type="hidden" class="abs-max" value="<?= $amax ?>" />
                            
                            <div class="lm-catalogs-filter-slider-values">
                            	<div class="slide-border disabled"><?= $amin ?></div>
                                <input type="text" class="slide-val min" name="<?= htmlspecialchars($arParams['FILTER_NAME']) ?>[<?= $name ?>][min]" value="<?= $min ?>" />
                                &mdash;
                                <input type="text" class="slide-val max" name="<?= htmlspecialchars($arParams['FILTER_NAME']) ?>[<?= $name ?>][max]" value="<?= $max ?>" />
                            	<div class="slide-border disabled"><?= $amax ?></div>
                            </div>
                            <div class="lm-catalogs-filter-slider"></div>
                        </div>-->
                         <? $amin = min($filter['values']) ?>
                         <? $amax = max($filter['values']) ?>
                         <? $min = ($arResult['FILTER_VALUES'][$name]['min']) ? ($arResult['FILTER_VALUES'][$name]['min']) : ($amin); ?>
                         <? $max = ($arResult['FILTER_VALUES'][$name]['max']) ? ($arResult['FILTER_VALUES'][$name]['max']) : ($amax); ?>
                        <input type="hidden" name="<?= htmlspecialchars($arParams['FILTER_NAME']) ?>[<?= $name ?>][min]" class="min" value="<?= $min ?>" />
                        <input type="hidden" name="<?= htmlspecialchars($arParams['FILTER_NAME']) ?>[<?= $name ?>][max]" class="max" value="<?= $max ?>" />
                        
                        <input type="text" class="lm-catalogs-filter-slideholder" value="<?= $min ?>;<?= $max ?>" />
                     </div>
                    <? } ?>
                </div>
            <? } ?>
            
            <div class="lm-catalogs-field">
                <input type="submit" class="btn btn-info" value="<?= GetMessage('LM_CATALOGS_FILTER_SUBMIT_TITLE') ?>" />
                <input type="reset" class="btn" value="<?= GetMessage('LM_CATALOGS_FILTER_RESET_TITLE') ?>" id="lm-catalogs-filter-reset-button" />
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(document).ready(function() {
        var delay = 400;
		var lastchange = (new Date()).getTime(); 

		Array.prototype.max = function() {
			return Math.max.apply(null, this);
		};
		
		Array.prototype.min = function() {
			return Math.min.apply(null, this);
		};
		
		/**
		 * ????????? ?????????? ??????????: ?????????? ????????? ? ???????? ??????.
		 */
		function GetFilterParams(position, filtername, showpopup)
		{
			if (lastchange + delay >= (new Date()).getTime() + 10) {
				return;
			}
			if (showpopup == null) {
				showpopup = true;
			}
			
			var bxsessid = ('<?= bitrix_sessid_get() ?>').split('=');
			var data = {
                'ajax': true,
                'catalog-filter': '<?= htmlspecialchars($arParams['FILTER_NAME']) ?>',
                'sessid': bxsessid[bxsessid.length - 1]
            }
			data = $('#lm-catalogs-filter-form').serialize() + '&' + $.param(data);
            
            $.ajax({
                'url': '<?= $APPLICATION->GetCurPage() ?>',
                'data': data,
                'type': 'post',
                'beforeSend': function () {
                	if (showpopup) {
						$('#lm-catalogs-filter-selected-count').html("<span class='loader'></span>");
						$('#lm-catalogs-filter-selected-wrapper').css('top', position);
	                    $('#lm-catalogs-filter-selected-wrapper').show();
                	}
                },
                'success': function(response) {
					if (response.status) {
	                    $('#lm-catalogs-filter-selected-count').html(parseInt(response.result['count']));
						$('#lm-catalogs-filter-selected-wrapper').css('top', position);
						
						var filters = response.result.filter;
						
						$('div[data-filter] .lm-catalogs-filter-value').addClass('disabled');
						
						for (var name in filters) {	
							var filter = filters[name];
							
							switch (filter.type) {
								case 'select':
								case 'checkbox':
									for (var i in filter.values) {
										$('div[data-filter="' + filter.name + '"] .lm-catalogs-filter-value[data-value="' + filter.values[i] + '"]').removeClass('disabled');
									}
									break;
								case 'slider':
										var inpVal = $("div[data-filter='" + filter.name + "'] .lm-catalogs-filter-slideholder").val();
										var valArr = inpVal.split(/;/);
									$("div[data-filter='" + filter.name + "'] .lm-catalogs-filter-slideholder").ionRangeSlider("update", {
										
										from: valArr[0],
										to: valArr[1],
										vals_from: filter.values[0],              
										vals_to: filter.values[filter.values.length-1],
									});
									break;
							}
						}
						if (showpopup) {
	                    	setTimeout(function() {$('#lm-catalogs-filter-selected-wrapper').fadeOut();}, 10000);
						}
					}
                }
            });
		}
		
		
		// ????????? ????????.
		$(".lm-catalogs-filter-slideholder").each(function() {
			var that = $(this).closest('div');
            var vmin  = parseInt(that.find('.min').val());
            var vmax  = parseInt(that.find('.max').val());
			$(this).ionRangeSlider({
			 	min: vmin,
				max: vmax,
				vals_from: vmin,
				vals_to: vmax,
				type: "double",
				onFinish: function(obj) {
					that.find('.min').val(obj.fromNumber);
					that.find('.max').val(obj.toNumber);
					
					lastchange = (new Date()).getTime();
					var position = parseInt(that.position().top);
					var filtername = that.closest('.lm-catalogs-field').data('filter');
					setTimeout(function() {GetFilterParams(position, filtername);}, delay);
				},
			});
		});
		
		// ????? ???????????? ?????????? ????????? ??? ????????? ????? ?????.
        $('.lm-catalogs-fields input, .lm-catalogs-fields select, .lm-catalogs-fields textarea').change(function(e) {
			lastchange = (new Date()).getTime();
			var position   = parseInt($(this).position().top);
			var filtername = $(this).closest('.lm-catalogs-field').data('filter');
			setTimeout(function() {GetFilterParams(position, filtername);}, delay);
        });
		
		// ????? ???????????? ?????????? ????????? ??? ????????? ????????? ????? ?????.
        $('.lm-catalogs-fields input, .lm-catalogs-fields textarea').keyup(function(e) {
			lastchange = (new Date()).getTime();
			var position   = parseInt($(this).position().top);
			var filtername = $(this).closest('.lm-catalogs-field').data('filter');
			setTimeout(function() {GetFilterParams(position, filtername);}, delay);
        });
		
		// ????? ??????.
		$('#lm-catalogs-filter-reset-button').click(function() {
			$('#lm-catalogs-filter-form').find('input, select, textarea').attr('name', null);
			$('#lm-catalogs-filter-form').submit();
		});
		
		// ?????????? ?? ??????? ?? ??????????? ?????????.
        $('#lm-catalogs-filter-selected-link').click(function() {
			$('#lm-catalogs-filter-form').submit();
        });


        <? if (!empty($_REQUEST[$arParams['FILTER_NAME']])) { ?>
        	setTimeout(function() {GetFilterParams(0, null, false);}, 100);
        <? } ?>
    });
</script>

