<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Оформление заказа");
$APPLICATION->SetAdditionalCss("/order/make/style.css");
?>
<?
// http://dev.1c-bitrix.ru/api_help/sale/events/events_components.php
AddEventHandler("sale", "OnSaleComponentOrderOneStepFinal", Array("LuxarSale", "OnSaleComponentOrderOneStepFinal"));
AddEventHandler("sale", "OnOrderNewSendEmail", Array("LuxarSale", "OnOrderNewSendEmail"));

$useAuthStep = false;
class LuxarSale {
	
	public static function OnSaleComponentOrderOneStepFinal($ID, $arOrder, $arParams) {
		
		$arFieldsMail = array(
			'EMAIL' => $arOrder['USER_EMAIL'],
			'ORDER_ID' => $arOrder['ID'],
		);
		CEvent::Send('INVITE_SET_OTZYV', SITE_ID, $arFieldsMail);
	}

    public static function OnOrderNewSendEmail($ORDER_ID, &$eventName, &$arFields) {
		
		CModule::IncludeModule("sale");
		CModule::IncludeModule("iblock");

		$arOrder = CSaleOrder::GetByID($ORDER_ID);
		$delivery = CSaleDelivery::GetByID($arOrder['DELIVERY_ID']);
		$payment = CSalePaySystem::GetByID($arOrder['PAY_SYSTEM_ID'], $arOrder['PERSON_TYPE_ID']);
		
		$arProps = array();
		$res = CSaleOrderPropsValue::GetOrderProps($ORDER_ID);
		while($row = $res->GetNext())
			$arProps[$row['CODE']] = $row['VALUE'];
		
		if ($arOrder['DELIVERY_ID'] == 5) //самовывоз
			$address = $arProps['BRANCH_ID'];
		else
			$address = $arProps['ADDRESS'];
		
		
		$arFields['COMMENT_NOTE'] = $arOrder['USER_DESCRIPTION'];
		$arFields['FIO'] = $arProps['FIO'];
		$arFields['PHONE'] = $arProps['PHONE'];
		$arFields['DELIVERY_TYPE'] = $delivery['NAME'];
		$arFields['DELIVERY_ADDRESS'] = $address;
		$arFields['PAYMENT'] = $payment['NAME'];
		
		$exORDER_LIST = explode("\n", $arFields['ORDER_LIST']);
		$newOrderList = array();
		
		$dbBasketItems = CSaleBasket::GetList(
			array("ID" => "ASC"),
			array("ORDER_ID" => $ORDER_ID),
			false,
			false,
			array("ID", "PRODUCT_ID")
		);
		$n = 0;
		while ($arItem = $dbBasketItems->Fetch())
		{
			if (CSaleBasketHelper::isSetItem($arItem))
				continue;
			
			$arElement = CIBlockElement::GetList(
				array(),
				array('ID' => $arItem['PRODUCT_ID']),
				false, false,
				array('PROPERTY_ID')
			)->GetNext();
		
			$newOrderList[$n] = '['.$arElement['PROPERTY_ID_VALUE'].'] '.$exORDER_LIST[$n];
			
			$n++;
		}
		
		$arFields['ORDER_LIST'] = implode("\n", $newOrderList)."\n";
		
		file_put_contents('arProps.txt', print_r($arProps, 1));
		file_put_contents('arFields.txt', print_r($arFields, 1));
	}
	
}
?>
<? if (isset($_GET['ORDER_ID'])):?>
<h1 class="block_title">Ваш заказ успешно сформирован</h1>
<? else:?>
<h1 class="block_title">Оформление заказа</h1>
<?$APPLICATION->IncludeComponent(
	"luxar:super",
	"cart_steps",
	Array(
		"COMPONENT_TEMPLATE" => "cart_steps",
        "STEP" => 2,
	)
);?>
<? endif?>

<? if(!$USER->IsAuthorized() && !isset($_GET['person_type']) && $useAuthStep): ?>
<div class="box-auth-type">
	<div class="box-auth-head">	<h2>Для продолжения,пожалуйста, пройдите авторизацию</h2></div>
	<div class="box-auth-item">
		<a href="/registratsiya/?person_type=4" class="btn-auth">Мне нужно выставить счёт</a>
	</div>
	<div class="box-auth-item">
		<a href="?person_type=3" class="btn-auth person-change">Мне не нужно выставлять счёт</a>
	</div>
</div>
<div class="box-auth-type" data-person="3" style="display: none;">
	<div class="box-auth-head">	<h2>Для продолжения,пожалуйста, пройдите авторизацию</h2></div>
	<div class="box-auth-item">
		<a href="#" onclick="return OpenRegFrom();" class="btn-auth">Краткая регистрация</a>
	</div>
	<div class="box-auth-item">
		<a href="/registratsiya/?person_type=3" class="btn-auth">Полная регистрация и право на скидку в 6%</a>
	</div>
</div>
<script>
	$(document).ready(function(){
		$(document).on('click', '.person-change', function(e){
			e.preventDefault();
			$('.box-auth-type[data-person="3"]').show();
			$(this).closest('.box-auth-type').hide();
		});
	});
</script>

<? else: ?>
<?$APPLICATION->IncludeComponent(
	"bitrix:sale.order.ajax",
	"order2022",
	array(
		"ALLOW_AUTO_REGISTER" => "Y",
		"ALLOW_NEW_PROFILE" => "N",
		"COUNT_DELIVERY_TAX" => "N",
		"COUNT_DISCOUNT_4_ALL_QUANTITY" => "N",
		"DELIVERY2PAY_SYSTEM" => "",
		"DELIVERY_NO_AJAX" => "Y",
		"DELIVERY_NO_SESSION" => "N",
		"DELIVERY_TO_PAYSYSTEM" => "p2d",
		"DISABLE_BASKET_REDIRECT" => "N",
		"ONLY_FULL_PAY_FROM_ACCOUNT" => "N",
		"PATH_TO_AUTH" => "/auth/",
		"PATH_TO_BASKET" => "/order/",
		"PATH_TO_ORDER" => "/personal/order/make/",
		"PATH_TO_PAYMENT" => "/personal/order/payment/",
		"PATH_TO_PERSONAL" => "/personal/",
		"PAY_FROM_ACCOUNT" => "Y",
		"PRODUCT_COLUMNS" => "",
		"PROP_1" => "",
		"PROP_2" => "",
		"PROP_3" => "",
		"PROP_4" => "",
		"SEND_NEW_USER_NOTIFY" => "Y",
		"SET_TITLE" => "Y",
		"SHOW_ACCOUNT_NUMBER" => "Y",
		"SHOW_PAYMENT_SERVICES_NAMES" => "Y",
		"SHOW_STORES_IMAGES" => "N",
		"TEMPLATE_LOCATION" => "popup",
		"USE_PREPAYMENT" => "N",
		"COMPONENT_TEMPLATE" => "order",
		"SHOW_NOT_CALCULATED_DELIVERIES" => "L",
		"COMPATIBLE_MODE" => "Y",
		"USE_PRELOAD" => "Y",
		"PRODUCT_COLUMNS_VISIBLE" => array(
			0 => "PREVIEW_PICTURE",
			1 => "PROPS",
		),
		"ADDITIONAL_PICT_PROP_33" => "-",
		"BASKET_IMAGES_SCALING" => "standard",
		"ALLOW_APPEND_ORDER" => "Y",
		"SPOT_LOCATION_BY_GEOIP" => "Y",
		"SHOW_VAT_PRICE" => "Y",
		"USER_CONSENT" => "N",
		"USER_CONSENT_ID" => "0",
		"USER_CONSENT_IS_CHECKED" => "Y",
		"USER_CONSENT_IS_LOADED" => "N",
		"ACTION_VARIABLE" => "soa-action",
		"USE_PHONE_NORMALIZATION" => "N",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO"
	),
	false
);
endif;
?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>