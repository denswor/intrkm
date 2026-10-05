<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div class="auto-model-block" style=" <?= ($arResult['selected']['brand_id']) ? '' : 'display:none' ?> ">
<?	// 
	$counter = 0;
 	foreach ($arResult['elements'] as $selected) { 
		$selected_title[$counter] = $selected['title'];
		$selected_img[$counter] = $selected['image'];
		$counter++;
	} ?>
	<div class="item fake-brand">
		<div class="item-photo">
        	<? if ($selected_img[0]) { ?>
            	<img src="<?= $selected_img[0] ?>" />
            <? } ?>
        </div>
		<a class="title grey" href="#"><?= $selected_title[0] ?></a>
	</div>
	<? /* div class="item fake-year">
		<div class="item-photo">
        	<? if ($selected_img[1]) { ?>
            	<img src="<?= $selected_img[1] ?>" />
            <? } ?>
        </div>
		<a class="title grey" href="#"><?= $selected_title[1] ?></a>
	</div */ ?>
	<div class="item fake-model">
		<div class="item-photo">
        	<? if ($selected_img[1]) { ?>
            	<img src="<?= $selected_img[1] ?>"/>
            <? } ?>
        </div>
		<a class="title grey" href="#"><?= $selected_title[1] ?></a>
	</div>
	<div class="item fake-modif">
		<div class="item-photo"><img src="<?= dirname($this->getFile()) ?>/images/engine.png"/></div>
        <a class="title grey" href="#"><?= $selected_title[2] ?></a>
	</div> 
	<div class="clearfix"></div>

	<!--###-->
</div>


<div id="<?= $arResult['UNIQID'] ?>" class="lm-catalogs-appliance-wrapper silver-block">
	<div class="close-popUp lm-catalogs-appliance-close">&times;</div>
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
                            <option data-img="<?= $v['image'] ?>" <?= ($arResult['selected']['brand_id'] == $k ? 'selected' : '') ?> value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($v['title']) ?></option>
                        <? } ?>
                    </select>
                </div>
                <div class="lm-catalogs-appliance-select short">
                    <select name="year" class="appl-year year">
                        <option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
                    </select>
                </div>
                <div class="lm-catalogs-appliance-select short">
                    <select name="model_id" class="appl-model model">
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
        
        <input type="button" class="btn lm-catalogs-appliance-reset" value="<?= GetMessage('LM_CATALOGS_RESET') ?>" />
        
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
<div class="lm-catalogs-appliance-layout"></div>
<!--###-->
<? if (!$arResult['selected']['brand_id']) { ?>
	 <script type="text/javascript">
     	$(window).load(function(){
			$('#<?= $arResult['UNIQID'] ?>').show();
			$('#<?= $arResult['UNIQID'] ?> + .lm-catalogs-appliance-layout').show();
		});
     </script>
<? } ?>

<script type="text/javascript">
    $(document).ready(function() {
	    var selected_brand_id 		 = '<?= $arResult['selected']['brand_id'] ?>';
	    var selected_year_id		 = '<?= $arResult['selected']['year'] ?>';
	    var selected_model_id 		 = '<?= $arResult['selected']['model_id'] ?>';
	    var selected_modification_id = '<?= $arResult['selected']['modification_id'] ?>';
	    
	    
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

	    /*
         * ????? ??????.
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
            
			// add loader
            $('#<?= $arResult['UNIQID'] ?> .appl-year').before("<div class='ajax-loader'></div>");
			
            lmApplianceRequest(data, function(json) {
            	if (json == null) {
					return;
				}
                for (var i in json.years) {
                    $('#<?= $arResult['UNIQID'] ?> .appl-year').append('<option data-img="' + json.years[i]['image'] + '" value="' + i + '" ' + (selected_year_id == i ? 'selected="selected"' : '') + '>' + json.years[i]['title'] + '</option>')
                }
                lm_sort_options('#<?= $arResult['UNIQID'] ?> .appl-year', -1);
				
				$('#<?= $arResult['UNIQID'] ?> .appl-year').val(selected_year_id);
                
                $('#<?= $arResult['UNIQID'] ?> .appl-year').trigger('change').prop('disabled', false);
                
				// delete loader
				$('#<?= $arResult['UNIQID'] ?> .appl-year').closest('#<?= $arResult['UNIQID'] ?>').find(".ajax-loader").remove();
            });

            $('#<?=$arResult['UNIQID']?> .fake-brand').find('.title').text($('#<?=$arResult['UNIQID']?> .appl-brand option:selected').text());
			if($('#<?=$arResult['UNIQID']?> .appl-brand option:selected').data('img')){
				$('#<?=$arResult['UNIQID']?> .fake-brand').find('.item-photo').append('<img src"' + $('#<?=$arResult['UNIQID']?> .appl-brand option:selected').data('img') + '"/>');
			}
			$('#<?= $arResult['UNIQID'] ?> .fake-model').find('.item-text').find('.title').text(/*$('#appl-modif option:selected').text()*/'');
		});
        

        /*
         * ????? ????.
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
                'year': $(this).val()
            };
            
            $('#<?= $arResult['UNIQID'] ?> .appl-model').find('option').remove();
            $('#<?= $arResult['UNIQID'] ?> .appl-model').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').find('option').remove();
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');

         	// add loader
            $('#<?= $arResult['UNIQID'] ?> .appl-model').before("<div class='ajax-loader'></div>");
			
            lmApplianceRequest(data, function(json) {
            	if (json == null) {
					return;
				}
                for (var i in json.models) {
                    $('#<?= $arResult['UNIQID'] ?> .appl-model').append('<option value="' + i + '" ' + (selected_model_id == i ? 'selected="selected"':'') + '>' + json.models[i]['title'] + '</option>')
                }
                lm_sort_options('#<?= $arResult['UNIQID'] ?> .appl-model');
				
				$('#<?= $arResult['UNIQID'] ?> .appl-model').val(selected_model_id);
                
                $('#<?= $arResult['UNIQID'] ?> .appl-model').trigger('change').prop('disabled', false);

             	// delete loader
				$('#<?= $arResult['UNIQID'] ?> .appl-model').closest('#<?= $arResult['UNIQID'] ?>').find(".ajax-loader").remove();
            })
        });
        

        /*
         * ????? ??????.
         */
        $('#<?= $arResult['UNIQID'] ?> .appl-model').live('change', function() {
            if ($(this).val() < 1) {
            	$('#<?= $arResult['UNIQID'] ?> .appl-modif').find('option').remove();
            	$('#<?= $arResult['UNIQID'] ?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            	return;
            }
            
            var data = {
                'action': 'get-modifications',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>',
                'model_id': $(this).val(),
                'year': $('#<?= $arResult['UNIQID'] ?> .appl-year').val(),
            };
            
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').find('option').remove();
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            $('#<?= $arResult['UNIQID'] ?> .appl-modif').before("<div class='ajax-loader'></div>");
            
            lmApplianceRequest(data, function(json) {
            	if (json == null) {
					return;
				}
                for (var i in json.modifications) {
					if (selected_modification_id == i) {
						var textModifSelected = json.modifications[i];
					}
                    $('#<?= $arResult['UNIQID'] ?> .appl-modif').append('<option value="' + i + '" ' + (selected_modification_id == i ? 'selected="selected"':'') + '>' + json.modifications[i]['title'] + '</option>');
                }
                lm_sort_options('#<?= $arResult['UNIQID'] ?> .appl-modif');
				
				$('#<?= $arResult['UNIQID'] ?> .appl-modif').val(selected_modification_id);
				
				$('#<?= $arResult['UNIQID'] ?> .appl-modif').closest('#<?= $arResult['UNIQID'] ?>').find(".ajax-loader").remove();
				$('#<?= $arResult['UNIQID'] ?> .appl-modif').prop('disabled', false);
				if (textModifSelected) {
                	$('#<?= $arResult['UNIQID'] ?> .fake-modif').find('.title').text(textModifSelected['title']);
				}
            });
            
			$('#<?= $arResult['UNIQID'] ?> .fake-model').find('.title').text($("#<?= $arResult['UNIQID'] ?> .appl-model option:selected").text());
			if ($("#<?= $arResult['UNIQID'] ?> .appl-model option:selected").data('img')) {
				$('#<?= $arResult['UNIQID'] ?> .fake-model').find('.item-photo').append('<img src="' + $("#<?= $arResult['UNIQID'] ?> .appl-model option:selected").data('img') + '" />');
			}
        });

        
        $('#<?= $arResult['UNIQID'] ?> .appl-brand').trigger('change');
 


        function lmApplianceRequest(data, callback)
        {
            data['sessid'] = '<?=bitrix_sessid()?>';
            $.ajax({
                'url': '/bitrix/components/linemedia.catalogs/catalog.appliance/ajax.php',
                'data': data,
				'async': true,
                'type': 'post',
                'dataType': 'json',
                'beforeSend': function() {
                    
                },
                'success': callback
            });
        }
        
        $('#<?= $arResult['UNIQID'] ?> .appliance-select-frm').submit(function(){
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
         * ?????????? ???????????? ?? ????????????????? ????.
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
        
     
		
        $('#<?= $arResult['UNIQID'] ?> .lm-catalogs-appliance-reset').click(function(){
			//$(this).siblings('.appliance-select-frm').find('select option:selected').removeAttr('selected');
	        var data = {
                'action': 'reset',
                'catalog': '<?=$arResult['CATALOG_CODE']?>'
            };
            
            lmApplianceRequest(data, function(json){
                document.location = document.location;
            });
        });

		$('#<?= $arResult['UNIQID'] ?> .lm-catalogs-appliance-close').click(function(e) {
			$('body').trigger('click');
			$(this).closest('#<?= $arResult['UNIQID'] ?>').fadeOut('100');
			$(this).closest('#<?= $arResult['UNIQID'] ?>').siblings('.lm-catalogs-appliance-layout').fadeOut('100');
		});
		/////////////////////////////////////////////////////////////////

		$('.auto-model-block .item').click(function(e){
			e.preventDefault();
			var popUp = $('#<?= $arResult['UNIQID'] ?>'),
			layout = $('#<?= $arResult['UNIQID'] ?> + .lm-catalogs-appliance-layout');

			var firstClick = true;
			$(document).bind('click.myEvent', function(e) {
				if (!firstClick && $(e.target).closest('#<?= $arResult['UNIQID'] ?>').length == 0) {
					popUp.fadeOut('100');
					layout.fadeOut('100');
					$(document).unbind('click.myEvent');
				}
				firstClick = false;
			});

			if (popUp.is(":visible")) {
				popUp.fadeOut('100');
				layout.fadeOut('100');
			} else {
				popUp.fadeIn('100');
				layout.fadeIn('100');
			}
		});
		
		
    });
</script>
