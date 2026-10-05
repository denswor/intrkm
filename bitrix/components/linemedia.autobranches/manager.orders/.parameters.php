<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?><?

$arComponentParameters = array(
    "PARAMETERS" => array(
        'USER_ID' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_USER_ID'),
            'TYPE' => 'STRING',
        ),
        'COUNT_ON_PAGE' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_COUNT_ON_PAGE'),
            'TYPE' => 'STRING',
            'ADDITIONAL_VALUES' => 'N',
            'MULTIPLE' => 'N',
            'DEFAULT' => '20'
        ),
    )
);
