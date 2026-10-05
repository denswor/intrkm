<?php

if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

$arComponentParameters = array(
    "PARAMETERS" => array(

        "TEXT1" => array(
            "NAME" => "Текст экспресс-доставки",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "PARENT" => "BASE"
        ),

        "TEXT2" => array(
            "NAME" => "Текст резервирования",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "PARENT" => "BASE"
        ),

        "TEXT3" => array(
            "NAME" => "Текст записи в автосервис",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "PARENT" => "BASE"
        ),

        "TEXT4" => array(
            "NAME" => "Текст консультации",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "PARENT" => "BASE"
        ),

        "TEXT5" => array(
            "NAME" => "Текст жалобы",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "PARENT" => "BASE"
        ),

        "CACHE_TIME"  =>  Array("DEFAULT"=>0),
    )

);