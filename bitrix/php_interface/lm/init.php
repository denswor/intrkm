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

AddEventHandler("main", "OnAfterUserAuthorize", Array("LuxarAuth", "OnAfterUserAuthorizeHandler"));

class LuxarAuth
{
	public static function OnAfterUserAuthorizeHandler($arUser)
	{
		$res = CUser::GetUserGroupList($arUser['user_fields']['ID']);
		while ($arGroup = $res->Fetch()) {
			if ($arGroup['GROUP_ID'] == UG_OPT) {
				LocalRedirect('http://opt.interkom-l.ru/?authcode='.$arUser['user_fields']['XML_ID']);

				/*global $APPLICATION;
				$APPLICATION->set_cookie('is_opt', 1);*/
			}
		}
	}
}
?>