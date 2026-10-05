<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "Заполните анкету для получения скидки 6%");
$APPLICATION->SetPageProperty("title", "Анкета для скидки 6%");
$APPLICATION->SetTitle("Анкета для скидки");
?><h1 class="block_title">Анкета</h1>
 <b>Уважаемый клиент!</b><br>
<br>
 Спасибо, что выбрали наш интернет-магазин.<br>
<br>
 Мы очень хотим познакомиться с Вами и с тем, как вы совершаете покупки, чтобы улучшить наш сервис и готовить для Вас самые выгодные предложения.<br>
 <br>
 Просим Вас максимально <b>честно и полно</b> ответить на вопросы нашей анкеты.&nbsp; Информация останется анонимной и конфиденциальной.<br>
 За участие в опросе мы предоставим вам СКИДКУ 6% на Ваш текущий заказ.<br>
 <br>
 <b>После заполнения анкеты вы увидите код, его необходимо будет скопировать и&nbsp; ввести в специальное поле в корзине, после этого стоимость Вашего заказа автоматически&nbsp; уменьшится на 6%.</b><br>
 <br>
 Заранее благодарим за уделенное время.<br>
<br>
 <?$APPLICATION->IncludeComponent(
	"bitrix:voting.current",
	".userfield",
	Array(
		"AJAX_MODE" => "Y",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_TIME" => "3600",
		"CACHE_TYPE" => "A",
		"CHANNEL_SID" => "OPROS",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"VOTE_ALL_RESULTS" => "Y",
		"VOTE_ID" => ""
	)
);?><br><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>