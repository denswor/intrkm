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


global $USER;

if (!in_array((int) COption::GetOptionInt('linemedia.autobranches', 'LM_AUTO_BRANCHES_USER_GROUP_DIRECTOR'), $USER->GetUserGroupArray())) {
    return;
}

$director = new \LinemediaAutoBranchesDirector($USER->GetID());

$site_base_currency = CCurrency::GetBaseCurrency();

$account = new LinemediaAutoUserAccount($USER->GetID());
$account_list = $account->getList();

$account_html = '0';
if(count($account_list) == 1) {
    $account_html = current($account_list);
} else if(count($account_list) > 1) {
    foreach($account_list as $currency => $value) {
        $account_html .= '<br />' . $currency . ': ' . $value;
    }
} else {
    $account_html = SaleFormatCurrency(0, $site_base_currency);
}

$credit_limit = LinemediaAutoTransaction::getCreditLimit($USER->GetID());
$limit_html = '0';
if(count($credit_limit) == 1) {
    $limit_html = current($credit_limit);
} else if(count($credit_limit) > 1) {
    foreach($credit_limit as $currency => $value) {
        $limit_html .= '<br />' . $currency . ': ' . $value;
    }
} else {
    $limit_html = SaleFormatCurrency(0, $site_base_currency);
}

$provided_delay = $director->getProvidedDelay();
$arResult['director'][GetMessage('LM_AUTO_MAIN_SEARCH_DEALY')] = $director->getProvidedDelay() > 0 ? $director->getProvidedDelay() . ' ' . format_by_count($director->getProvidedDelay(), GetMessage('LM_AUTO_MAIN_DAYS1'), GetMessage('LM_AUTO_MAIN_DAYS2'), GetMessage('LM_AUTO_MAIN_DAYS3')) : GetMessage('LM_AUTO_MAIN_SEARCH_DEALY_NONE');

if($director->getProvidedDelay() > 0) {

    $delay = $director->getCurrrentDelay() > 0 ? GetMessage('LM_AUTO_MAIN_SEARCH_CALCULATE_DEALY') : GetMessage('LM_AUTO_MAIN_SEARCH_CALCULATE_PASSED_DELAY');
    $delayRender = $director->getCurrrentDelay() > 0 ? $director->getCurrrentDelay() : -$director->getCurrrentDelay();

    $arResult['director'][$delay] = (bool) $delayRender ? $delayRender . ' ' . format_by_count($delayRender, GetMessage('LM_AUTO_MAIN_DAYS1'), GetMessage('LM_AUTO_MAIN_DAYS2'), GetMessage('LM_AUTO_MAIN_DAYS3')) : '-';
}




$arResult['director'][GetMessage('LM_AUTO_MAIN_SEARCH_LIMIT')] = $limit_html;
$arResult['director'][GetMessage('LM_AUTO_MAIN_SEARCH_FUNDS')] = $account_html;
$arResult['director'][GetMessage('LM_AUTO_MAIN_SEARCH_ORDER')] = (bool) $director->getMostObsoleteOrder() ? $director->getMostObsoleteOrder() : '-';

$this->IncludeComponentTemplate();




