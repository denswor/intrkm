<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if(!CModule::IncludeModule('linemedia.autobranches')) {
    die('Module');
}

global $USER, $APPLICATION;

if($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' && isset($_REQUEST['LM_AUTO_BRANCH_ID'])) {

    $GLOBALS['APPLICATION']->RestartBuffer();
    $_SESSION['LM_AUTO_GUEST_BRANCH_ID'] = intval($_REQUEST['LM_AUTO_BRANCH_ID']);

    $APPLICATION->set_cookie("LM_AUTO_GUEST_BRANCH_ID", intval($_REQUEST['LM_AUTO_BRANCH_ID']), time()+60*60*24*30);
    /*
     * Nazarkov I. 16.01.2015 #15129
     */
    $_COOKIE["BITRIX_SM_LM_AUTO_GUEST_BRANCH_ID"] = intval($_REQUEST['LM_AUTO_BRANCH_ID']);
}

$arResult = array();

if(isset($_COOKIE["BITRIX_SM_LM_AUTO_GUEST_BRANCH_ID"]) && intval($_COOKIE["BITRIX_SM_LM_AUTO_GUEST_BRANCH_ID"]) > 0) {
    $arResult['BRANCH_ID'] = $_SESSION['LM_AUTO_GUEST_BRANCH_ID'] = intval($_COOKIE["BITRIX_SM_LM_AUTO_GUEST_BRANCH_ID"]);
}
$arResult['BRANCH_ID'] = intval($_SESSION['LM_AUTO_GUEST_BRANCH_ID']);
$arResult['BRANCH_NAME'] = GetMessage('NOT_DETECTED');

if(intval($arResult['BRANCH_ID']) < 1) {
    $default_branch = intval(LinemediaAutoBranchesDealer::getUserDealer(false, true));
    if(LinemediaAutoBranchesBranch::isExists($default_branch)) {
        $arResult['BRANCH_ID'] = $default_branch;
        $_SESSION['LM_AUTO_GUEST_BRANCH_ID'] = $arResult['BRANCH_ID'];
        $APPLICATION->set_cookie("LM_AUTO_GUEST_BRANCH_ID", $arResult['BRANCH_ID'], time()+60*60*24*30);
    }
}

$arResult['DIALOG_SHOW'] = true; // выводить диалог
$arResult['DIALOG_SHOW_ONLOAD'] = ($arParams['DIALOG_SHOW_ONLOAD'] != 'N'); // выводить даалог при загрузке

if($USER->IsAuthorized()) return;

if(intval($arResult['BRANCH_ID']) > 0) {
    $branch = new LinemediaAutoBranchesBranch($arResult['BRANCH_ID']);
    $arResult['BRANCH_NAME'] = $branch->GetField('NAME');
}

// including cache area (result_modifier.php)
if($this->StartResultCache(false, array($_SESSION['LM_AUTO_BRANCH_ID'])))
{
    $arResult['ITEMS'] = LinemediaAutoBranchesBranch::getList(array('ACTIVE' => 'Y', '!PROPERTY_USER_HIDE' => 'Y'), array('NAME' => 'ASC'));

	$this->IncludeComponentTemplate();
}

if($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' && isset($_REQUEST['LM_AUTO_BRANCH_ID'])) {
    die();
}

?>