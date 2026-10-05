<?php

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$APPLICATION->IncludeComponent("ab:processing", ".default", array(
    "INIT" => false,
    "PATH_TO_AJAX" => "/order/ajax.php",

    "CACHE_TYPE" => "N",

    "DELIVERY_SERVICES" => array(
        array(
            'ID' => 1,
            'TYPE' => 'express'
        ),

        array(
            'ID' => 3,
            'TYPE' => 'transport'
        ),

        array(
            'ID' => 2,
            'TYPE' => 'self'
        ),
    ),

    'EXPRESS_DELIVERY_TIMES' => array(
        1 => 'с 8 до 10',
        2 => 'с 10 до 12',
        3 => 'с 12 до 14',
        4 => 'с 14 до 16',
        5 => 'с 16 до 18',
        6 => 'с 18 до 20',
    ),

    "FIELDS" => array(
        array(
            'NAME' => 'Улица',
            'CODE' => 'STREET',
            'MANDATORY' => true,
            'USER_FIELD' => 'PERSONAL_STREET'
        ),

        array(
            'NAME' => 'Дом / Корпус',
            'CODE' => 'BUILDING',
            'MANDATORY' => true,
            'USER_FIELD' => 'UF_BUILDING'
        ),

        array(
            'NAME' => 'Квартира',
            'CODE' => 'FLAT',
            'MANDATORY' => true,
            'USER_FIELD' => 'UF_FLAT'
        ),

        array(
            'NAME' => 'Этаж',
            'CODE' => 'LEVEL',
            'MANDATORY' => false,
            'USER_FIELD' => 'UF_LEVEL'
        ),

        array(
            'NAME' => 'Подъезд',
            'CODE' => 'ENTRANCE',
            'MANDATORY' => false,
            'USER_FIELD' => 'UF_ENTRANCE'
        ),

        array(
            'NAME' => 'Индекс',
            'CODE' => 'ZIP',
            'MANDATORY' => false,
            'USER_FIELD' => 'PERSONAL_ZIP'
        ),

        array(
            'NAME' => 'Дата доставки',
            'CODE' => 'DELIVERYDATE',
            'MANDATORY' => false,
            'TYPE' => 'date'
        )
    ),




	),
	false
);

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");