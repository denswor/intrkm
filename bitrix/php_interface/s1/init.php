<?
define('UG_OPT', 7);

/**
* Функция возвращает окончание для множественного числа слова на основании числа и массива окончаний
* @param  $number Integer Число на основе которого нужно сформировать окончание
* @param  $endingsArray  Array Массив слов или окончаний для чисел (1, 4, 5),
*         например array('яблоко', 'яблока', 'яблок')
* @return String
*/
function getNumEnding($number, $endingArray)
{
	$number = $number % 100;
	if ($number >= 11 && $number <= 19) 
	{
		$ending = $endingArray[2];
	}
	else 
	{
		$i = $number % 10;
		switch ($i)
		{
			case (1): $ending = $endingArray[0]; break;
			case (2):
			case (3):
			case (4): $ending = $endingArray[1]; break;
			default: $ending = $endingArray[2];
		}
	}
	return $ending;
}

AddEventHandler("catalog", "OnGetOptimalPrice", "GetOptimalOptPrice");
function GetOptimalOptPrice($intProductID, $quantity = 1, $arUserGroups = array(), $renewal = "N", $arPrices = array(), $siteID = false, $arDiscountCoupons = false) 
{
	global $USER;
	CModule::IncludeModule("luxar.opt");
	
	$result = \Luxar\Opt\Price::GetOptimalPrice(
		$USER->GetID(),
		$intProductID
	);

	if (!$result)
		return true;
	
	return array(
		'PRICE' => array(
			'PRICE' => $result['PRICE'],
			'CURRENCY' => "RUB",
		),
		'DISCOUNT_LIST' => array(),	
	);
}

//COption::SetOptionString('catalog', 'default_quantity_trace', 'N');

// Авторизация по ссылке
AddEventHandler("main", "OnBeforeProlog", "LuxarOnBeforeProlog", 50);
function LuxarOnBeforeProlog()
{
	global $USER, $APPLICATION;

	// Авторизация
	if (!$USER->IsAuthorized() && isset($_GET['authcode']))
	{
		$resUsr = CUser::GetList(($by = "id"), ($order = "desc"), array(
			'XML_ID' => trim($_GET['authcode'])
		));
		$usr = $resUsr->GetNext();
		if ($usr)
			$USER->Authorize($usr['ID'], true);

		$purl = parse_url($_SERVER['REQUEST_URI']);
		parse_str($purl['query'], $query);

		$get = array();
		foreach ($query as $k => $v)
		{
			if (in_array($k, array('authcode', 'CODE')))
				continue;
			$get[] = $k.'='.$v;
		}
		$url = $purl['path'];
		if (sizeof($get) > 0)
			$url.= '?'.implode('&', $get);

		LocalRedirect($url);
	}
}

AddEventHandler('main', 'OnBeforeEventSend', Array("LuxarMail", "OnBeforeEventSend"));
class LuxarMail {

	public static function OnBeforeEventSend(&$arFields, &$arTemplate) {

		if (isset($arFields['ORDER_STATUS']) && $arFields['ORDER_STATUS'] == 'Принят, ожидается оплата')
			$arFields['ORDER_STATUS'] = 'Принят, ожидание резерва';
	}
}
?>