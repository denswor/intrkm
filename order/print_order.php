<?
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$APPLICATION->SetTitle("Печать заказа");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$getOrderId = (int)$_GET['order_id'];
/* Неавторизованному номер заказа приходит в base64_encode
 * Авторизованному $_GET['print'] = пусто
 */
?>

<?
if( (!$USER->IsAuthorized()) && (isset($_GET['print'])) ) {
    global $USER;
    if (CModule::IncludeModule("sale")) {
        $testOrder = CSaleOrder::GetByID( $getOrderId );
        if($testOrder) {
            if (!in_array(1, CUser::GetUserGroup($testOrder['USER_ID']))) {
                $USER->Authorize($testOrder['USER_ID']);
            }
        }
    }
}

// дальше чел уже авторизован по USER_ID из $testOrder (если не в группе админов)
?>

<?$APPLICATION->IncludeComponent(
    "bitrix:sale.personal.order.detail",
    "print_order",
    Array(
        "PATH_TO_LIST" => "",
        "PATH_TO_CANCEL" => "",
        "PATH_TO_PAYMENT" => "payment.php",
        "ID" => $getOrderId,
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600",
        "CACHE_GROUPS" => "N",
        "SET_TITLE" => "Y",
        "ACTIVE_DATE_FORMAT" => "d.m.Y",
        "PICTURE_WIDTH" => "110",
        "PICTURE_HEIGHT" => "110",
        "PICTURE_RESAMPLE_TYPE" => "1",
        "CUSTOM_SELECT_PROPS" => array(),
        "PROP_1" => array(),
        "PROP_3" => array(),
        "PROP_2" => array(),
        "PROP_4" => array()
    )
);?>
<? $USER->Logout();?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?> <?require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");?>