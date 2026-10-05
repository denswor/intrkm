<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$APPLICATION->IncludeComponent(
    "bitrix:sale.basket.basket.line",
    "header_ucenka",
    array(
        "PATH_TO_BASKET" => "/order/",
        "PATH_TO_PERSONAL" => SITE_DIR."personal/",
        "PATH_TO_PROFILE" => SITE_DIR."personal/",
        "PATH_TO_REGISTER" => SITE_DIR."login/",
        "POSITION_FIXED" => "N",
        "SHOW_AUTHOR" => "N",
        "SHOW_EMPTY_VALUES" => "N",
        "SHOW_NUM_PRODUCTS" => "Y",
        "SHOW_PERSONAL_LINK" => "N",
        "SHOW_PRODUCTS" => "N",
        "SHOW_TOTAL_PRICE" => "Y",
        "COMPONENT_TEMPLATE" => "header",
        "PATH_TO_ORDER" => SITE_DIR."personal/order/make/",
        "PATH_TO_AUTHORIZE" => "",
        "SHOW_REGISTRATION" => "Y",
        "HIDE_ON_BASKET_PAGES" => "N",
        "COMPOSITE_FRAME_MODE" => "Y",
        "COMPOSITE_FRAME_TYPE" => "STATIC"
    ),
    false
);?>
