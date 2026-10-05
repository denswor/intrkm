<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Настройки пользователя");
?>
<h1 class="block_title">Профиль пользователя</h1>
<div class="content_container">
<?$APPLICATION->IncludeComponent("bitrix:main.profile", ".default", array(
	"AJAX_MODE" => "N",
	"AJAX_OPTION_JUMP" => "N",
	"AJAX_OPTION_STYLE" => "Y",
	"AJAX_OPTION_HISTORY" => "N",
	"SET_TITLE" => "Y",
	"USER_PROPERTY" => array(
		0 => "UF_CORP",
		1 => "UF_CORP_NAME",
		2 => "UF_CORP_ADDRESS",
		3 => "UF_CORP_INN",
		4 => "UF_CORP_KPP",
		5 => "UF_CORP_BANK",
		6 => "UF_CORP_RS",
		7 => "UF_CORP_KS",
		8 => "UF_CORP_BIK",
		9 => "UF_BUILDING",
		10 => "UF_FLAT",
		11 => "UF_LEVEL",
		12 => "UF_ENTRANCE",
		13 => "UF_CORP_POST_ADDRESS",
		14 => "UF_CORP_RESP_PHONE",
	),
	"SEND_INFO" => "N",
	"CHECK_RIGHTS" => "N",
	"USER_PROPERTY_NAME" => "",
	"AJAX_OPTION_ADDITIONAL" => "",
    "CACHE_TYPE" => "N"
	),
	false
);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>