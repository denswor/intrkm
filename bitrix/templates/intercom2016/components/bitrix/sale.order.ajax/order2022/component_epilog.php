<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Bitrix\Main\Loader,
	Bitrix\Sale\DiscountCouponsManager,
	\Bitrix\Main\Page\Asset;

CUtil::InitJSCore(Array('ajax'));
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/jquery.cookie.js');
//Asset::getInstance()->addJs('https://api-maps.yandex.ru/2.1/?lang=ru_RU&apikey=c7d02be2-2fc0-4d5a-9e35-ad5b5541e56e');



if (isset($_POST['orderAction']) && $_POST['orderAction'] == 'checkoutForm')
{
	$APPLICATION->RestartBuffer();
	
	if (!Loader::includeModule("sale"))
	{
		ShowError(GetMessage("SOA_MODULE_NOT_INSTALL"));
		return;
	}
	parse_str($_POST['form'], $form);
	
	$arDelivery = CSaleDelivery::GetByID($form['DELIVERY_ID']);
	if (!$arDelivery)
	{
		echo json_encode(array(
			'status' => 'error',
			'msg' => 'Неверно указан способ доставки',
		));
		die();
	}
	$arPaymen = CSalePaySystem::GetByID($form['PAY_SYSTEM_ID'],$form['PERSON_TYPE']); 
	if (!$arPaymen)
	{
		echo json_encode(array(
			'status' => 'error',
			'msg' => 'Неверно указан способ оплаты',
		));
		die();
	}
	
	$errors = array();
	$arProfile = array();
	
	$arFilterSale = array(
		'PERSON_TYPE_ID' => $form['PERSON_TYPE'],
		'USER_PROPS' => 'Y',
		'!CODE' => 'LOCATION',
		'ACTIVE' => 'Y',
		'RELATED' => array(
			'TYPE' => 'WITH_NOT_RELATED',
			'PAYSYSTEM_ID' => $form['PAY_SYSTEM_ID'],
			'DELIVERY_ID' => $form['DELIVERY_ID'],
		)
	);
	
	$res = CSaleOrderProps::GetList(
		array(),
		$arFilterSale
	);
	while($row = $res->GetNext())
	{
		$row['VALUE'] = $form['ORDER_PROP_'.$row['ID']];
		$arProfile[] = $row;
		
		if ($row['REQUIED'] == 'Y' && empty($form['ORDER_PROP_'.$row['ID']]))
			$errors[] = $row;
	}

	if (!empty($form['ORDER_PROP_89'])) {
		$arProfile[] = ['NAME' => 'Пункт выдачи', 'VALUE' => $form['ORDER_PROP_89']];
	}
	if (!empty($form['ORDER_PROP_101'])) {
        $arProfile[] = ['NAME' => 'Пункт выдачи', 'VALUE' => $form['ORDER_PROP_101']];
	}
	
	if (sizeof($errors) > 0)
	{
		echo json_encode(array(
			'status' => 'error',
			'errors' => $errors,
			'profile' => $arProfile
		));
		die();
	}

	echo json_encode(array(
		'status' => 'ok',
		'profile' => $arProfile,
		'payment' => $arPaymen,
		'delivery' => $arDelivery,
	));
	die();
}
?>