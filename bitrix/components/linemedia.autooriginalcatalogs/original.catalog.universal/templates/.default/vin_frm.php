<div class="lm-auto-catalog-original kia vin">

	<div class="vin_img">
		<img src="<?=$templateFolder?>/images/vin_doc.png">
	</div>
	
	<div class="vin_input">	
		<b><?=GetMessage('LM_AUTO_ORIG_VIN_DECODER')?></b>
		<?$vinFolder = str_replace('index.php', '', $arParams['SEF_FOLDER']);?>
		<form action="<?=$vinFolder . 'vin/' ?>" method="get" id="lm-auto-vin-frm">
			<input type="text" name="vin" id="lm-auto-vin-inp" placeholder="1G0MG35X07Y0070EX" />
			<input type="submit" class="btn" value="<?=GetMessage('LM_AUTO_ORIG_VIN_DECODE_SBM')?>" />
		</form>
	</div>
</div>