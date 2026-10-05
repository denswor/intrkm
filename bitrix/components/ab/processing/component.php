<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

$arResult['STEP'] = $_REQUEST['step'];

if($arParams['INIT'])
{
    $this->IncludeComponentTemplate('init');
    return;
}

if(intval($_REQUEST['purchase_methods']) > 0)
{
    $_SESSION['PURCHASE_METHOD'] = intval($_REQUEST['purchase_methods']);
}

if(isset($_REQUEST['field_NOTE'])) {
	$_SESSION['COMMENT_NOTE'] = addslashes($_REQUEST['field_NOTE']);
}

if(!InGroup(UG_OPT)){
    switch($arResult['STEP'])
    {
        case 'popquick' : $this->IncludeComponentTemplate('popquick'); break;
        case 'quick' : $this->IncludeComponentTemplate('quick'); break;
        case '2' : //$this->IncludeComponentTemplate('auth'); break;
		case '3' : 
		case '4' : 
			$this->IncludeComponentTemplate('delivery');
			$this->IncludeComponentTemplate('payment');
			$this->IncludeComponentTemplate('profile');
			break;
        case '5' : $this->IncludeComponentTemplate('confirm'); break;
        default: 
			$arResult['STEP'] = 1;
			$this->IncludeComponentTemplate('cart');
    }
}
else{
	
	if(isset($_POST['city'])) {
		$_SESSION['DELIVERY']['SELF_CITY'] = intval($_POST['city']);
		$_SESSION['USER_CITY_ID'] = intval($_POST['city']);	
		
		if(isset($_POST['shop'])) {
			$_SESSION['USER_SHOP_ID'] = intval($_POST['shop']);
			$_SESSION['DELIVERY']['SELF_SHOP'] = intval($_POST['shop']);
		}
		$_SESSION['DELIVERY_POINT'] = false;
		
		$_SESSION['PAYMENT']['OK'] = true;
		$_SESSION['DELIVERY']['OK'] = true;
		$_SESSION['CONFIRM']['OK'] = 1;
		
	}
	else {
	
		$_SESSION['DELIVERY']['COST'] = 0 ;
		$_SESSION['DELIVERY']['ID'] = 2;
		$_SESSION['DELIVERY']['SELF_CITY'] = 109;
		$_SESSION['DELIVERY']['SELF_SHOP'] = 72543;
		$_SESSION['DELIVERY']['OK'] = true;

		$_SESSION['PAYMENT']['ID'] = 6;
		$_SESSION['PAYMENT']['OK'] = true;


		$_SESSION['CONFIRM']['OK'] = 1;
	}
    
    

    switch($arResult['STEP'])
    {
        case 'popquick' : $this->IncludeComponentTemplate('popquick'); break;
        case 'quick' : $this->IncludeComponentTemplate('quick'); break;
        case '2' : $this->IncludeComponentTemplate('auth'); break;
        case '3' : $this->IncludeComponentTemplate('confirm');  break;
        default: $arResult['STEP'] = 1; $this->IncludeComponentTemplate('cart');
    }
}
