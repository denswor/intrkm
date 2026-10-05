<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<div class="fast_order_fixed_container">
	<a href="#" class="fast_order_btn">Быстрый заказ</a>
	<br>
	<a href="https://vk.com/interkom_l" target="_blank" class="vk"><img src="<?=SITE_TEMPLATE_PATH?>/images/vk.png" alt=""></a>
</div>
<?$APPLICATION->IncludeComponent(
	"luxar:callback.form",
	"fast_order_fixed",
	Array(
		"COMPONENT_TEMPLATE" => "fast_order",
		"IBLOCK_TYPE" => "info",
		"IBLOCK_ID" => "76",
		"FIELDS" => array("COMMENT", "NAME", "PHONE"),
		"REQUIRED_FIELDS" => array("NAME", "PHONE"),
		"SEND_OK_MESSAGE" => "Мы скоро Вам перезвоним",
		"ID" => "fast_order_fixed"
	),
    $component
);?>