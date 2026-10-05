<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (isset($_REQUEST['cityChoiserAction']) && check_bitrix_sessid())
{
	$APPLICATION->RestartBuffer();
	
	if ($_REQUEST['cityChoiserAction'] == 'getCityList')
	{
		$result = array(
			'current_city' => $arResult['CURRENT_CITY'],
			'status' => 'ok',
			'data' => array_chunk($arResult['CITIES'], ceil(sizeof($arResult['CITIES']) / 4), true),
		);
		
		echo json_encode($result);
		die();
	}
	elseif ($_REQUEST['cityChoiserAction'] == 'setCurrentCity')
	{
		$cityID = (int)$_REQUEST['id'];
		if ($cityID < 1 || !isset($arResult['CITIES'][$cityID]))
		{
			$result = array(
				'status' => 'error',
				'msg' => 'Неверно указан город',
			);
			echo json_encode($result);
			die();
		}
		
		$APPLICATION->set_cookie('CURRENT_CITY', $cityID, time() + 3600 * 24 * 365);
		$_SESSION['USER_CITY_ID'] = $cityID;
		
		$result = array(
			'status' => 'ok',
		);
		echo json_encode($result);
		die();
	}
	
	die();
}
?>