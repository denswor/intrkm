<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
    "NAME" => GetMessage("LM_CATALOGS_CATALOG_ELEMENT_TITLE"),
    "DESCRIPTION" => GetMessage("LM_CATALOGS_CATALOG_ELEMENT_DESCRIPTION"),
    "ICON" => "/images/component_icon.gif",
    "CACHE_PATH" => "Y",
    "SORT" => 100,
    "PATH" => array(
        "ID" => "linemedia.catalogs",
        "NAME" => GetMessage("LM_CATALOGS_HIGHLOAD_TITLE"),
    ),
);
