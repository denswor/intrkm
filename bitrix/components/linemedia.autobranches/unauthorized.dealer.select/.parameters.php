<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$arComponentParameters = array(
	"PARAMETERS" => array(
        'DIALOG_SHOW_ONLOAD' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_DIALOG_SHOW_ONLOAD'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'Y',
        ),
		"CACHE_TIME"  =>  Array("DEFAULT"=>3600),
	)
);
?>