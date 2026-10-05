<?php 

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

$arParams['CODE'] = trim($arParams['CODE']);
if (empty($arParams['CODE'])) {
    $arParams['CODE'] = 'APPLIANCE';
}

$arParams['HEADER'] = trim($arParams['HEADER']);
if (empty($arParams['HEADER'])) {
    $arParams['HEADER'] = GetMessage('LM_CATALOGS_APPLIANCE_HEADER');
}

$arParams['SUBHEADER'] = trim($arParams['SUBHEADER']);
if (empty($arParams['SUBHEADER'])) {
    $arParams['SUBHEADER'] = GetMessage('LM_CATALOGS_APPLIANCE_SUBHEADER');
}

$arParams['UNIQID'] = trim($arParams['UNIQID']);
if (empty($arParams['UNIQID'])) {
    $arParams['UNIQID'] = uniqid();
}

$arParams['CATALOG'] = trim($arParams['CATALOG']);

$arParams['BRAND'] = trim($arParams['BRAND']);
$arParams['MODEL'] = trim($arParams['MODEL']);
$arParams['MODIF'] = trim($arParams['MODIF']);


/*
 * ?????????? ????????????.
 */
if (!empty($_POST) && isset($_POST['catalog-appliance'])) {
	
	$appliance = (array) $_POST['appliance'];
	
	$appliance['SRC'] = 'CATALOG';
	
	if (!empty($_POST['appliance'])) {
		setcookie(
			'LM_CATALOGS_'.$arParams['CODE'],
			json_encode($appliance),
			strtotime('+1 year'),
			'/'
		);
	} else {
		setcookie(
			'LM_CATALOGS_'.$arParams['CODE'],
			null,
			-1,
			'/'
		);
	}
    
    /*
     * ????????? ????????????.
     */
	if (!empty($_POST['appliance'])) {
		$_COOKIE['LM_CATALOGS_'.$arParams['CODE']] = json_encode($appliance);
	} else {
		unset($_COOKIE['LM_CATALOGS_'.$arParams['CODE']]);
	}
	
	/*
    if (isset($_POST['ajax'])) {
        $APPLICATION->RestartBuffer();
        exit();
    } else {
		if (!empty($_POST['appliance'])) {
			$_COOKIE['LM_CATALOGS_'.$arParams['CODE']] = json_encode((array) $_POST['appliance']);
		} else {
			unset($_COOKIE['LM_CATALOGS_'.$arParams['CODE']]);
		}
    }
    */
}

$arResult = array('APPLIANCE' => json_decode($_COOKIE['LM_CATALOGS_'.$arParams['CODE']], true));


// ?????? ??? ??????? ?????, ??????? ? ???????????.
$arResult['AJAXLINK'] = $this->GetPath().'/autos.php';

// ????????? ??? ajax-???????.
$arResult['AJAXPARAMS'] = $arParams;

// ??????????? jQuery.
CUtil::InitJSCore(array('jquery'));


// ?????????? ??????? ??????????.
$this->IncludeComponentTemplate();
