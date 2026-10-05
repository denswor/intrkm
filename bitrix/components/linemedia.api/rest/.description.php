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

$arComponentDescription = array(
	"NAME" => GetMessage("LM_API_REST_NAME"),
	"DESCRIPTION" => GetMessage("LM_API_REST_DESCRIPTION"),
	"ICON" => "/images/component_icon.gif",
        "CACHE_PATH" => "Y",
        "SORT" => 10,
	"PATH" => array(
		"ID" => 'linemedia_api',
		"NAME" => GetMessage("LM_API_REST_SECTION_NAME"),
		"SORT" => 1,
	),
);
