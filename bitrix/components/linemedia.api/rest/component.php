<?php

/**
 * Linemedia API
 * API module
 * Main include file
 *
 * @author  Linemedia
 * @since   22/01/2012
 *
 * @link    http://www.linemedia.ru/
 */
 
 
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (!CModule::IncludeModule("linemedia.api")) {
    ShowError(GetMessage("LM_API_MODULE_NOT_INSTALLED"));
    return;
}



/*
* Очистим вывод
*/
global $APPLICATION;
$APPLICATION->RestartBuffer();

try {
	$rest = new CAPIREST();
	$rest->listen();
} catch (Exception $e) {
	echo 'Unexpected error: ' . $e->GetMessage();
}
exit;
