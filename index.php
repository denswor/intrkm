<?php
if ((getenv('DDEV_SITENAME') === 'interkom' || getenv('DDEV_PROJECT') === 'interkom')
    && strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]) === 'new.interkom.ddev.site') {
    define('IK_STOREFRONT', true);
    require $_SERVER['DOCUMENT_ROOT'].'/local/templates/interkom/start.php';
    return;
}

define('INDEX_PAGE', true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "Интернет-магазин автозапчастей Интерком занимается оптовой и розничной продажей автозапчастей и аксессуаров для легковых отечественных и импортных автомобилей.");
$APPLICATION->SetPageProperty("title", "Интерком-Л интернет-магазин автозапчастей в Челябинске");
$APPLICATION->SetTitle("Интерком - автозапчасти в Челябинске");
?><?$APPLICATION->IncludeComponent(
	"luxar:super",
	"index_slider_fast_order",
	Array(
		"COMPONENT_TEMPLATE" => "index_slider_fast_order"
	)
);?>&nbsp; &nbsp;<?$APPLICATION->IncludeComponent(
	"luxar:super",
	"popularnye_tovary",
	Array(
		"COMPONENT_TEMPLATE" => "popularnye_tovary"
	)
);?> <?$APPLICATION->IncludeComponent(
	"luxar:super",
	"nashi_preimushestva",
	Array(
		"COMPONENT_TEMPLATE" => "nashi_preimushestva"
	)
);?> <?$APPLICATION->IncludeComponent(
	"luxar:super",
	"sale",
	Array(
		"COMPONENT_TEMPLATE" => "sale"
	)
);?>
<div class="page_container text">
	 <?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_RECURSIVE" => "Y",
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"PATH" => "/include/index_text.php"
	)
);?>
</div>
 <?$APPLICATION->IncludeComponent(
	"luxar:super",
	"rabota_s_nami",
	Array(
		"COMPONENT_TEMPLATE" => "rabota_s_nami"
	)
);?> <?$APPLICATION->IncludeComponent(
	"luxar:super",
	"popularnye_elementy",
	Array(
		"COMPONENT_TEMPLATE" => "popularnye_elementy"
	)
);?> <?$APPLICATION->IncludeComponent(
	"luxar:super",
	"articles_tab",
	Array(
		"COMPONENT_TEMPLATE" => "articles_tab"
	)
);?> 
<?$APPLICATION->IncludeComponent(
	"luxar:super",
	"partners_slider",
	Array(
		"COMPONENT_TEMPLATE" => "partners_slider"
	)
);?> 
<div class="page_container text">
	 <?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_RECURSIVE" => "Y",
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"PATH" => "/include/index_text_down.php"
	)
);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>