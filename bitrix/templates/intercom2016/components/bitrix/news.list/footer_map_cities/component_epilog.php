<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

//$APPLICATION->AddHeadScript('//api-maps.yandex.ru/2.1/?lang=ru-RU');
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/waypoints.min.js');

$CURRENT_CITY = \Bitrix\Main\Application::getInstance()
	->getContext()
	->getRequest()
	->getCookie('CURRENT_CITY');

if (empty($CURRENT_CITY))
{
	$CURRENT_CITY = 109; // Челябинск

	$application = \Bitrix\Main\Application::getInstance();
	$context = $application->getContext();

	$cookie = new \Bitrix\Main\Web\Cookie('CURRENT_CITY', $CURRENT_CITY, time() + 3600 * 24 * 12 * 365);
	$cookie->setDomain('interkom-l.ru');
	$context->getResponse()->addCookie($cookie);

//	$context->getResponse()->flush("");
}
?>
<script>
$(document).ready(function () {
    $('#map_container').waypoint(function() {
      initMap(<?=$CURRENT_CITY?>);
      $('#current_city').val(<?=$CURRENT_CITY?>);
    }, { offset: '80%' });
});
</script>
