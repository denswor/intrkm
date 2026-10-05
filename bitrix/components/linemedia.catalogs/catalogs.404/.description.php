<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
    "NAME" => GetMessage("LM_CATALOGS_CATALOGS_TITLE"),
    "DESCRIPTION" => GetMessage("LM_CATALOGS_CATALOGS_DESCRIPTION"),
    "ICON" => "/images/component_icon.gif",
    "CACHE_PATH" => "Y",
    "SORT" => 100,
    "PATH" => array(
        "ID" => "linemedia.catalogs",
    	"NAME" => GetMessage("LM_CATALOGS_MODULE_NAME")
    ),
);