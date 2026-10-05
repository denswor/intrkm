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
<div id="header_user_block">
<? if ($USER->IsAuthorized()):?>
	<a href="/personal/" class="user" title="Перейти в личный кабинет"><span></span> <?=$USER->GetFullName()?></a>
	<a href="/auth/?logout=yes&back_url=<?=rawurlencode($_SERVER['REQUEST_URI'])?>" title="Выйти" class="exit" onClick="return confirm('Вы действительно хотите выйти?');"></a>
<? else:?>
	<!--form action="/" method="GET" style="display: inline;" class="change_person">
		<select name="person_type" type="submit">
			<option value="3" <?= $arResult['person_type'] == '3' ? 'selected' : '' ?>>Версия для физ. лиц</option>
			<option value="4" <?= $arResult['person_type'] == '4' ? 'selected' : '' ?>>Версия для юр. лиц</option>
		</select>
	</form-->
	<a href="#" class="login" onClick="return OpenAuthFrom();"><span></span> Вход / Регистрация</a>
	
<div id="popup_auth_block" class="popup-form" style="display:none;">
	<div class="popup-form-container">
		<p>Вход</p>
		<!--h2 class="title">Вход</h2-->
		<div class="form-text">
			<?$APPLICATION->IncludeComponent(
				"bitrix:system.auth.form",
				"",
				Array(
					"FORGOT_PASSWORD_URL" => "/auth/?forgot_password=yes",
					"PROFILE_URL" => "/personal/",
					"REGISTER_URL" => "/auth/?register=yes",
					"SHOW_ERRORS" => "Y"
				)
			);?>
		</div>
	</div>
</div>
<div id="popup_reg_block" class="popup-form" style="display:none;">
	<div class="popup-form-container">
		<p>Регистрация</p>
		<!--h2 class="title">Регистрация</h2-->
		<div class="form-text">
			<?$APPLICATION->IncludeComponent("bitrix:main.register", "registration", Array(
				"AUTH" => "Y",
				"REQUIRED_FIELDS" => array(
					0 => "EMAIL",
				),
				"SET_TITLE" => "N",
				"SHOW_FIELDS" => array(
					"NAME",
					"LAST_NAME",
					"EMAIL",
					"PERSONAL_PHONE",
				),
				"SUCCESS_PAGE" => "/personal/?welcome=Y",
				"USER_PROPERTY" => "",
				"USER_PROPERTY_NAME" => "",
				"USE_BACKURL" => "Y",
			),
			false
			);?>
		</div>
	</div>
</div>

<? endif?>
</div>