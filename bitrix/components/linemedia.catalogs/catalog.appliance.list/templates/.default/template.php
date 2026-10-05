<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div id="<?= $arParams['UNIQID'] ?>" class="lm-catalogs-appliance-wrapper silver-block">
	<div class="form-inline">
		<form method="post" style="display: inline-block;">
			<?= bitrix_sessid_post() ?>
	        <div class="lm-catalogs-appliance-header">
	            <p><b><?= htmlspecialchars($arParams['HEADER']) ?></b> <span class="italic text11"><?= htmlspecialchars($arParams['SUBHEADER']) ?></span></p>
	        </div>
	        <div class="lm-catalogs-appliance-selectors">
	            <div class="lm-catalogs-appliance-select">
	                <select class="brand" name="appliance[brand]">
	                    <option value="0">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
	                </select>
	            </div>
	            <div class="lm-catalogs-appliance-select">
	                <select class="model" name="appliance[model]">
	                    <option value="0">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
	                </select>
	            </div>
	            <div class="lm-catalogs-appliance-select">
	                <select class="modif" name="appliance[modif]">
	                    <option value="0">- <?= GetMessage('LM_CATALOGS_ALL') ?> -</option>
	                </select>
	            </div>
	        
		        <span class="lm-catalogs-appliance-buttons">
	            	<input type="submit" class="btn" name="catalog-appliance" id="lm-catalogs-appliance-save-<?= $arParams['UNIQID'] ?>" value="<?= GetMessage('LM_CATALOGS_SAVE') ?>" style="display: none;" />
	            </span>
            </div>
	    </form>
	    
	    <form method="post" style="display: inline-block;">
			<?= bitrix_sessid_post() ?>
			<input type="submit" class="btn from-appliance-reset" name="catalog-appliance" id="lm-catalogs-appliance-reset-<?= $arParams['UNIQID'] ?>" value="<?= GetMessage('LM_CATALOGS_RESET') ?>" <? if (empty($arResult['APPLIANCE']['modif'])) { ?>style="display: none;"<? } ?> />
		</form>
	</div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        if (appliance == undefined) {
            var appliance = {};
        }
        var selectbrand = '#<?= $arParams['UNIQID'] ?> select.brand';
        var selectmodel = '#<?= $arParams['UNIQID'] ?> select.model';
        var selectmodif = '#<?= $arParams['UNIQID'] ?> select.modif';
        
        appliance['<?= $arParams['UNIQID'] ?>'] = {
            'brand': "<?= htmlspecialchars($arResult['APPLIANCE']['brand']) ?>",
            'model': "<?= htmlspecialchars($arResult['APPLIANCE']['model']) ?>",
			'modif': "<?= htmlspecialchars($arResult['APPLIANCE']['modif']) ?>",
		};
        
        /*
         * ?????? ?????? ???????.
         */
        $.ajax({
            'url': '<?= $arResult['AJAXLINK'] ?>',
            'data': {'action': 'get-brands', 'html': true, 'PARAMS': <?= json_encode($arResult['AJAXPARAMS']) ?>},
            'type': 'post',
            'beforeSend': function() {
                $(selectbrand).attr('disabled', 'disabled');
                $(selectmodel).attr('disabled', 'disabled');
                $(selectmodif).attr('disabled', 'disabled');
            },
            'success': function(response) {
                if (response.status) {
                    $(selectbrand).html(response.result);
                }
                
                <? // ??????????? ???????? ???????????? // ?>
                if (appliance['<?= $arParams['UNIQID'] ?>']['brand'].length > 0) {
                    $(selectbrand + ' option[value="' + appliance['<?= $arParams['UNIQID'] ?>']['brand'] + '"]').attr('selected', 'selected');
                    $(selectbrand).trigger('change');
                    appliance['<?= $arParams['UNIQID'] ?>']['brand'] = 0;
                }
                
                $(selectbrand).attr('disabled', false);
                $(selectmodel).attr('disabled', false);
                $(selectmodif).attr('disabled', false);
            }
        });
        
        /*
         * ????? ??????.
         */
        $(selectbrand).live('change', function() {
            var data = {
                'action': 'get-models',
                'html': true,
                'brand': $(selectbrand).val(),
                'PARAMS': <?= json_encode($arResult['AJAXPARAMS']) ?>
            };
            
            $.ajax({
                'url': '<?= $arResult['AJAXLINK'] ?>',
                'data': data,
                'type': 'post',
                'beforeSend': function () {
                    $(selectmodel).attr('disabled', 'disabled');
                    $(selectmodif).attr('disabled', 'disabled');
                },
                'success': function(response) {
                    if (response.status) {
                        $(selectmodel).html(response.result);
                        
                        <? // ??????????? ???????? ???????????? // ?>
                        if (appliance['<?= $arParams['UNIQID'] ?>']['model'].length > 0) {
                            $(selectmodel + ' option[value="' + appliance['<?= $arParams['UNIQID'] ?>']['model'] + '"]').attr('selected', 'selected');
                            appliance['<?= $arParams['UNIQID'] ?>']['model'] = 0;
                        }
                        $(selectmodel).trigger('change');
                    }
                    $(selectmodel).attr('disabled', false);
                    $(selectmodif).attr('disabled', false);
                }
            });
        });
        
        /*
         * ????? ??????.
         */
        $(selectmodel).live('change', function() {
            var data = {
                'action': 'get-modifications',
                'html': true,
                'brand': $(selectbrand).val(),
                'model': $(selectmodel).val(),
                'PARAMS': <?= json_encode($arResult['AJAXPARAMS']) ?>
            };
            
            $.ajax({
                'url': '<?= $arResult['AJAXLINK'] ?>',
                'data': data,
                'type': 'post',
                'beforeSend': function () {
                    $(selectmodif).attr('disabled', 'disabled');
                },
                'success': function(response) {
                    if (response.status) {
                        $(selectmodif).html(response.result);
                        
                        <? // ??????????? ???????? ???????????? // ?>
                        if (appliance['<?= $arParams['UNIQID'] ?>']['modif'].length > 0) {
                            $(selectmodif + ' option[value="' + appliance['<?= $arParams['UNIQID'] ?>']['modif'] + '"]').attr('selected', 'selected');
                            appliance['<?= $arParams['UNIQID'] ?>']['modif'] = 0;
                        }
                        $(selectmodif).trigger('change');
                    }
                    $(selectmodif).attr('disabled', false);
                }
            });
        });
		
        /*
         * ????? ???????????.
         */
        $(selectmodif).live('change', function() {
        	$('#lm-catalogs-appliance-save-<?= $arParams['UNIQID'] ?>').show();
        });
        
        <? if ($arParams['AJAX'] == 'Y') { ?>
            <? // ?????????? ?????? ajax-????????. // ?>
            $('#lm-catalogs-appliance-save-<?= $arParams['UNIQID'] ?>').click(function(e) {
                e.preventDefault();
                
                var that = $(this);
                var data = {
                    'ajax': true,
                    'catalog-appliance': true,
                    'appliance': {
                        'brand': $(selectbrand).val(),
                        'model': $(selectmodel).val(),
                        'modif': $(selectmodif).val()
                    },
                    'PARAMS': <?= json_encode($arResult['AJAXPARAMS']) ?>
                };
                
                $.ajax({
                    'url': '?<?= bitrix_sessid_get() ?>',
                    'data': data,
                    'type': 'post',
                    'success': function(response) {
                        $('#lm-catalogs-appliance-reset-<?= $arParams['UNIQID'] ?>').show();
                    }
                });
            });            
			
			<? // ????? ?????? ajax-????????. // ?>
	        $('#lm-catalogs-appliance-reset-<?= $arParams['UNIQID'] ?>').click(function(e) {
	         	e.preventDefault();
				
	            var that = $(this);
	            var data = {
					'ajax': true,
	                'catalog-appliance': true,
	                'appliance': {
	                   	'brand': '0',
						'model': '0',
						'modif': '0'
					},
					'PARAMS': <?= json_encode($arResult['AJAXPARAMS']) ?>
				};
					
	            $.ajax({
	               'url': '?<?= bitrix_sessid_get() ?>',
	               'data': data,
	               'type': 'post',
	               'success': function(response) {}
	            });
			});
		<? } ?>
    });
</script>
