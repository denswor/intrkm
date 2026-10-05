<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "На странице можно заполнить анкету для открытия магазина по франчайзи");
$APPLICATION->SetTitle("Анкета на открытие франчайзингового магазина");
?><h1 class="block_title">Анкета на открытие франчайзингового магазина</h1>
<?$APPLICATION->IncludeComponent(
	"ab:webform",
	"franchise",
	Array(
		"EMAIL" => "drift@interkom-l.ru",
		"EVENT_TEMPLATE_ID" => 27,
		"FIELDS" => "FIO,PHONE,EXPERIENCE,ADDRESS,SQUARE,INVESTMENT,SELF_CAPITAL,LOAN_CAPITAL,EXPERIENCE_GENERAL,DESCRIPTION",
		"IBLOCK_ID" => "41"
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>