<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (!CModule::IncludeModule("sale")) {
    ShowError(GetMessage("SALE_MODULE_NOT_INSTALL"));
    return;
}

if (!CModule::IncludeModule("linemedia.auto")) {
    ShowError(GetMessage("LM_AUTO_MAIN_MODULE_NOT_INSTALL"));
    return;
}

if (!CModule::IncludeModule("linemedia.autobranches")) {
    ShowError(GetMessage("LM_AUTO_BRANCHES_MODULE_NOT_INSTALL"));
    return;
}


/*
 * Установка параметров.
 */
$arParams['USER_ID'] = (int) ($arParams['USER_ID']) ? ($arParams['USER_ID']) : (CUser::GetID());

$arParams['COUNT_ON_PAGE'] = (int) ($arParams['COUNT_ON_PAGE'] > 0) ? ($arParams['COUNT_ON_PAGE']) : (20);


if ($arParams['USER_ID'] <= 0) {
    ShowError(GetMessage("LM_AUTO_BRANCHES_MODULE_NO_USER"));
    return;
}

/*
 * Список статусов.
 */
$arResult['STATUSES'] = LinemediaAutoOrder::getStatusesList();
foreach ($arResult['STATUSES'] as $status) {
    $arResult['STATUS_COLORS'][$status['ID']] = COption::GetOptionString('linemedia.auto', 'LM_AUTO_MAIN_PUBLIC_STATUS_COLOR_' . $status['ID'], '#ffffff');
}

/*
 * Менеджер.
 */
$manager = new LinemediaAutoBranchesManager($arParams['USER_ID']);

/*
 * Список доступных филиалов.
 */
$arResult['BRANCHES'] = LinemediaAutoBranchesBranch::getList(array('ID' => $manager->getBranchIDs()));

/*
 * Список доступных заказов.
 */
$orderIDs = $manager->getAccessOrderIDsList();



/*
 * Фильтрация заказов.
 */

$filter = new LinemediaAutoBasketFilter();

// Показываем заказы пользователя.
$filter->setOrderIDs($orderIDs);

if (!empty($_REQUEST['BRANCH_ID'])) {
    $dbusers = CUser::GetList(
        ($b='ID'),
        ($o='ASC'),
        array('UF_DEALER_ID' => array_map('intval', (array) $_REQUEST['BRANCH_ID'])),
        array('ID')
    );
    $userIDs = array();
    while ($user = $dbusers->Fetch()) {
        $userIDs []= (int) $user['ID'];
    }
    $userIDs = array_unique($userIDs);
    
    $filter->setUserId($userIDs);
}

if (!empty($_REQUEST['ORDER_ID'])) {
    $filter->setOrderId((int) $_REQUEST['ORDER_ID']);
}

if (!empty($_REQUEST['NAME'])) {
    $filter->setName((string) $_REQUEST['NAME']);
}

if (!empty($_REQUEST['ARTICLE'])) {
    $filter->setArticle((string) $_REQUEST['ARTICLE']);
}

if (!empty($_REQUEST['BRAND'])) {
    $filter->setBrandTitle((string) $_REQUEST['BRAND']);
}

if (!empty($_REQUEST['STATUS'])) {
    $filter->setStatus((array) $_REQUEST['STATUS']);
}


$ids = $filter->filter();

if (empty($ids)) {
    $ids = false;
}

$arNavParams = array(
    'nPageSize' => $arParams['COUNT_ON_PAGE'],
    'bDescPageNumbering' => false,
    'bShowAll' => 'Y',
);


$arResult['ORDERS'] = array();

/*
 * Получаем список каорзин пользователя.
 */
$dbbaskets = CSaleBasket::GetList(
    array('ID' => 'DESC'),
    array('ID' => $ids, '!ORDER_ID' => false),
    false,
    $arNavParams,
    array()
);


while ($basket = $dbbaskets->Fetch()) {
    
    $basket['PROPS'] = LinemediaAutoBasket::getProps($basket['ID']);
    
    $lmorder = new LinemediaAutoOrder($basket['ORDER_ID']);
    
    $order = CSaleOrder::getByID($basket['ORDER_ID']);
    
    $order['PROPS'] = $lmorder->getProps();
    
    $basket['ORDER'] = $order;
    
    $user = CUser::GetById($order['USER_ID'])->Fetch();
    
    if (!empty($user['UF_DEALER_ID'])) {
        $basket['BRANCH'] = $arResult['BRANCHES'][$user['UF_DEALER_ID']]->getData();
    }
    
    $arResult['ORDERS'][$basket['ID']] = $basket;
}

$arResult['NAV_STRING'] = $dbbaskets->GetPageNavStringEx($navComponentObject, GetMessage('MO_ORDERS'));


$this->IncludeComponentTemplate();



