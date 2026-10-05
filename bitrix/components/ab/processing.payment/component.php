<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

// если пользователь неавторизован, отправляем его на форму авторизации
if(!$USER->IsAuthorized())
{
    $user = new CUser;

	$arUserFields = array(
		'ACTIVE' => 'Y',
		'GROUP_ID' => array(),
		'NAME' => '',
		'PASSWORD' => GetRandomWord(7)
	);

	$arUserFields['LOGIN'] = 'customer'.microtime(true);
	$arUserFields['EMAIL'] = $arUserFields['LOGIN'].'@customers.interkom-l.ru';
	
	$uid = $user->Add($arUserFields);
	$USER->Authorize($uid);
	
	//$this->IncludeComponentTemplate('auth');
   // return;
}

CModule::IncludeModule('sale');
$templateName = '';

// проверка количества товаров в корзине
$dbBasketItems = CSaleBasket::GetList(
    array(
        "NAME" => "ASC",
        "ID" => "ASC"
    ),
    array(
        "FUSER_ID" => CSaleBasket::GetBasketUserID(),
        "LID" => SITE_ID,
        "ORDER_ID" => "NULL",
        "CAN_BUY" => "Y",
        "DELAY" => "N"
    )
);

if(!$dbBasketItems->Fetch())
{
    $this->IncludeComponentTemplate('go2basket');
    return;
}

// если пришли на форму раньше, чем заполнили доставку
/*if( !$_SESSION['DELIVERY']['OK'] )
{
    $this->IncludeComponentTemplate('go2delivery');
    return;
}*/

$rsUser = $USER->GetByID($USER->GetID());
$arUser = $rsUser->Fetch();
$arUser['UF_CORP'] ? $person_type = 2 : $person_type = 1;

$resPaySystems = CSalePaySystem::GetList(
    array("SORT" => "ASC"),
    array(
        'ACTIVE' => 'Y',
        "PERSON_TYPE_ID" => $person_type
    )
);

while($arPaySystem = $resPaySystems->Fetch())
{
    $arPaySystem['IMAGE'] = SITE_TEMPLATE_PATH."/images/img_pay_logo_{$arPaySystem['ID']}.png";
    $arResult['PaySystems'][$arPaySystem['ID']] = $arPaySystem;
}

if( ($_POST['pay_method'] > 0) && array_key_exists($_POST['pay_method'], $arResult['PaySystems'])  )
{
    $_SESSION['PAYMENT']['ID'] = intval($_POST['pay_method']);
}

if($_POST['checkPayment'] > 0)
{
    $_SESSION['PAYMENT']['OK'] = false;

    if($_SESSION['PAYMENT']['ID'] > 0)
    {
        $_SESSION['PAYMENT']['OK'] = true;
		
		$_POST['checkPayment'] = 0;
		
        $_REQUEST['step'] = $_GET['step'] = $_POST['step'] = 4;

        $APPLICATION->RestartBuffer();

        $APPLICATION->IncludeComponent("ab:processing", ".default", array(
            "INIT" => false,
            "PATH_TO_AJAX" => "/order/ajax.php",
            "DELIVERY_SERVICES" => $arParams['DELIVERY_SERVICES'],
            "FIELDS" => $arParams['FIELDS'],
            "EXPRESS_DELIVERY_TIMES" => $arParams["EXPRESS_DELIVERY_TIMES"]
            ),
            false
        );
		
		die(); // нужно делать так!
        return; // шаблон этого компонента больше не нужен
    }
    else
    {
        $arResult['PAYMENT_ERROR'] = "Выберите способ оплаты";
    }
}

$this->IncludeComponentTemplate($templateName);
