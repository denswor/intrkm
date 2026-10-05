<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?><?

$arHideFields = array(
    'city'          => GetMessage('LM_AUTO_BRANCHES_FIELD_CITY'),
    'map'           => GetMessage('LM_AUTO_BRANCHES_FIELD_MAP'),
    'managers'      => GetMessage('LM_AUTO_BRANCHES_FIELD_MANAGERS'),
    'phones'        => GetMessage('LM_AUTO_BRANCHES_FIELD_PHONES'),
    'email'         => GetMessage('LM_AUTO_BRANCHES_FIELD_EMAIL'),
    'domains'       => GetMessage('LM_AUTO_BRANCHES_FIELD_DOMAINS'),
    'description'   => GetMessage('LM_AUTO_BRANCHES_FIELD_DESCRIPTION'),
    'logo'          => GetMessage('LM_AUTO_BRANCHES_FIELD_LOGO'),
    'margin'        => GetMessage('LM_AUTO_BRANCHES_FIELD_MARGIN'),
    'margin_type'   => GetMessage('LM_AUTO_BRANCHES_FIELD_MARGIN_TYPE'),
    'delivery_time' => GetMessage('LM_AUTO_BRANCHES_FIELD_DELIVERY_TIME'),
    'address'       => GetMessage('LM_AUTO_BRANCHES_FIELD_ADDRESS'),
);

$arComponentParameters = array(
    'PARAMETERS' => array(
        'ID' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_BRANCH_ID'),
            'TYPE' => 'STRING',
            'DEFAULT' => '{$_REQUEST["ID"]}'
        ),
        'USER_ID' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_USER_ID'),
            'TYPE' => 'STRING',
        ),
        'HIDE_FIELDS' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_HIDE_FIELDS'),
            'TYPE' => 'LIST',
            'VALUES' => $arHideFields,
            'MULTIPLE' => 'Y'
        ),
    )
);
