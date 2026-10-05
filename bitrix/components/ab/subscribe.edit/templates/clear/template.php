<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

		<div class="side_block_2 subscribe_block">
            <div class="block_in">
            	
            	<div class="block_h">
                    <?/*<img class="icon" src="<?=SITE_TEMPLATE_PATH?>/images/icon_exel_1.png" width="38" height="40" />*/?>
                    <img class="icon" src="<?=SITE_TEMPLATE_PATH?>/images/mail_example.png" width="38" height="40" />
                    <div class="text">ПОДПИСАТЬСЯ <br>на рассылку</div>
                </div>
            	
<?
foreach($arResult["MESSAGE"] as $itemID=>$itemValue)
	echo '<div class="mess">'.ShowMessage(array("MESSAGE"=>$itemValue, "TYPE"=>"OK")).'</div>';
foreach($arResult["ERROR"] as $itemID=>$itemValue)
	echo '<div class="mess">'.ShowMessage(array("MESSAGE"=>$itemValue, "TYPE"=>"ERROR")).'</div>';

if($arResult["ALLOW_ANONYMOUS"]=="N" && !$USER->IsAuthorized()):
	echo '<div class="mess">'.ShowMessage(array("MESSAGE"=>GetMessage("CT_BSE_AUTH_ERR"), "TYPE"=>"ERROR")).'</div>';
else:
?>
            	
				<form action="<?=$arResult["FORM_ACTION"]?>" method="post">
				<?echo bitrix_sessid_post();?>
				<input type="hidden" name="PostAction" value="<?echo ($arResult["ID"]>0? "Update":"Add")?>" />
				<input type="hidden" name="ID" value="<?echo $arResult["SUBSCRIPTION"]["ID"];?>" />
				<input type="hidden" name="RUB_ID[]" value="0" />
				
				<div class="email_input"><span class="text_input text_input_2 input_with_holder"><input type="text" name="EMAIL" value="<?echo $arResult["SUBSCRIPTION"]["EMAIL"]!=""? $arResult["SUBSCRIPTION"]["EMAIL"]: $arResult["REQUEST"]["EMAIL"];?>" /> <span class="holder">email</span></span></div>
				
				<ul class="subscribe_check_list">
                    <?$status_checked = 0;?>
					<?foreach($arResult["RUBRICS"] as $itemID => $itemValue):?>
                        <?if(InGroup(UG_OPT) && $itemValue['NAME'] == 'Акции'):?>
                            <?$itemValue['NAME'] = 'Акции для оптовых клиентов';?>
                        <?endif;?>
                        <?if(InGroup(UG_OPT) && $itemValue['NAME'] == 'Новости'):?>
                            <?$itemValue['NAME'] = 'Новости для оптовых клиентов';?>
                        <?endif;?>
						<li <?if($itemValue["CHECKED"]) echo " class=\"active\" "?>>
							<label for="RUBRIC_<?echo $itemID?>"><input class="checkbox" type="checkbox" id="RUBRIC_<?echo $itemID?>" name="RUB_ID[]" value="<?=$itemValue["ID"]?>"<?if($itemValue["CHECKED"]) echo " checked=\"checked\" "?> /><?echo $itemValue["NAME"]?></label>
						</li>
                        <?if($itemValue["CHECKED"]){
                            $status_checked = 1;
                        }?>
					<?endforeach;?>
				</ul>

				<div><span class="button button_1"><input type="submit" name="Save" value="<?if($status_checked == 1){echo "Изменить";}else{echo "Подписаться";}?>" /></span></div>
				
				<?php /*?>
				<div class="subscription-form">
			
					<table cellspacing="0" class="subscription-layout">
						<tr>
							<td class="field-name"><?echo GetMessage("CT_BSE_EMAIL_LABEL")?></td>
							<td class="field-form">
								<div class="subscription-format"><span><?echo GetMessage("CT_BSE_FORMAT_LABEL")?></span>&nbsp;<input type="radio" name="FORMAT" id="MAIL_TYPE_TEXT" value="text" <?if($arResult["SUBSCRIPTION"]["FORMAT"] != "html") echo "checked"?> /><label for="MAIL_TYPE_TEXT"><?echo GetMessage("CT_BSE_FORMAT_TEXT")?></label>&nbsp;<input type="radio" name="FORMAT" id="MAIL_TYPE_HTML" value="html" <?if($arResult["SUBSCRIPTION"]["FORMAT"] == "html") echo "checked"?> /><label for="MAIL_TYPE_HTML"><?echo GetMessage("CT_BSE_FORMAT_HTML")?></label></div>
								<input type="text" name="EMAIL" value="<?echo $arResult["SUBSCRIPTION"]["EMAIL"]!=""? $arResult["SUBSCRIPTION"]["EMAIL"]: $arResult["REQUEST"]["EMAIL"];?>" class="subscription-email" />
								</td>
						</tr>
						<tr>
							<td class="field-name"><?echo GetMessage("CT_BSE_RUBRIC_LABEL")?></td>
							<td class="field-form">
								<?foreach($arResult["RUBRICS"] as $itemID => $itemValue):?>
									<div class="subscription-rubric">
										<input type="checkbox" id="RUBRIC_<?echo $itemID?>" name="RUB_ID[]" value="<?=$itemValue["ID"]?>"<?if($itemValue["CHECKED"]) echo " checked"?> /><label for="RUBRIC_<?echo $itemID?>"><b><?echo $itemValue["NAME"]?></b><span><?echo $itemValue["DESCRIPTION"]?></span></label>
									</div>
								<?endforeach;?>
			
								<?if($arResult["ID"]==0):?>
									<div class="subscription-notes"><?echo GetMessage("CT_BSE_NEW_NOTE")?></div>
								<?else:?>
									<div class="subscription-notes"><?echo GetMessage("CT_BSE_EXIST_NOTE")?></div>
								<?endif?>
			
								<div class="subscription-buttons"><input type="submit" name="Save" value="<?echo ($arResult["ID"] > 0? GetMessage("CT_BSE_BTN_EDIT_SUBSCRIPTION"): GetMessage("CT_BSE_BTN_ADD_SUBSCRIPTION"))?>" /></div>
							</td>
						</tr>
					</table>
				</div>
				
				
				<?if($arResult["ID"]>0 && $arResult["SUBSCRIPTION"]["CONFIRMED"] <> "Y"):?>
				<div class="subscription-utility">
					<p><?echo GetMessage("CT_BSE_CONF_NOTE")?></p>
					<input name="CONFIRM_CODE" type="text" class="subscription-textbox" value="<?echo GetMessage("CT_BSE_CONFIRMATION")?>" onblur="if (this.value=='')this.value='<?echo GetMessage("CT_BSE_CONFIRMATION")?>'" onclick="if (this.value=='<?echo GetMessage("CT_BSE_CONFIRMATION")?>')this.value=''" /> <input type="submit" name="confirm" value="<?echo GetMessage("CT_BSE_BTN_CONF")?>" />
				</div>
				<?endif?>
			
				</form>
				
				<?  if(!CSubscription::IsAuthorized($arResult["ID"])):?>
				<form action="<?=$arResult["FORM_ACTION"]?>" method="post">
				<?echo bitrix_sessid_post();?>
				<input type="hidden" name="action" value="sendcode" />
			
				<div class="subscription-utility">
					<p><?echo GetMessage("CT_BSE_SEND_NOTE")?></p>
					<input name="sf_EMAIL" type="text" class="subscription-textbox" value="<?echo GetMessage("CT_BSE_EMAIL")?>" onblur="if (this.value=='')this.value='<?echo GetMessage("CT_BSE_EMAIL")?>'" onclick="if (this.value=='<?echo GetMessage("CT_BSE_EMAIL")?>')this.value=''" /> <input type="submit" value="<?echo GetMessage("CT_BSE_BTN_SEND")?>" />
				</div>
				</form>
				<?endif  ?>
				
				<?php */?>

            </div>
        </div>
<?endif;?>

<script type="text/javascript">
    $('.subscribe_block .input_with_holder').input_with_holder();
</script>