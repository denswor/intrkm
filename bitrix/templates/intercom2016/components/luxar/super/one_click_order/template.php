<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<div class="popup-form" id="one_click_form" style="display:none;">
	<div class="popup-form-container">
		<form method="post" id="form_1click">
			<input type="hidden" name="ELEMENT_ID" value="" id="ONE_CLICK_ELEMENT_ID" />
			<input type="hidden" name="oneClickAction" value="sendOrder" />
			<?=bitrix_sessid_post()?>
			<h2 class="title">Заказ в 1 клик</h2>
			<div class="form-text">
				<div class="form-line"><strong id="ONE_CLICK_ELEMENT_NAME"></strong></div>
				<div class="form-line">Цена: <strong id="ONE_CLICK_ELEMENT_PRICE" style="color:#f00;"></strong> руб.</div>
				<div class="form-line">
					<input type="text" name="USER_NAME" value="<?=$arResult['USER']['NAME']?>" required placeholder="Ваше имя" />
				</div>
				<div class="form-line">
					<input type="text" name="USER_PHONE" value="" id="OK_USER_PHONE" required placeholder="Контактный телефон" />
				</div>
				<!--div class="form-line">
					<input type="text" name="USER_EMAIL" value="<?=$arResult['USER']['EMAIL']?>"  placeholder="Email" />
				</div-->
				<div class="form-line">
					Ваш город:<br />
                    <input type="hidden" name="store_id" id="store_id" value="">
					<select id="BRANCH_CITY" onChange="OneClickSetFilials(parseInt($(this).val()));">
					<?
					$varCurrenCity = $_COOKIE['BRANCH_CITY'];
					if (empty($varCurrenCity) || !isset($arFilials['CITIES'][$varCurrenCity]))
						$varCurrenCity = $APPLICATION->get_cookie('CURRENT_CITY');
					if (empty($varCurrenCity) || !isset($arFilials['CITIES'][$varCurrenCity]))
						$varCurrenCity = 109;
					foreach($arResult['FILIALS']["CITIES"] as $arVariants):
					?>
						<option value="<?=$arVariants["ID"]?>"<?if ($arVariants["ID"] == $varCurrenCity) echo " selected";?>><?=$arVariants["NAME"]?></option>
					<?
					endforeach;
					?>
					</select>
				</div>
				<div class="form-line">
					Нажмите на стрелку справа и выберите нужный магазин:<br />
					<select name="BRANCH_ID" id="BRANCH_ID"></select>
				</div>

                <div class="form-line">
                    Количество:<br />
                    <select name="COUNT" id="OK_COUNT"></select>
                </div>

				<div class="form-line" style="padding:0 20px;">
				<?
				$btnID = 'btn_'.rand(0, 99999)
				?>
					<label><input type="checkbox" checked="checked" onclick="checkPrivancy(this, '<?=$btnID?>');" /> Я согласен(на) на обработку персональных данных в соответствии с <a href="/upload/polozhenie.pdf">Положением об обработке персональных данных</a>. *</label>
				</div>
				<div class="button-container">
					<a href="#" class="btn btn-danger" id="<?=$btnID?>" onClick="ym(48069854, 'reachGoal', 'BUY_1_CLICK'); return OneClickSubmitOrder();" id="oneClickSendBtn">Оформить заказ</a>
				</div>
			</div>
		</form>
	</div>
</div>
<script>
var oneClickFilials = <?=json_encode($arResult['FILIALS']['FILIALS'])?>;
var oneClickItem = <?=json_encode($arResult['ITEM'])?>;
var currentCity = <?=$varCurrenCity?>;
</script>