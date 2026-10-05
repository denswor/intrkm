<?php

if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

$arComponentParameters = array(
    "PARAMETERS" => array(

        "CITY" => array(
            "NAME" => "Город",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "PARENT" => "BASE"
        ),

        "CACHE_TIME"  =>  Array("DEFAULT"=>3600000000),
    )

);