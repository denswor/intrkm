<?
/*AddEventHandler("main", "OnBeforeUserRegister", Array("LuxarUserRegister", "OnBeforeUserAddHandler"));
AddEventHandler("main", "OnAfterUserRegister", Array("LuxarUserRegister", "OnAfterHandler"));
class LuxarUserRegister
{
    function OnBeforeUserAddHandler(&$arFields)
    {
        $arFields["LOGIN"] = $arFields["EMAIL"];
    }
	
	function OnAfterHandler(&$arFields)
	{
		if ($arFields['USER_ID'] > 0)
		{
			global $USER;
			
			$USER->Authorize($arFields['USER_ID'], true);
		}
	}
}*/
if(isset($_GET['person_type']) && !empty($_GET['person_type'])) {
	if(!session_id()) session_start();
	$_SESSION['person_type'] = $_GET['person_type'];
	setcookie('person_type', $_GET['person_type'], time() + (3600 * 24 * 7));
}

if(isset($_SESSION['person_type']) || isset($_COOKIE['person_type'])) {
	$arResult['person_type'] = isset($_SESSION['person_type']) ? $_SESSION['person_type'] : $_COOKIE['person_type'];
} else {
	$arResult['person_type'] = 3;
}
?>