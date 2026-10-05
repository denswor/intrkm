<div class="content_container webform_container">
	<? if(!empty($arResult['PROCESS_OUT'])):?>
		<div style="margin-bottom: 20px"><?=$arResult['PROCESS_OUT']?></div>
	<? endif;?>
	<? if(!empty($arResult['ERROR'])):?>
		<div class="err_mess">
			<?foreach($arResult['ERROR'] as $error):?>
				<div><?=$error?></div>
			<?endforeach;?>
		</div>
	<? endif;?>
	<? if($arResult['SHOW_FORM']):?>
		<form method="post" action="" style="overflow: hidden">
		<input type="hidden" name="post" >
		<dl class="form_list_2">
			<?foreach($arResult['FIELDS'] as $field):?>
				<?if( $field['PROPERTY_TYPE'] == 'S' && $field['USER_TYPE'] == 'HTML' ):?>
					<dt><label><?=$field['NAME']?><?if($field['IS_REQUIRED'] == 'Y'):?><span class="footnote">*</span><?endif;?></label></dt>
						<dd><textarea class="textarea" name="<?=$field['CODE']?>"><?=htmlspecialchars($_POST[$field['CODE']])?></textarea></dd>
				<?elseif($field['PROPERTY_TYPE'] == 'L'):?>
					<dt><label><?=$field['NAME']?><?if($field['IS_REQUIRED'] == 'Y'):?><span class="footnote">*</span><?endif;?></label></dt>
						<dd>
							<select name="<?=$field['CODE']?>" class="collapsed" onchange="click(this.value);">
								<option value="0">выберите значение</option>
								<?foreach($field['VARIANTS'] as $variant):?>
									<option value="<?=$variant['ID']?>" <?if($_POST[$field['CODE']] == $variant['ID']):?>selected="selected" <?endif;?> ><?=$variant['VALUE']?></option>
								<?endforeach;?>
							</select>
						</dd>
				<?else:?>
					<dt><label><?=$field['NAME']?><?if($field['IS_REQUIRED'] == 'Y'):?><span class="footnote">*</span><?endif;?></label></dt>
					<?if($field['CODE'] == "PHONE"):?>
						<dd><input class="text_input input_phone" type="text" name="<?=$field['CODE']?>" value="<?=htmlspecialchars($_POST[$field['CODE']])?>"></dd>
					<?else:?>
						<dd><input class="text_input" type="text" name="<?=$field['CODE']?>" value="<?=htmlspecialchars($_POST[$field['CODE']])?>"></dd>
					<?endif;?>
				<?endif;?>
			<?endforeach;?>
			<dl>
				<dd><img class="captcha_img" src="/bitrix/tools/captcha.php?captcha_sid=<?=$arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" /></dd>
				<input type="hidden" name="captcha_sid" value="<?=$arResult["CAPTCHA_CODE"]?>" />
			</dl>
			<dl>
				<dt><label for="order_login_fiz_captcha">Символы с изображения <span class="footnote">*</span></label></dt>
				<dd><input id="order_login_fiz_captcha" class="text_input <?if(!empty($arResult['FIELDS']['CAPTCHA']['ERROR'])):?>text_input_err<?endif;?>" type="text" name="captcha_word" value=""></dd>
			</dl>
		</dl>
		<div><span class="button button_1"><input type="submit" value="Отправить анкету" class="btn"></span></div>
	<?php /*?>
		<ul class="to_form_list">
			<li><span class="button button_1"><input type="submit" value="Отправить анкету" style="width:186px"></span></li>
		</ul>
	<?php */?>
		</form>
	<?endif;?>
</div>