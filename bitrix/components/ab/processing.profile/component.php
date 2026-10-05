<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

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


if(!$USER->IsAuthorized())
{
	$this->IncludeComponentTemplate('auth');
    return;
}

$arUser = CUser::GetByID($USER->GetID())->GetNext();
$arUser['UF_CORP'] ? $person_type = 2 : $person_type = 1;


$arResult['FIELDS'] = array(
	'LAST_NAME' => array(
		'NAME' => 'Фамилия',
		'REQUIRED' => true,
		'VALUE' => $arUser['LAST_NAME'],
	),
	'NAME' => array(
		'NAME' => 'Имя',
		'REQUIRED' => true,
		'VALUE' => $arUser['NAME'],
	),
	'SECOND_NAME' => array(
		'NAME' => 'Отчество',
		'REQUIRED' => false,
		'VALUE' => $arUser['SECOND_NAME'],
	),
	'PERSONAL_PHONE' => array(
		'NAME' => 'Контактный телефон',
		'REQUIRED' => true,
		'VALUE' => $arUser['PERSONAL_PHONE'],
	),
);

if ($_SESSION['PAYMENT']['ID'] == 6)
{
	$arResult['FIELDS']['UF_CORP_NAME'] = array(
		'NAME' => 'Название организации',
		'REQUIRED' => true,
		'VALUE' => $arUser['UF_CORP_NAME'],
	);
	$arResult['FIELDS']['UF_CORP_INN'] = array(
		'NAME' => 'ИНН',
		'REQUIRED' => true,
		'VALUE' => $arUser['UF_CORP_INN'],
	);
	$arResult['FIELDS']['UF_CORP_KPP'] = array(
		'NAME' => 'КПП',
		'REQUIRED' => false,
		'VALUE' => $arUser['UF_CORP_KPP'],
	);
	$arResult['FIELDS']['UF_CORP_ADDRESS'] = array(
		'NAME' => 'Юридический адрес',
		'REQUIRED' => true,
		'VALUE' => $arUser['UF_CORP_ADDRESS'],
	);
	$arResult['FIELDS']['UF_CORP_POST_ADDRESS'] = array(
		'NAME' => 'Фактический адрес',
		'REQUIRED' => true,
		'VALUE' => $arUser['UF_CORP_POST_ADDRESS'],
	);
	$arResult['FIELDS']['UF_CORP_RESP_PHONE'] = array(
		'NAME' => 'Контактный телефон организации',
		'REQUIRED' => true,
		'VALUE' => $arUser['UF_CORP_RESP_PHONE'],
	);
}

if (isset($_POST['checkProfile']))
{
	if ($_POST['checkProfile'] == 1)
	{
		$arResult['PROFILE_ERROR'] = '';
		$_SESSION['PROFILE']['OK'] = false;
		
		// Проверяем доставку
		if ($_SESSION['DELIVERY']['OK'] != true)
		{
			$arResult['PROFILE_ERROR'].= 'Ошибка способа доставки. Укажите корректный способ доставки<br />';
		}
		
		// Проверяем оплату
		if ($_SESSION['PAYMENT']['OK'] != true)
		{
			$arResult['PROFILE_ERROR'].= 'Ошибка способа оплаты. Укажите корректный способ оплаты';
		}
		
		// Проверяем профиль
		$arUserFields = array();
		foreach ($arResult['FIELDS'] as $key => $arField)
		{
			if (!empty($_POST['field_'.$key]) && $_POST['field_'.$key] != $arUser[$key])
				$arUserFields[$key] = $_POST['field_'.$key];
			
			if ($arField['REQUIRED'] == true && empty($_POST['field_'.$key]))
				$arResult['PROFILE_ERROR'].= 'Вы не заполнили обязательное поле &laquo;'.$arField['NAME'].'&raquo;<br>';
		}
		
		if (sizeof($arUserFields) > 0)
		{
			$user = new CUser;
			if (!$user->Update($USER->GetID(), $arUserFields))
				$arResult['PROFILE_ERROR'].= $user->LAST_ERROR.'<br>';
		}
		
		if (empty($arResult['PROFILE_ERROR']))
		{
			$_SESSION['PAYMENT']['OK'] = true;
			
			$_REQUEST['step'] = $_GET['step'] = $_POST['step'] = 5;
			unset($_POST['checkPayment']);
	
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
	
			die();
		}
	}
	elseif ($_POST['checkProfile'] == 2)
	{
		// Сохраняем профиль
		$arUserFields = array();
		foreach ($arResult['FIELDS'] as $key => $arField)
		{
			if (!empty($_POST['field_'.$key]) && $_POST['field_'.$key] != $arUser[$key])
				$arUserFields[$key] = $_POST['field_'.$key];
		}
		
		if (sizeof($arUserFields) > 0)
		{
			$user = new CUser;
			if (!$user->Update($USER->GetID(), $arUserFields))
				$arResult['PROFILE_ERROR'].= $user->LAST_ERROR.'<br>';
		}

		$APPLICATION->RestartBuffer();

		echo 'ok';
		die();
	}
}

$this->IncludeComponentTemplate();