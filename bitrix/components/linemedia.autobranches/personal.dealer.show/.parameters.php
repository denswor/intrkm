<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?><?

$arShowParams = array(
    'address'       => GetMessage('LM_AUTO_BRANCHES_PARAM_ADDRESS'),
    'phones'        => GetMessage('LM_AUTO_BRANCHES_PARAM_PHONE'),
    'email'         => GetMessage('LM_AUTO_BRANCHES_PARAM_EMAIL'),
    'description'   => GetMessage('LM_AUTO_BRANCHES_PARAM_DESCRIPTION'),
    'map'           => GetMessage('LM_AUTO_BRANCHES_PARAM_MAP'),
    'branch'        => GetMessage('LM_AUTO_BRANCHES_PARAM_SHOW_TITLE'),
);

/*
 * Выбираем все филиалы для настройки "выбор филиала"
 */
CModule::IncludeModule('linemedia.autobranches');

$branches  = array('none' => '');

$oBranches = LinemediaAutoBranchesBranch::getList();

foreach($oBranches as $brachId => $oBranch) {

	$branchInfo = $oBranch->getData();

	$branches[$brachId] = $branchInfo['FIELDS']['NAME'];
}

$arComponentParameters = array(
    "PARAMETERS" => array(

	    'DEALER_ID' => array(
		    'TYPE'      => 'LIST',
		    'DEFAULT'   => 'none',
		    'PARENT'    => 'BASE',
		    'VALUES'    => $branches,
		    'NAME'      => GetMessage('LM_AUTO_BRANCHES_PARAM_DEALER_ID'),
	    ),

        'SHOW_PARAMS' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_SHOW_PARAMS'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => $arShowParams
        ),
		'CACHE_TIME' => array(
            'PARENT' => 'BASE',
            'NAME' => GetMessage('LM_AUTO_BRANCHES_PARAM_CACHE_TIME'),
            'TYPE' => 'STRING',
            'DEFAULT' => 3600
        ),
    )
);
