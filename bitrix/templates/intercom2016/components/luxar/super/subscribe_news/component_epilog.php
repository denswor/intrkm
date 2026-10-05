<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (isset($_POST['subscribeAction']) && $_POST['subscribeAction'] == 'subscribe_do_it')
{
	$APPLICATION->RestartBuffer();
	
	$email = trim($_POST['email']);
	
	if (empty($email) || !check_email($email))
	{
		echo json_encode(array(
			'status' => 'error',
			'msg' => 'Укажите правильный e-mail',
		));
		die();
	}
	
	CModule::IncludeModule("iblock");
	
	$row = CIBlockElement::GetList(
		array(),
		array(
			'IBLOCK_ID' => 77,
			'NAME' => $email,
		), false, false,
		array('ID', 'NAME')
	)->GetNext();
	if ($row)
	{
		echo json_encode(array(
			'status' => 'error',
			'msg' => 'Вы уже подписаны на наши новости',
		));
		die();
	}
	
	$el = new CIBlockElement;
	$res = $el->Add(array(
		'IBLOCK_ID' => 77,
		'NAME' => $email,
		'ACTIVE' => 'Y',
		'DATE_ACTIVE_FROM' => date($DB->DateFormatToPHP(CSite::GetDateFormat("FULL"))),
	));
	if (!$res)
	{
		echo json_encode(array(
			'status' => 'error',
			'msg' => $el->LAST_ERROR,
		));
		die();
	}
	
	$arFieldsMail = array(
		'EMAIL' => $email,
	);
	
	CEvent::Send('NEW_SUBSCRIBE', SITE_ID, $arFieldsMail);
	
	echo json_encode(array(
		'status' => 'ok',
	));
	die();
}
?>