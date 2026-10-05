<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule('catalog');
CModule::IncludeModule("sale");

$make_order = $_REQUEST['make_order'];

//if ($isShowOrderBlock)
{
	$APPLICATION->IncludeComponent("sozdavatel:sale.order.ajax.opt",
		"",
		Array(
			"MAKE_ORDER" => $make_order,
			"VALUES" => $_REQUEST,
			),
		false
	);
}
?>