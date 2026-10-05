<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();


if(in_array($arParams['STEP'], array('quick')))
{
    $arResult['STEPS'][] = array(
        'NAME' => 'Корзина',
        'ACTIVE' => false
    );

    $arResult['STEPS'][] = array(
        'NAME' => 'Быстрый заказ',
        'ACTIVE' => true
    );

}
else
{

    $arResult['STEPS'][] = array(
        'NAME' => 'Корзина',
        'ACTIVE' => in_array($arParams['STEP'], array(1,2))
    );

    $arResult['STEPS'][] = array(
        'NAME' => 'Оформление заказа',
        'ACTIVE' => in_array($arParams['STEP'], array(3, 4))
    );

    /*$arResult['STEPS'][] = array(
        'NAME' => 'Оплата',
        'ACTIVE' => in_array($arParams['STEP'], array(4))
    );*/

    $arResult['STEPS'][] = array(
        'NAME' => 'Подтверждение заказа',
        'ACTIVE' => in_array($arParams['STEP'], array(5))
    );
}



$this->IncludeComponentTemplate();