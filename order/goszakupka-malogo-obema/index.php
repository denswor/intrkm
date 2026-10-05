<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Госзакупка малого объема");
?>
<h1 class="block_title">Госзакупка малого объема</h1>
<?$APPLICATION->IncludeComponent(
	"luxar:super",
	"basket_berezka",
	Array(
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO"
	)
);?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>