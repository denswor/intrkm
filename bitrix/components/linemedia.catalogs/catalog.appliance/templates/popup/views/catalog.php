<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div id="<?=$arResult['UNIQID']?>" class="lm-catalogs-appliance-wrapper silver-block">
	<div class="close-popUp lm-catalogs-appliance-close">&times;</div>
    <div class="form-inline">
        <form method="post" class="appliance-select-frm" style="display: inline-block;">
            <?= bitrix_sessid_post() ?>
            <div class="lm-catalogs-appliance-header">
               	<p class="italic text11"><?= GetMessage('LM_CATALOGS_TITLE_HEADER') ?></p>
            </div>
            <div class="lm-catalogs-appliance-selectors">
                <div class="lm-catalogs-appliance-select">
                    <select name="brand_id" class="appl-brand brand">
                        <option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
                        <? foreach ($arResult['BRANDS'] as $k => $v) { ?>
                            <option data-img="<?= $v['image'] ?>" <?= ($arResult['selected']['brand_id'] == $k ? 'selected' : '') ?> value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($v['title']) ?></option>
                        <? } ?>
                    </select>
                </div>
                <div class="lm-catalogs-appliance-select">
                    <select name="model_id" class="appl-model model">
                        <option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
                    </select>
                </div>
                <div class="lm-catalogs-appliance-select">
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
    </div>
</div>
<div class="lm-catalogs-appliance-layout"></div>

<script type="text/javascript">
    $(document).ready(function() {
	    
	    var selected_brand_id 		 = '<?= $arResult['selected']['brand_id'] ?>';
	    var selected_model_id 		 = '<?= $arResult['selected']['model_id'] ?>';
	    var selected_modification_id = '<?= $arResult['selected']['modification_id'] ?>';

	    
	    function lm_sort_options(selector)
	    {
		    $(selector).html($(selector + " option").sort(function (a, b) {
			    return a.text == b.text ? 0 : a.text < b.text ? -1 : 1
			}))
	    }

	    function lmApplianceRequest(data, callback)
        {
            data['sessid'] = '<?= bitrix_sessid() ?>';
            $.ajax({
                'url': '/bitrix/components/linemedia.catalogs/catalog.appliance/ajax.php',
                'data': data,
                'type': 'post',
                'dataType': 'json',
                'beforeSend': function() {},
                'success': callback
            });
        }
	    
	    
        $('#<?=$arResult['UNIQID']?> .appl-brand').live('change', function() {
            if ($(this).val() < 1) {
            	$('#appl-model').find('option').remove();
            	$('#appl-modif').find('option').remove();
            	$('#appl-model').prop('disabled', 'disabled');
            	$('#appl-modif').prop('disabled', 'disabled');
            	return;
            }
            
            var data = {
                'action': 'get-models',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>',
                'brand_id': $(this).val()
            };
            
            $('#<?=$arResult['UNIQID']?> .appl-model').find('option').remove();
            $('#<?=$arResult['UNIQID']?> .appl-model').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            $('#<?=$arResult['UNIQID']?> .appl-modif').find('option').remove();
            $('#<?=$arResult['UNIQID']?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
			
			// ?????????? ajax-??????????..
            $('#<?=$arResult['UNIQID']?> .appl-model').before("<div class='ajax-loader'></div>");
			
            lmApplianceRequest(data, function(json) {
                for (var i in json.models) {
                    $('#<?=$arResult['UNIQID']?> .appl-model').append('<option data-img="' + json.models[i]['image'] + '" value="' + i + '" ' + (selected_model_id == i ? 'selected' : '') + '>' + json.models[i]['title'] + '</option>')
                }
                lm_sort_options('#<?=$arResult['UNIQID']?> .appl-model');
                
                $('#<?=$arResult['UNIQID']?> .appl-model').trigger('change').prop('disabled', false);
                
				// ???????? ajax-??????????.
				$('#<?=$arResult['UNIQID']?> .appl-model').closest('#<?=$arResult['UNIQID']?>').find(".ajax-loader").remove();
            });

			$('#<?=$arResult['UNIQID']?> .fake-brand').find('.title').text($('#<?=$arResult['UNIQID']?> .appl-brand option:selected').text());
			if($('#<?=$arResult['UNIQID']?> .appl-brand option:selected').data('img')){
				$('#<?=$arResult['UNIQID']?> .fake-brand').find('.item-photo').append('<img src"' + $('#<?=$arResult['UNIQID']?> .appl-brand option:selected').data('img') + '"/>');
			}
			$('#<?=$arResult['UNIQID']?> .fake-modif').find('.item-text').find('.title').text('');
        });
        
        
        $('#<?=$arResult['UNIQID']?> .appl-model').live('change', function() {
            if ($(this).val() < 1) {
            	$('#<?=$arResult['UNIQID']?> .appl-modif').find('option').remove();
            	$('#<?=$arResult['UNIQID']?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            	return;
            }
            
            var data = {
                'action': 'get-modifications',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>',
                'model_id': $(this).val()
            };
            
            $('#<?=$arResult['UNIQID']?> .appl-modif').find('option').remove();
            $('#<?=$arResult['UNIQID']?> .appl-modif').append('<option value="">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>').prop('disabled', 'disabled');
            
			$('#<?=$arResult['UNIQID']?> .appl-modif').before("<div class='ajax-loader'></div>");
			
            lmApplianceRequest(data, function(json) {
                for (var i in json.modifications) {
					if (selected_modification_id == i) {
						var textModifSelected = json.modifications[i];
					}
                    $('#<?=$arResult['UNIQID']?> .appl-modif').append('<option value="' + i + '" ' + (selected_modification_id == i ? 'selected':'') + '>' + json.modifications[i]['title'] + '</option>');
                }
                lm_sort_options('#<?=$arResult['UNIQID']?> .appl-modif');
				$('#<?=$arResult['UNIQID']?> .appl-modif').closest('#<?=$arResult['UNIQID']?>').find(".ajax-loader").remove();
				$('#<?=$arResult['UNIQID']?> .appl-modif').prop('disabled', false);
				$('#<?=$arResult['UNIQID']?> .fake-modif').find('.title').text(textModifSelected['title']);
            });

			$('#<?=$arResult['UNIQID']?> .fake-model').find('.title').text($("#<?=$arResult['UNIQID']?> .appl-model option:selected").text());
			if($("#<?=$arResult['UNIQID']?> .appl-model option:selected").data('img')){
				$('#<?=$arResult['UNIQID']?> .fake-model').find('.item-photo').append('<img src="' + $("#<?=$arResult['UNIQID']?> .appl-model option:selected").data('img') + '" />');
			}
        });
		
        
        $('#<?=$arResult['UNIQID']?> .appl-brand').trigger('change');
		
        
        $('#<?=$arResult['UNIQID']?> .appliance-select-frm').submit(function(e) {
        	e.preventDefault();
            
			var $that = $(this);
	        var data = {
                'action': 'apply',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>',
                'data': $(this).serializeArray()
            };
	        
            lmApplianceRequest(data, function(json) {
            	<? if (!empty($arParams['ATTRIBUTE'])) { ?>
	             	document.location = $that.attr('rel');
	             <? } else { ?>
	             	document.location = document.location;
	             <? } ?>
            });
			return false;
        });
        
        
        $('#<?=$arResult['UNIQID']?> .lm-catalogs-appliance-reset').click(function(e) {
	        var data = {
                'action': 'reset',
                'catalog': '<?= $arResult['CATALOG_CODE'] ?>'
            };
            
            lmApplianceRequest(data, function(json) {
            	 document.location = document.location;
            });
        });
		
		$('#<?=$arResult['UNIQID']?> .lm-catalogs-appliance-close').click(function(e) {
			$('body').trigger('click');
		});
		
		$('<?= $arParams['SELECTOR'] ?>').click(function(e) {
			e.preventDefault();

			$('#<?=$arResult['UNIQID']?> .appliance-select-frm').attr('rel',  $(this).attr('<?= $arParams['ATTRIBUTE'] ?>'));
			
			<? if ($arParams['REDIRECT'] && !empty($arResult['selected']['brand_id'])) { ?>
				<? if (!empty($arParams['ATTRIBUTE'])) { ?>
		        	document.location = $(this).attr('<?= $arParams['ATTRIBUTE'] ?>');
		        <? } else { ?>
		         	document.location = document.location;
		        <? } ?>
		        return false;
			<? } ?>
			
			var popUp = $('#<?=$arResult['UNIQID']?>'),
			layout = $('#<?=$arResult['UNIQID']?> + .lm-catalogs-appliance-layout');

			var firstClick = true;
			$(document).bind('click.myEvent', function(e) {
				if (!firstClick && $(e.target).closest('#<?=$arResult['UNIQID']?>').length == 0) {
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