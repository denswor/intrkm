<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");?>

<?

CModule::IncludeModule('sale');

$resTransaction = $DB->Query("select id, order_id from rsb_tieto_transactions where trans_id = '".$DB->ForSql($_REQUEST['trans_id'])."'");

if($arTransaction = $resTransaction->Fetch())
{
    $arOrder = $arOrder = CSaleOrder::GetByID($arTransaction['order_id']);
    
    $APPLICATION->IncludeComponent("bitrix:sale.order.payment.receive","",Array(
        "PAY_SYSTEM_ID" => $arOrder['PAY_SYSTEM_ID'],
        "PERSON_TYPE_ID" => $arOrder['PERSON_TYPE_ID']
    ),
    false
    );    
}
else
{
    print "Транзакция не найдена";
}


?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>