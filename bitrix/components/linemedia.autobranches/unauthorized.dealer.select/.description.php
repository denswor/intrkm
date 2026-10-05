<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => GetMessage("LM_AUTO_BRANCES_DEALER_SELECT_NAME"),
	"DESCRIPTION" => GetMessage("LM_AUTO_BRANCES_DEALER_SELECT_DESC"),
	"ICON" => "/images/icon.gif",
	"CACHE_PATH" => "Y",
	"PATH" => array(
		"ID" => GetMessage("LM_AUTO_BRANCES_DEALER_SELECT_SECTION"),
		"CHILD" => array(
			"ID" => "auth",
			"NAME" => GetMessage("LM_AUTO_BRANCES_DEALER_SELECT_NAME")
		)
	),
);
?>