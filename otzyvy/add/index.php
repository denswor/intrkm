<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Оставить отзыв");
?>
<?
AddEventHandler("iblock", "OnAfterIBlockElementAdd", Array("LuxarAdd", "OnAfterIBlockElementAddHandler"));
AddEventHandler("iblock", "OnBeforeIBlockElementAdd", Array("LuxarAdd", "OnBeforeIBlockElementAddHandler"));

class LuxarAdd
{
	function OnBeforeIBlockElementAddHandler(&$arFields)
	{
		if ($arFields['IBLOCK_ID'] == 84)
		{
			global $DB, $USER;
			$arFields['DATE_ACTIVE_FROM'] = date($DB->DateFormatToPHP(CSite::GetDateFormat("FULL")));
			
			$arFields['PROPERTY_VALUES'][790] = $_SERVER['REMOTE_ADDR'];
			
			if ($USER->IsAuthorized())
				$arFields['PROPERTY_VALUES'][789] = $USER->GetID();
		}
	}
	
	function OnAfterIBlockElementAddHandler(&$arFields)
	{
		if ($arFields['IBLOCK_ID'] == 84)
		{
			$arFieldsMail = array(
				'ID' => $arFields['ID'],
				'FIO' => $arFields['NAME'],
				'TEXT' => $arFields['PREVIEW_TEXT'],
				'EMAIL' => $arFields['PROPERTY_VALUES'][788],
			); 
			
			CEvent::Send('NEW_ONZYV', SITE_ID, $arFieldsMail);
			CEvent::CheckEvents();
		}
	}
}
?>
<h1 class="block_title">Оставить отзыв</h1>
<div class="content_container">
<p>Оставьте свой отзыв о работе нашего магазина. После проверки он появится на сайте.</p>
<?$APPLICATION->IncludeComponent(
	"bitrix:iblock.element.add.form",
	"form",
	Array(
		"CUSTOM_TITLE_DATE_ACTIVE_FROM" => "",
		"CUSTOM_TITLE_DATE_ACTIVE_TO" => "",
		"CUSTOM_TITLE_DETAIL_PICTURE" => "",
		"CUSTOM_TITLE_DETAIL_TEXT" => "",
		"CUSTOM_TITLE_IBLOCK_SECTION" => "",
		"CUSTOM_TITLE_NAME" => "Ваше имя",
		"CUSTOM_TITLE_PREVIEW_PICTURE" => "",
		"CUSTOM_TITLE_PREVIEW_TEXT" => "Текст отзыва",
		"CUSTOM_TITLE_TAGS" => "",
		"DEFAULT_INPUT_SIZE" => "30",
		"DETAIL_TEXT_USE_HTML_EDITOR" => "N",
		"ELEMENT_ASSOC" => "CREATED_BY",
		"GROUPS" => array("2"),
		"IBLOCK_ID" => "84",
		"IBLOCK_TYPE" => "info",
		"LEVEL_LAST" => "Y",
		"LIST_URL" => "",
		"MAX_FILE_SIZE" => "0",
		"MAX_LEVELS" => "100000",
		"MAX_USER_ENTRIES" => "100000",
		"PREVIEW_TEXT_USE_HTML_EDITOR" => "N",
		"PROPERTY_CODES" => array("NAME","788","PREVIEW_TEXT"),
		"PROPERTY_CODES_REQUIRED" => array("788","NAME","PREVIEW_TEXT"),
		"RESIZE_IMAGES" => "N",
		"SEF_MODE" => "N",
		"STATUS" => "ANY",
		"STATUS_NEW" => "NEW",
		"USER_MESSAGE_ADD" => "Ваш отзыв успешно добавлен. После проверки он появится на сайте",
		"USER_MESSAGE_EDIT" => "",
		"USE_CAPTCHA" => "N"
	)
);?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>