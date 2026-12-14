<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: private, no-store');
$state = $_SESSION['ik_sale'] ?? ['version'=>0];
$profile = null;
if ($USER->IsAuthorized()) {
    $row = \Bitrix\Main\UserTable::getByPrimary((int)$USER->GetID(), [
        'select'=>['NAME','LAST_NAME','EMAIL','PERSONAL_PHONE','PERSONAL_MOBILE']
    ])->fetch();
    if ($row) {
        $phone = $row['PERSONAL_PHONE'] ?: ($row['PERSONAL_MOBILE'] ?? '');
        if (!$phone) {
            $authPhone = \Bitrix\Main\UserPhoneAuthTable::getByPrimary((int)$USER->GetID(),
                ['select'=>['PHONE_NUMBER']])->fetch();
            $phone = $authPhone['PHONE_NUMBER'] ?? '';
        }
        $profile = [
            'first'=>(string)$row['NAME'],'last'=>(string)$row['LAST_NAME'],
            'buyer'=>trim($row['NAME'].' '.$row['LAST_NAME']),
            'phone'=>$phone,
            'email'=>(string)$row['EMAIL'],
        ];
    }
}
$cart = [];
if (!empty($state['fuser']) && \Bitrix\Main\Loader::includeModule('sale')) {
    foreach (\Bitrix\Sale\Basket::loadItemsForFUser($state['fuser'],'lm') as $item) {
        $cart[$item->getProductId()] = (int)$item->getQuantity();
    }
}
