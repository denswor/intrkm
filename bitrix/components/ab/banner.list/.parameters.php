<?php

if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

$arComponentParameters = array(
    "PARAMETERS" => array(

        "IBLOCK_ID" => array(
            "NAME" => "ID инфоблока с баннерами",
            "TYPE" => "STRING",
            "MULTIPLE" => "N",
            "PARENT" => "BASE"
        ),

        "CACHE_TIME"  =>  Array("DEFAULT"=>3600),
    )

);