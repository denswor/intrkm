<?
include_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/urlrewrite.php');

CHTTP::SetStatus("404 Not Found");
@define("ERROR_404","Y");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "Упс...Страница не найдена или находится на доработке");

$APPLICATION->SetTitle("Страница не найдена");

echo "
<h2>Страница не найдена. Воспользуйтесь <span color='#ff0f09'>поиском</span> по сайту.</h2>

";


$APPLICATION->IncludeComponent("luxar:super", "popularnye_tovary", array(
	"CACHE_TYPE" => "A",
	"CACHE_TIME" => "36000000",
	"SET_TITLE" => "Y",
	"LEVEL"	=>	"3",
	"COL_NUM"	=>	"2",
	"SHOW_DESCRIPTION" => "Y"
	),
	false
);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
