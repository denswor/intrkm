<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();?><?

$SECURE_SECRET = CSalePaySystemAction::GetParamValue('HASH_SECRET');

// get and remove the vpc_TxnResponseCode code from the response fields as we
// do not want to include this field in the hash calculation
$vpc_Txn_Secure_Hash = $_GET["vpc_SecureHash"];
unset($_GET["vpc_SecureHash"]);

$hashValidated = false;

if (strlen($SECURE_SECRET) > 0 && $_GET["vpc_TxnResponseCode"] == "0" ) {

    $md5HashData = $SECURE_SECRET;

    // sort all the incoming vpc response fields and leave out any with no value
    foreach($_GET as $key => $value) {
        if ($key != "vpc_SecureHash" or strlen($value) > 0) {
            $md5HashData .= $value;
        }
    }

    // Validate the Secure Hash (remember MD5 hashes are not case sensitive)
	// This is just one way of displaying the result of checking the hash.
	// In production, you would work out your own way of presenting the result.
	// The hash check is all about detecting if the data has changed in transit.
    if (strtoupper($vpc_Txn_Secure_Hash) == strtoupper(md5($md5HashData))) {
        // Secure Hash validation succeeded, add a data field to be displayed
        // later.
        $hashValidated = true;
    }
} else {
    // Secure Hash was not validated, add a data field to be displayed later.
    ?>
    Ошибка платежа. Обработка данных невозможна. Код ответа <?=htmlspecialchars($_GET["vpc_TxnResponseCode"])?>.
    <?
    AddMessage2Log("Ошибка платежа ".$_GET["vpc_Message"] );

    $DB->Query("insert into vpc_messages (`time`, `order`, `message`) values (now(), '".mysql_real_escape_string($_GET["vpc_MerchTxnRef"])."', '".mysql_real_escape_string(print_r($_GET, 1))."') ");
    return;
}

?>
<h2>Обработка платежа</h2>

<div class="news-detail block_wrap_1">

<?

if($hashValidated)
{
    $orderID = $_GET["vpc_MerchTxnRef"];
    preg_match("/^\d+/", $orderID, $match_order);
    $orderID = $match_order[0];

    $DB->Query("insert into vpc_messages (`time`, `order`, `message`) values (now(), '".mysql_real_escape_string($orderID)."', '".mysql_real_escape_string(print_r($_GET, 1))."') ");

    if($arOrder = CSaleOrder::GetByID($orderID))
    {
        $payed = doubleval($_GET['vpc_Amount'])/100;
        if($payed >= $arOrder['PRICE'])
        {
            $arFields = array(
                "PS_STATUS" => 'Y',
                "PS_STATUS_CODE" => $_GET['vpc_TxnResponseCode'],
                "PS_STATUS_DESCRIPTION" => $_GET['vpc_ReceiptNo'],
                "PS_STATUS_MESSAGE" => "{$_GET['vpc_Message']}, ReceiptNo {$_GET['vpc_ReceiptNo']}, TransactionNo {$_GET['vpc_TransactionNo']}, Amount {$_GET['vpc_Amount']}",
                "PS_SUM" => DoubleVal($payed),
                "PS_CURRENCY" => 'RUB',
                "PS_RESPONSE_DATE" => Date(CDatabase::DateFormatToPHP(CLang::GetDateFormat("FULL", LANG))),
            );

            CSaleOrder::PayOrder($arOrder["ID"], "Y");

            if(!empty($arFields)) CSaleOrder::Update($arOrder["ID"], $arFields);

            ?>
            Спасибо за оплату заказа <?=$orderID?>. Сейчас Вы будете перенаправлены в <a href="/personal/order/detail/<?=$orderID?>/">личный кабинет</a>.
            <meta http-equiv="refresh" content="1;URL='/personal/order/detail/<?=$orderID?>/'">
            <?

        }
        else
        {
            print "Оплаченная сумма меньше той, что указана в заказе. Обратитесь в тех. поддержку.";
        }
    }
    else
    {
        print "Заказ #{$orderID} не найден";
    }

}
else
{
    ?>Недостоверный ответ от сервера приема платежей. Обработка данных невозможна.<?
}

?>

</div>