<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$ecommUrl = CSalePaySystemAction::GetParamValue('ECOMM_URL');
$certPath = CSalePaySystemAction::GetParamValue('CERT_PATH');
$certPassword = CSalePaySystemAction::GetParamValue('CERT_PASSWORD');
$paymentUrl = CSalePaySystemAction::GetParamValue('PAYMENT_URL');

$shouldPay = (strlen(CSalePaySystemAction::GetParamValue("SHOULD_PAY")) > 0) ? CSalePaySystemAction::GetParamValue("SHOULD_PAY") : $GLOBALS["SALE_INPUT_PARAMS"]["ORDER"]["SHOULD_PAY"];
$orderID = (strlen(CSalePaySystemAction::GetParamValue("ORDER_ID")) > 0) ? CSalePaySystemAction::GetParamValue("ORDER_ID") : $GLOBALS["SALE_INPUT_PARAMS"]["ORDER"]["ID"];

$dateInsert = (strlen(CSalePaySystemAction::GetParamValue("DATE_INSERT")) > 0) ? CSalePaySystemAction::GetParamValue("DATE_INSERT") : $GLOBALS["SALE_INPUT_PARAMS"]["ORDER"]["DATE_INSERT"];


// получение transaction id от сервера ecomm
require_once('Tieto.class.php');

$tieto = new Tieto();
$tieto->url = $ecommUrl;
$tieto->ssl_password = $certPassword;
$tieto->ssl_cert_path = $certPath;

if($trx_id = $tieto->GetTrxID($shouldPay*100, $tieto->CURRENCY_RUB, $_SERVER['REMOTE_ADDR'], "Оплата заказа $orderID от $dateInsert", $return))
{
    // регистрация транзакции
    $DB->Query("insert into rsb_tieto_transactions (trans_id, order_id, amount, ip) values ('".$DB->ForSql($trx_id)."', '".$DB->ForSql($orderID)."', '".$DB->ForSql($shouldPay)."', '".$DB->ForSql($_SERVER['REMOTE_ADDR'])."' )");

    ?>
    <div class="p_info">После нажатия кнопки "Оплатить заказ" Вы будете перенаправлены на страницу оплаты банка "Русский стандарт"</div>
    <div class="p_info">Безопасность платежей обеспечивается использованием SSL протокола для передачи конфиденциальной информации от клиента на сервер банка для дальнейшей обработки.</div>

    <div class="payment_rsb">
        <div class="img"><img src="<?=SITE_TEMPLATE_PATH?>/images/rsb_logo.png" alt="Банк Русский стандарт" /></div>
        <div class="red_button"><a href="<?=$paymentUrl?>?trans_id=<?=urlencode($trx_id)?>">ДЛЯ ОПЛАТЫ ЧЕРЕЗ БАНК РУССКИЙ СТАНДАРТ НАЖМИТЕ СЮДА</a></div>
    </div>

    <?

}
else
{
    print $tieto->GetLastError();
    ?>
    <div>Ошибка связи с сервером Банка. Приносим свои извинения за неудобства. Оплата через пластиковую карту в данный момент невозможна.</div>
    <?
}

