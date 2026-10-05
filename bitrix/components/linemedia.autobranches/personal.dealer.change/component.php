<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (!CModule::IncludeModule("linemedia.auto")) {
    ShowError(GetMessage("LM_AUTO_MAIN_MODULE_NOT_INSTALL"));
    return;
}

if (!CModule::IncludeModule("linemedia.autobranches")) {
    ShowError(GetMessage("LM_AUTO_BRANCHES_MODULE_NOT_INSTALL"));
    return;
}

if (!CUser::IsAuthorized()) {
    $APPLICATION->AuthForm();
    return;
}


/*
 * Установка параметров.
 */
$arParams['CACHE_TIME'] = (int) (!empty($arParams['CACHE_TIME'])) ? ($arParams['CACHE_TIME']) : (3600);



$arResult = array('ERRORS' => array());


// Список флилиалов.
$cache = new CPHPCache();
$ctime = $arParams['CACHE_TIME'];
$ckey  = 'lm-auto-branches-branches';
if ($cache->InitCache($ctime, $ckey)) {
    $arResult['BRANCHES'] = $cache->GetVars();
} else {
    $arResult['BRANCHES'] = LinemediaAutoBranchesBranch::getList(array('ACTIVE' => 'Y'));
    
    $cache->StartDataCache();
    $cache->EndDataCache($arResult['BRANCHES']);
}


// Смена филиала.
if (check_bitrix_sessid() && !empty($_POST) && !empty($_POST['branch'])) {
    
    $branch_id = (int) $_POST['branch'];
    
    if (array_key_exists($branch_id, $arResult['BRANCHES'])) {
        $user = new LinemediaAutoBranchesUser(CUser::GetID());
        
        $user->setChangeBranch($branch_id);
        
        $arResult['SUCCESS'] = GetMessage('LM_AUTO_BRANCHES_SUCCESS');
        /*
        $user = new CUser();
        if (!$user->Update(CUser::GetID(), array('UF_DEALER_ID' => $branch_id))) {
            $arResult['ERRORS'] []= $user->LAST_ERROR;
        }*/
    } else {
        $arResult['ERRORS'] []= GetMessage('LM_AUTO_BRANCHES_ERROR_WRONG_BRANCH');
    }
}

// Пользователь.
$arUser = CUser::getByID(CUser::GetID())->Fetch();

$arResult['USER_BRANCH'] = $arUser['UF_DEALER_ID'];

$this->IncludeComponentTemplate();



