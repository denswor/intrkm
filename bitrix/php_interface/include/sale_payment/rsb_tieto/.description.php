<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();?><?

$psTitle = "Банк Русский стандарт";
$psDescription = "Оплата пластиковой картой через банк Русский стандарт (TIETO ECOMM)";

$arPSCorrespondence = array(

		"ECOMM_URL" => array(
				"NAME" => "Адрес сервера ECOMM",
				"DESCR" => "",
				"VALUE" => "",
				"TYPE" => ""
			),

        "CERT_PATH" => array(
                "NAME" => "Путь к объединенному файлу сертификатов",
                "DESCR" => "",
                "VALUE" => "",
                "TYPE" => ""
            ),

		"CERT_PASSWORD" => array(
				"NAME" => "Пароль к файлу сертификатов",
				"DESCR" => "",
				"VALUE" => "",
				"TYPE" => ""
			),

        "PAYMENT_URL" => array(
                    "NAME" => "Адрес страницы для оплаты",
                    "DESCR" => "",
                    "VALUE" => "",
                    "TYPE" => ""
                ),
		"SHOULD_PAY" => array(
            "NAME" => "SHOULD_PAY",
            "DESCR" => "",
            "VALUE" => "PRICE",
            "TYPE" => "ORDER"
				),
		"ORDER_ID" => array(
            "NAME" => "ORDER_ID",
            "DESCR" => "",
            "VALUE" => "ID",
            "TYPE" => "ORDER"
         ),
		 "DATE_INSERT" => array(
            "NAME" => "DATE_INSERT",
            "DESCR" => GetMessage("MM_DATE_INSERT_DESC"),
            "VALUE" => "DATE_INSERT",
            "TYPE" => "ORDER"
         ),
	);
?>
