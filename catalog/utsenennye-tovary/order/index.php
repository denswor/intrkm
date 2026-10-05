<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "Здесь хранятся ваши заказы уценённых товаров");
$APPLICATION->SetTitle("Корзина уцененных товаров");
?>
<h1 class="block_title">Корзина уцененных товаров</h1>
<?$APPLICATION->IncludeComponent(
    'luxar:super',
    'ucenka_cart',
    [
	    "AJAX_MODE" => "Y",
	    "AJAX_OPTION_ADDITIONAL" => "",
	    "AJAX_OPTION_HISTORY" => "N",
	    "AJAX_OPTION_JUMP" => "N",
	    "AJAX_OPTION_STYLE" => "Y",
    ]
)?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>