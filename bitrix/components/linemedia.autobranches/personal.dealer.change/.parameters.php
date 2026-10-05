<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?><?

$arComponentParameters = array(
    "PARAMETERS" => array(
		'CACHE_TIME' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_CACHE_TIME'),
            'TYPE' => 'STRING',
            'DEFAULT' => 3600
        ),
    )
);
