<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Оформление заказа");
?>

<h1 class="block_title">Оформление заказа</h1>
<?$APPLICATION->IncludeComponent(
	'luxar:super',
	'ucenka_order_make',
	[
	]
)?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>