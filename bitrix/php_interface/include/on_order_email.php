<?php


AddEventHandler("sale", "OnOrderNewSendEmail", "bxModifySaleMails");

function bxModifySaleMails($orderID, &$eventName, &$arFields) {
	
	global $USER;	
	$rsUser = CUser::GetByID($USER->GetID());
	$arUser = $rsUser->Fetch();
					 
	$dbOrderProps = CSaleOrderPropsValue::GetList(
		array("SORT" => "ASC"),
		array("ORDER_ID" => $orderID, "CODE"=>array("PHONE"))
	);
	
	while ($arOrderProps = $dbOrderProps->GetNext()) {
		$order_phone = $arOrderProps['VALUE'];
	}
	
	$arFields['PERSONAL_PHONE'] = $arUser['PERSONAL_PHONE'] . '; ' . $order_phone;
}

?>
