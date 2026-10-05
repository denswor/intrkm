<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?><?

$arShowFields = array(
    "NAME"                  => GetMessage('FIELD_NAME'),
    "SECOND_NAME"           => GetMessage('FIELD_SECOND_NAME'),
    "LAST_NAME"             => GetMessage('FIELD_LAST_NAME'),
    "EMAIL"                 => GetMessage('FIELD_EMAIL'),
    "PERSONAL_WWW"          => GetMessage('FIELD_PERSONAL_WWW'),
    "PERSONAL_ICQ"          => GetMessage('FIELD_PERSONAL_ICQ'),
    "PERSONAL_PHOTO"        => GetMessage('FIELD_PERSONAL_PHOTO'),
    "PERSONAL_PHONE"        => GetMessage('FIELD_PERSONAL_PHONE'),
    "PERSONAL_FAX"          => GetMessage('FIELD_PERSONAL_FAX'),
    "PERSONAL_MOBILE"       => GetMessage('FIELD_PERSONAL_MOBILE'),
    "WORK_COMPANY"          => GetMessage('FIELD_WORK_COMPANY'),
    "WORK_DEPARTMENT"       => GetMessage('FIELD_WORK_DEPARTMENT'),
    "WORK_POSITION"         => GetMessage('FIELD_WORK_POSITION'),
    "WORK_WWW"              => GetMessage('FIELD_WORK_WWW'),
    "WORK_PHONE"            => GetMessage('FIELD_WORK_PHONE'),
    "WORK_FAX"              => GetMessage('FIELD_WORK_FAX'),
    "WORK_PAGER"            => GetMessage('FIELD_WORK_PAGER'),
    "WORK_STREET"           => GetMessage('FIELD_WORK_STREET'),
    "WORK_MAILBOX"          => GetMessage('FIELD_WORK_MAILBOX'),
    "WORK_CITY"             => GetMessage('FIELD_WORK_CITY'),
    "WORK_STATE"            => GetMessage('FIELD_WORK_STATE'),
    "WORK_ZIP"              => GetMessage('FIELD_WORK_ZIP'),
    "WORK_COUNTRY"          => GetMessage('FIELD_WORK_COUNTRY'),
    "WORK_PROFILE"          => GetMessage('FIELD_WORK_PROFILE'),
);

$arComponentParameters = array(
    'PARAMETERS' => array(
        'USER_ID' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_USER_ID'),
            'TYPE' => 'STRING',
        ),
        'MANAGER_ALL' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_MANAGER_ALL'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y'
        ),
        'SHOW_FIELDS' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_SHOW_FIELDS'),
            'TYPE' => 'LIST',
            'VALUES' => $arShowFields,
            'MULTIPLE' => 'Y',
            'DEFAULT' => array('NAME', 'LAST_NAME', 'EMAIL')
        ),
        'USE_DETAIL_PAGE' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_USE_DETAIL_PAGE'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
            'REFRESH' => 'Y'
        ),
    )
);

if ($arCurrentValues['USE_DETAIL_PAGE'] == 'Y') {
    $arComponentParameters['PARAMETERS']['VARIABLE_ALIASES'] = array(
        'MANAGER_ID' => array(
            'NAME' => GetMessage('LM_AUTO_BRANCHES_MANAGER_ID'),
        )
    );
    
    $arComponentParameters['PARAMETERS']['SEF_MODE'] = array(
        'DETAIL_URL' => array(
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_DETAIL_URL'),
            'DEFAULT' => '',
            'VARIABLES' => array('MANAGER_ID')
        )
    );
}