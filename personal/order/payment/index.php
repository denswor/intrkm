<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$APPLICATION->SetTitle("Оплата заказа");
?>
<style>
    .print_button_order{
        zoom: 1;
        display: inline-block;
        width: 185px;
        border: 1px solid #B3B3B3;
        -moz-border-radius: 3px;
        -webkit-border-radius: 3px;
        border-radius: 3px;
        zoom: 1;
        overflow: visible;
        display: inline-block;
        height: 30px;
        line-height: 30px;
        outline: none;
        margin: 0px !important;
        padding: 0 10px 2px;
        background: #dcdcdc url(image/4.png) repeat-x left top;
        cursor: pointer;
        font-size: 10px;
        color: #365477;
        text-align: center;
        -moz-border-radius: 3px;
        -webkit-border-radius: 3px;
        border-radius: 3px;
        position: absolute; top: 20px; right: 20px;
    }
</style>
<link rel="stylesheet" type="text/css" media="print" href="<?=SITE_TEMPLATE_PATH?>/print_styles.css">
<?$APPLICATION->IncludeComponent(
	"bitrix:sale.order.payment",
	"",
	Array(
	)
);?>
<a class="print_button_order" style="" href="javascript:window.print()">Распечатать квитанцию</a>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");?>