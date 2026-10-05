<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div id="<?= $arResult['UNIQID'] ?>" class="lm-catalogs-appliance-wrapper template-default silver-block">
    <div class="form-inline">
        <form method="post" class="appliance-select-frm" style="display: inline-block;">
            <?= bitrix_sessid_post() ?>
            <div class="lm-catalogs-appliance-header">
            	<p class="italic text11"><?= GetMessage('LM_CATALOGS_TITLE_HEADER') ?></p>
            </div>
            <div class="lm-catalogs-appliance-selectors">
                <div class="lm-catalogs-appliance-select short">
                    <select name="brand_id" class="appl-brand brand">
                        <option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
                        <? foreach ($arResult['BRANDS'] as $k => $v) { ?>
                            <option <?= ($arResult['selected']['brand_id'] == $k ? 'selected' : '') ?> value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($v['title']) ?></option>
                        <? } ?>
                    </select>
                </div>
                <div class="lm-catalogs-appliance-select short">
                    <select name="year" class="year appl-year">
                        <option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
                    </select>
                </div>
                <div class="lm-catalogs-appliance-select short">
                    <select name="model_id" class="model appl-model">
                        <option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
                    </select>
                </div>
                <div class="lm-catalogs-appliance-select short">
                    <select name="modification_id" class="appl-modif modif">
                        <option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
                    </select>
                </div>
                <span class="lm-catalogs-appliance-buttons">
                    <input type="submit" class="btn lm-catalogs-appliance-save" value="<?= GetMessage('LM_CATALOGS_SAVE') ?>" />
                </span>
            </div>
        </form>
        
        <input type="button" class="btn form-appliance-reset lm-catalogs-appliance-reset" value="<?= GetMessage('LM_CATALOGS_RESET') ?>" />
        
        <? if (!empty($arResult['CARS'])) { ?>
        	<div class="lm-catalogs-appliance-header">
            	<p class="italic text11"><?= GetMessage('LM_CATALOGS_TITLE_GARAGE_HEADER') ?></p>
            </div>
	        <form method="post" class="appliance-select-preset-frm" style="display: inline-block;">
	        	<?= bitrix_sessid_post() ?>
	        	<input type="hidden" name="brand_id" class="brand_id" />
	        	<input type="hidden" name="year" class="year" />
	        	<input type="hidden" name="model_id" class="model_id" />
	        	<input type="hidden" name="modification_id" class="modification_id" />
	        	
	        	<div class="lm-catalogs-appliance-selectors">
					<div class="lm-catalogs-appliance-select long">
	                    <select name="car">
	                    	<option data-brand="" data-model="" data-modification="">
                        		- <?= GetMessage('LM_CATALOGS_CHOOSE') ?> -
                        	</option>
	                    	<? foreach ($arResult['CARS'] as $car) { ?>
	                        	<option data-brand="<?= $car['brand_id'] ?>" data-year="<?= $car['year'] ?>" data-model="<?= $car['model_id'] ?>" data-modification="<?= $car['modif_id'] ?>">
	                        		<?= $car['title'] ?>
	                        	</option>
	                        <? } ?>
	                    </select>
	                </div>
	                <span class="lm-catalogs-appliance-buttons">
	                    <input type="submit" class="btn lm-catalogs-appliance-preset-save" value="<?= GetMessage('LM_CATALOGS_SAVE') ?>" />
	                </span>
                </div>
	        </form>
        <? } ?>
    </div>
</div>


<script type="text/javascript">
    $(document).ready(function() {
	    var selected_brand_id 		 = '<?= $arResult['selected']['brand_id'] ?>';
	    var selected_year_id 		 = '<?= $arResult['selected']['year'] ?>';
	    var selected_model_id 		 = '<?= $arResult['selected']['model_id'] ?>';
	    var selected_modification_id = '<?= $arResult['selected']['modification_id'] ?>';

	    /**
		 * Сортировка полей.
		 */
	    function lm_sort_options(selector, direct)
	    {
		    if (direct == undefined) {
			    direct = 1;
		    }
		    $(selector).html($(selector + " option").sort(function (a, b) {
			    if (a.text == '- <?= GetMessage('LM_CATALOGS_ALL') ?> -') {
				    return -1;
			    }
			    return a.text == b.text ? 0 : a.text < b.text ? (-1 * direct) : (1 * direct)
			}));
	    }
		
		/**
		 * Ajax-запрос.
		 */
	    function lmApplianceRequest(data, callback)
        {
            data['sessid'] = '<?= bitrix_sessid() ?>';
            $.ajax({
                'url': '/bitrix/components/linemedia.catalogs/catalog.appliance/ajax.php',
                'data': data,
                'type': 'post',
                'dataType': 'json',
                'beforeSend': function() { },
                'success': callback
            });
        }


	    /*
         * Выбор бренда.
         */
        $('#<?= $arResult['UNIQID'] ?> .appl-brand').live('change', function() {
            if ($(this).val() < 1) {
            	$('#<?= $arResult['UNIQID'] ?> .appl-year').find('option').remove();
            	$('#<?= $arResult['UNIQID'] ?> .appl-model').find('option').remove();
            	$('#<?= $arResult['UNIQID'] ?> .appl-modif').find('option').remove();
            	$('#<?= $arResult['UNIQID'] ?> .appl-year').prop('disabled', 'disabled');
            	$('#<?= $arResult['UNIQID'] ?> .appl-model').prop('disabled', 'disabled');
            	$('#<?= $arResult['UNIQID'] ?> .appl-modif').prop('disabled', 'disabled');
            	return;
            }
            
            var data = {
                'action': 'get-years',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>',
                'brand_id': $(this).val()
            };
			
            $('#<?= $arResult['UNIQID'] ?> .appl-year').find('option').remove();
            $('#<?= $arResult['UNIQID'] ?> .appl-year').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            $('#<?= $arResult['UNIQID'] ?> .appl-model').find('option').remove();
            $('#<?= $arResult['UNIQID'] ?> .appl-model').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').find('option').remove();
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            
            lmApplianceRequest(data, function(json) {
            	if (json == null) {
					return;
				}
                for (var i in json.years) {
                    $('#<?= $arResult['UNIQID'] ?> .appl-year').prepend('<option value="' + i + '" ' + (selected_year_id == i ? 'selected="selected"' : '') + '>' + json.years[i]['title'] + '</option>')
                }
                selected_year_id = null;
				                
                $('#<?= $arResult['UNIQID'] ?> .appl-year').trigger('change').prop('disabled', false);
            })
        });


        /*
         * Выбор года.
         */
        $('#<?= $arResult['UNIQID'] ?> .appl-year').live('change', function() {
            if ($(this).val() < 1) {
            	$('#<?= $arResult['UNIQID'] ?> .appl-model').find('option').remove();
            	$('#<?= $arResult['UNIQID'] ?> .appl-modif').find('option').remove();
            	$('#<?= $arResult['UNIQID'] ?> .appl-model').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            	$('#<?= $arResult['UNIQID'] ?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            	return;
            }
            
            var data = {
                'action': 'get-models',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>',
                'brand_id': $('#<?= $arResult['UNIQID'] ?> .appl-brand').val(),
                'year': $(this).val(),
            };
            
            $('#<?= $arResult['UNIQID'] ?> .appl-model').find('option').remove();
            $('#<?= $arResult['UNIQID'] ?> .appl-model').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').find('option').remove();
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            
            lmApplianceRequest(data, function(json) {
            	if (json == null) {
					return;
				}
                for (var i in json.models) {
                    $('#<?= $arResult['UNIQID'] ?> .appl-model').append('<option value="' + i + '" ' + (selected_model_id == i ? 'selected="selected"' : '') + '>' + json.models[i]['title'] + '</option>')
                }
                selected_model_id = null;
				
                $('#<?= $arResult['UNIQID'] ?> .appl-model').trigger('change').prop('disabled', false);
            })
        });
        

        /*
         * Выбор модели.
         */
        $('#<?= $arResult['UNIQID'] ?> .appl-model').live('change', function() {
            if ($(this).val() < 1) {
            	$('#appl-modif').find('option').remove();
            	$('#appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            	return;
            }
            
            var data = {
                'action': 'get-modifications',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>',
                'model_id': $(this).val(),
                'year': $('#<?= $arResult['UNIQID'] ?> .appl-year').val()
            };
            
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').find('option').remove();
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            
            lmApplianceRequest(data, function(json) {
            	if (json == null) {
					return;
				}
                for (var i in json.modifications) {
                    $('#<?= $arResult['UNIQID'] ?> .appl-modif').append('<option value="' + i + '" ' + (selected_modification_id == i ? 'selected="selected"' : '') + '>' + json.modifications[i]['title'] + '</option>')
                }
                selected_modification_id = null;
				
                $('#<?= $arResult['UNIQID'] ?> .appl-modif').prop('disabled', false);
            })
        });
        

        /*
         * ????????????? ????????????.
         */
        $('#<?= $arResult['UNIQID'] ?> .appl-brand').trigger('change');
		
		
        /*
         * Сохранение применимости.
         */
        $('#<?= $arResult['UNIQID'] ?> .appliance-select-frm').submit(function() {
	        var data = {
                'action': 'apply',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>',
                'data': $(this).serializeArray()
            };
            lmApplianceRequest(data, function(json) {
                document.location = document.location;
			});
			return false; 
        });
		
		
        /*
         * Сохранение применимости из предустановленных авто.
         */
        $('#<?= $arResult['UNIQID'] ?> .appliance-select-preset-frm').submit(function() {
        	var $form   = $(this).closest('form');
			var $option = $form.find('select option:selected');
        	
        	$form.find('.brand_id').val($option.data('brand'));
        	$form.find('.year').val($option.data('year'));
        	$form.find('.model_id').val($option.data('model'));
        	$form.find('.modification_id').val($option.data('modification'));
			
        	var data = {
				'action': 'apply',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>',
                'data': $(this).serializeArray()
            };
            lmApplianceRequest(data, function(json) {
            	document.location = document.location;
    		});
    		return false;
        });

        
        /*
         * Сброс применимости.
         */
        $('#<?= $arResult['UNIQID'] ?> .lm-catalogs-appliance-reset').click(function() {
	        var data = {
                'action': 'reset',
                'catalog': '<?=$arResult['CATALOG_CODE']?>',
            };
            lmApplianceRequest(data, function(json){
                document.location = document.location;
            });
            return false;
        });
    });
</script>