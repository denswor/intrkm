<?php

if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

$arComponentParameters = array(
    "PARAMETERS" => array(

        "DEFAULT_CITY" => array(
            "NAME" => "Город по умолчанию",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "PARENT" => "BASE"
        ),

        "CACHE_TIME"  =>  Array("DEFAULT"=>0),
    )

);