<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
require __DIR__.'/state.php';
$storefront=false;
$ikListing=null;
$pageTitle='Предпросмотр';
$products=require __DIR__.'/products.php';
require __DIR__.'/shell.php';
