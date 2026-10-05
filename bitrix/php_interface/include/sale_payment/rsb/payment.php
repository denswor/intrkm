<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$vpcURL = CSalePaySystemAction::GetParamValue('vpcURL');
$accessCode = CSalePaySystemAction::GetParamValue('ACCESS_CODE');
$SECURE_SECRET = CSalePaySystemAction::GetParamValue('HASH_SECRET');
$merchantID = CSalePaySystemAction::GetParamValue('MERCHANT_ID');
$returnURL = CSalePaySystemAction::GetParamValue('RETURN_URL');

$shouldPay = (strlen(CSalePaySystemAction::GetParamValue("SHOULD_PAY")) > 0) ? CSalePaySystemAction::GetParamValue("SHOULD_PAY") : $GLOBALS["SALE_INPUT_PARAMS"]["ORDER"]["SHOULD_PAY"];
$currency = (strlen(CSalePaySystemAction::GetParamValue("CURRENCY")) > 0) ? CSalePaySystemAction::GetParamValue("CURRENCY") : $GLOBALS["SALE_INPUT_PARAMS"]["ORDER"]["CURRENCY"];
$orderID = (strlen(CSalePaySystemAction::GetParamValue("ORDER_ID")) > 0) ? CSalePaySystemAction::GetParamValue("ORDER_ID") : $GLOBALS["SALE_INPUT_PARAMS"]["ORDER"]["ID"];
$orderID .= '/'.time();

$dateInsert = (strlen(CSalePaySystemAction::GetParamValue("DATE_INSERT")) > 0) ? CSalePaySystemAction::GetParamValue("DATE_INSERT") : $GLOBALS["SALE_INPUT_PARAMS"]["ORDER"]["DATE_INSERT"];

$orderInfo = $orderID;


$md5HashData = $SECURE_SECRET;
$md5HashData .= AddParamToURL('Title', 'PHP', $vpcURL, true);
$md5HashData .= AddParamToURL('vpc_AccessCode', $accessCode, $vpcURL);
$md5HashData .= AddParamToURL('vpc_Amount', $shouldPay*100, $vpcURL);
$md5HashData .= AddParamToURL('vpc_Command', 'pay', $vpcURL);
$md5HashData .= AddParamToURL('vpc_Locale', 'RU_ru', $vpcURL);
$md5HashData .= AddParamToURL('vpc_MerchTxnRef', $orderID, $vpcURL);
$md5HashData .= AddParamToURL('vpc_Merchant', $merchantID, $vpcURL);
$md5HashData .= AddParamToURL('vpc_OrderInfo', $orderInfo, $vpcURL);
$md5HashData .= AddParamToURL('vpc_ReturnURL', $returnURL, $vpcURL);
$md5HashData .= AddParamToURL('vpc_Version', '1', $vpcURL);

if (strlen($SECURE_SECRET) > 0) {
    $vpcURL .= "&vpc_SecureHash=" . strtoupper(md5($md5HashData));
}

function AddParamToURL($key, $value, &$url, $first_run = false)
{
    if($first_run)
    {
        $url .= '?';
    }
    else
    {
        $url .= '&';
    }

    $url .= urlencode($key) .'='.urlencode($value);

    return $value;

}

?>
<div class="p_info">После нажатия кнопки "Оплатить заказ" Вы будете перенаправлены на страницу оплаты банка "Русский стандарт"</div>
<div class="p_info">Безопасность платежей обеспечивается использованием SSL протокола для передачи конфиденциальной информации от клиента на сервер банка для дальнейшей обработки.</div>

<div class="payment_rsb">
    <div class="img"><img src="<?=SITE_TEMPLATE_PATH?>/images/rsb_logo.png" alt="Банк Русский стандарт" /></div>
    <div class="red_button"><a href="<?=$vpcURL?>">ДЛЯ ОПЛАТЫ ЧЕРЕЗ БАНК РУССКИЙ СТАНДАРТ НАЖМИТЕ СЮДА</a></div>
</div>

<?
