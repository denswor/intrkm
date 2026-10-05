<?php
define("NO_KEEP_STATISTIC", "Y");
define("NO_AGENT_STATISTIC","Y");
define("NOT_CHECK_PERMISSIONS", true);

$HTTP_ACCEPT_ENCODING = "";
$_SERVER["HTTP_ACCEPT_ENCODING"] = "";
header('Content-type: application/json');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule('linemedia.catalogs')) {
    return;
}

$APPLICATION->IncludeComponent(
    "linemedia.catalogs:catalog.admin.appliance.tecdoc",
    ".default",
    Array(
        'ID' => $_REQUEST['element_id'],
        'CATALOG_CODE' => $_REQUEST['code'],
        'ARTICLE' => $_REQUEST['article'],
        'BRAND' => $_REQUEST['brand_title'],
        'CACHE_TIME' => 0,
        'AJAX' => 'Y'
    )
);