<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Персональный раздел");
?>

<h1 class="block_title">Личный кабинет</h1>

<div class="content_container">

<? if (isset($_GET['welcome'])):?>
<?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"AREA_FILE_RECURSIVE" => "Y",
		"PATH" => "/include/personal_welkome.php"
	)
);?>
<? endif?>

<?
if(CSite::InGroup(array(UG_OPT)))
{
	?>

<? global $USER;?>
<div class="personal personal_hidden">
<p style="text-align:center;margin-bottom: 20px;font-weight: bold">Уважаемый <?=$USER->GetFullName();?>!</p>
<?$APPLICATION->IncludeComponent("bitrix:main.include", ".default", array(
            "AREA_FILE_SHOW" => "file",
            "PATH" => SITE_DIR."include/optcabinet1.php",
            "EDIT_TEMPLATE" => ""
        ),
        false
    );?>

	<?
	$rsUser = CUser::GetByID($USER->GetId());
	$arUser = $rsUser->Fetch();
	?>

<? /*<p style="text-align:center;margin-bottom: 20px;"><input type="checkbox" id="onlyopt" <?if($arUser['UF_ONLYOPT']):?>checked=''<?endif;?> name="onlyopt" >только оптовый товар</p>*/?>
<?$APPLICATION->IncludeComponent("bitrix:main.include", ".default", array(
		"AREA_FILE_SHOW" => "file",
		"PATH" => SITE_DIR."include/optcabinet2.php",
		"EDIT_TEMPLATE" => ""
	),
	false
);?>

<?php /*?><div style="margin: 20px 0 0 0;">
    <h2>Ваши персональные скидки :</h2>

    <?
    global $USER;
    $arFilter = array("ID" => $USER->GetID());
    $arParams["SELECT"] = array("UF_SPEC_TBL");
    $arRes = CUser::GetList($by,$desc,$arFilter,$arParams);
    if ($res = $arRes->Fetch()) {
        echo "<ul class='redded'>";echo $res["UF_SPEC_TBL"];echo "</ul>";
    }?>
</div><?php */?>

<?php /*?><div class="personal_all_buttons">
    <?php
    if (CModule::IncludeModule("sale"))
    {
        $arBasketItems = array();
        $dbBasketItems = CSaleBasket::GetList(
            array(),
            array("FUSER_ID" => CSaleBasket::GetBasketUserID(), "LID" => SITE_ID, "ORDER_ID" => "NULL"),
            false,
            false,
            array("ID"));
        if($arItems=$dbBasketItems->Fetch())
        {
            $hasgoods = 1;
        }?>

    <?
    }
    ?>
    <?if($hasgoods == 1){?>
        <div class="button button_2 opt_personal_button"><a href="/catalog/dvigatel/"><input type="button" value="Оформить заказ "/></a></div>
        <div class="button button_2 opt_personal_button"><a href="/order/"><input type="button" value="Вернуться к заказу "/></a></div>
        <div class="button button_2 opt_personal_button"><a href="/"><input type="button" value="Посмотреть <? if(!CSite::InGroup(array(UG_OPT))){?>наши<?}?> новинки "/></a></div>
        <div class="button button_2 <?if($hasgoods != 1) echo "last_personal_button"; else echo "opt_personal_button"?>"><a href="/"><input type="button" value="Распродажа "/></a></div>
    <?}else{?>
        <div class="button button_2 opt_personal_button_small"><a href="/catalog/dvigatel/"><input type="button" value="Оформить заказ "/></a></div>
        <div class="button button_2 opt_personal_button_small"><a href="/"><input type="button" value="Посмотреть <? if(!CSite::InGroup(array(UG_OPT))){?>наши<?}?> новинки "/></a></div>
        <div class="button button_2 opt_personal_button_small"><a href="/"><input type="button" value="Распродажа "/></a></div>
    <?}?>
</div><?php */?>
<div style="clear:both"></div>



<?php /*?><?$APPLICATION->IncludeComponent("bitrix:news.list", "personal_actions_list", Array(
        //"DISPLAY_DATE" => "Y",
        //"DISPLAY_NAME" => "Y",
        //"DISPLAY_PICTURE" => "Y",
        //"DISPLAY_PREVIEW_TEXT" => "Y",
        "AJAX_MODE" => "N",
        "IBLOCK_ID" => "45",
        "NEWS_COUNT" => "20",
        "SORT_BY1" => "ID",
        "SORT_ORDER1" => "ASC",
        "SORT_BY2" => "SORT",
        "SORT_ORDER2" => "ASC",
        //"FILTER_NAME" => "arrFilter",
        //"FIELD_CODE" => Array("ID"),
        "FIELD_CODE" => array("DATE_ACTIVE_TO"),
        //"PROPERTY_CODE" => Array("DESCRIPTION"),
        "CHECK_DATES" => "Y",
        //"DETAIL_URL" => "",
        //"PREVIEW_TRUNCATE_LEN" => "",
        "ACTIVE_DATE_FORMAT" => "d.m.Y",
        "SET_TITLE" => "N",
        "SET_STATUS_404" => "Y",
        "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
        "ADD_SECTIONS_CHAIN" => "N",
        "HIDE_LINK_WHEN_NO_DETAIL" => "Y",
        //"PARENT_SECTION" => "",
        //"PARENT_SECTION_CODE" => "",
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600",
        "CACHE_FILTER" => "Y",
        "CACHE_GROUPS" => "Y",
        "DISPLAY_TOP_PAGER" => "Y",
        "DISPLAY_BOTTOM_PAGER" => "Y",
        "PAGER_TITLE" => "Новости",
        "PAGER_SHOW_ALWAYS" => "Y",
        "PAGER_TEMPLATE" => "",
        "PAGER_DESC_NUMBERING" => "Y",
        "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
        "PAGER_SHOW_ALL" => "Y",
    ),
    false
);?><?php */?>



<? /*
    $arSelect = Array("ID", "NAME", "DATE_ACTIVE_FROM","DATE_ACTIVE_TO","DETAIL_PAGE_URL");
    $arFilter = Array("IBLOCK_ID"=>45);
    $res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
    echo "<ul>";
    while($ob = $res->GetNextElement()){
        $arFields = $ob->GetFields();
        echo "<li>".$arFields['DATE_ACTIVE_FROM']." ".$arFields['DATE_ACTIVE_TO']." <a href='".$arFields['DETAIL_PAGE_URL']."'>".$arFields['NAME']."</a></li>";

    }
    echo "</ul>";*/
    ?>

<?php /*?><?$APPLICATION->IncludeComponent("bitrix:news.list", "personal_news_list", Array(
            //"DISPLAY_DATE" => "Y",
            //"DISPLAY_NAME" => "Y",
            //"DISPLAY_PICTURE" => "Y",
            //"DISPLAY_PREVIEW_TEXT" => "Y",
            "AJAX_MODE" => "N",
            "IBLOCK_ID" => "44",
            "NEWS_COUNT" => "20",
            "SORT_BY1" => "ID",
            "SORT_ORDER1" => "ASC",
            "SORT_BY2" => "SORT",
            "SORT_ORDER2" => "ASC",
            //"FILTER_NAME" => "arrFilter",
            //"FIELD_CODE" => Array("ID"),
            "FIELD_CODE" => array("DATE_ACTIVE_TO"),
            //"PROPERTY_CODE" => Array("DESCRIPTION"),
            "CHECK_DATES" => "Y",
            //"DETAIL_URL" => "",
            //"PREVIEW_TRUNCATE_LEN" => "",
            "ACTIVE_DATE_FORMAT" => "d.m.Y",
            "SET_TITLE" => "N",
            "SET_STATUS_404" => "Y",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
            "ADD_SECTIONS_CHAIN" => "N",
            "HIDE_LINK_WHEN_NO_DETAIL" => "Y",
            //"PARENT_SECTION" => "",
            //"PARENT_SECTION_CODE" => "",
            "CACHE_TYPE" => "A",
            "CACHE_TIME" => "3600",
            "CACHE_FILTER" => "Y",
            "CACHE_GROUPS" => "Y",
            "DISPLAY_TOP_PAGER" => "Y",
            "DISPLAY_BOTTOM_PAGER" => "Y",
            "PAGER_TITLE" => "Новости",
            "PAGER_SHOW_ALWAYS" => "Y",
            "PAGER_TEMPLATE" => "",
            "PAGER_DESC_NUMBERING" => "Y",
            "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
            "PAGER_SHOW_ALL" => "Y",
        ),
        false
    );?><?php */?>

<h2>Сервисы для оптового клиента</h2>

    <ul>
        <li><a href="/personal/order/">Ознакомиться с состоянием и историей заказов</a></li>
        <li><a href="/order/">Посмотреть отложенные товары</a></li>
        <li><a href="/personal/opt/get_act.php">Заказать акт сверки</a></li>
        <li><a href="/personal/opt/balance.php">Показать баланс клиента</a></li>
    </ul>

<?php /*?><h2>Написать письмо руководителю</h2>
<div class="feedback" style="margin-top: 20px;"><form id="contactFeedbackFormOpt" name="contactFeedbackForm" action="/contact_feedback_opt.php" method="post">

<p style="margin: 10px 0px;"><!--Получатель:-->

        <select name="reciev" class="collapsed select_model_id">
            <option value="0">Отправить всем</option>
            <option value="1">Начальник отдела продаж</option>
            <option value="2">Коммерческий директор</option>
            <option value="3">Директор по развитию</option>
        </select>
</p>
    <!--<p style="margin: 20px 0px;">
        <input type="radio" name="receiver" value="comdir" checked="checked">Коммерческий директор<Br>
        <input type="radio" name="receiver" value="proddir">Директор по продажам<Br>
        <input type="radio" name="receiver" value="diropt">Начальник оптового отдела<Br>
    </p>-->

    <div class="field"><span class="textarea textarea_2 input_with_holder">

        <span class="holder">Если у Вас есть вопросы к руководителям нашей компании, Вы можете написать письмо<span class="footnote">*</span>
        </span><textarea name="message" rows="5" cols="60"></textarea></span></div>

    <div class="submit"><span class="button_1"><input type="submit" value="Отправить сообщение"></span></div>

</form></div>

<h2>Написать письмо в отдел маркетинга</h2>
<div class="feedback" style="margin-top: 20px;"><form id="contactFeedbackFormOpt2" name="contactFeedbackForm" action="/contact_feedback_opt.php" method="post">


    <div class="field"><span class="textarea textarea_2 input_with_holder">

        <span class="holder">Если Вы хотите внести предолжения по совершенствованию работы нашей компании в любом аспекте, напишите об этом в этом поле, мы обязательно Вам ответим и будем искать возможность улучшить нашу работу<span class="footnote">*</span>
        </span><textarea name="message" rows="5" cols="60"></textarea></span></div>

    <div class="submit"><span class="button_1"><input type="submit" value="Отправить сообщение"></span></div>

</form></div><?php */?>



<?php /*?><h2>Посмотреть весь список предложений, ответов по ним и выполненных мероприятий по предложениям наших партнеров</h2><?php */?>
    <!--
<h2 style="color: #D42022;">Для оптовых клиентов</h2>
<ul>
    <li><a href="/info/actions_opt/">Акции для оптовых клиентов</a></li>
    <li><a href="/info/news_opt/">Новости для оптовых клиентов</a></li>
    <li><a href="/personal/opt/special.php">Специальные предложения по товарным группам</a></li>
    <li><a href="/personal/opt/get_act.php">Заказать акт сверки</a></li>
</ul>
    <div class="button button_2 go_to_market"><a href="/"><input type="button" id="orderID" value="Сформировать заказ "/></a></div>

<h2>Личная информация</h2>
<ul>
    <li><a href="profile/">Изменить регистрационные данные</a></li>
    <li><a href="profile/?change_password=yes">Изменить пароль</a></li>
    <li><a href="profile/?forgot_password=yes">Забыли пароль?</a></li>
</ul>

<h2>Заказы</h2>
<ul>
    <li><a href="order/">Ознакомиться с состоянием заказов</a></li>
    <li><a href="cart/">Посмотреть содержимое корзины</a></li>
    <li><a href="cart/">Посмотреть отложенные товары</a></li>

    <li><a href="order/?filter_history=Y">Посмотреть историю заказов</a></li>
</ul>

<h2>Подписка</h2>
<ul>
    <li><a href="subscribe/">Изменить подписку</a></li>
</ul>


<div class="feedback" style="margin-top: 20px;"><form id="contactFeedbackFormOpt" name="contactFeedbackForm" action="/contact_feedback_opt.php" method="post">
    <h2>Обратная связь</h2>

    <p class="block_description">Отправьте ваш вопрос через форму обратной связи и наши менеджеры ответят на него в приоритетном порядке.</p>

    <div class="field"><span class="textarea textarea_2 input_with_holder"><span class="holder">Содержание вашего вопроса<span class="footnote">*</span></span><textarea name="message" rows="5" cols="60"></textarea></span></div>

    <div class="submit"><span class="button_1"><input type="submit" value="Отправить сообщение"></span></div>

</form></div>
-->
</div>

	<?
}
else
{
	?>

<p xmlns="http://www.w3.org/1999/html">В личном кабинете Вы можете проверить текущее состояние корзины, ход выполнения Ваших заказов, просмотреть или изменить личную информацию, а также подписаться на новости и другие информационные рассылки. </p>
<h2>Личная информация</h2>
<ul>
	<li><a href="profile/">Изменить регистрационные данные</a></li>
	<li><a href="profile/?change_password=yes">Изменить пароль</a></li>
	<li><a href="/auth/?forgot_password=yes">Вспомнить пароль</a></li>
</ul>

<h2>Заказы</h2>
<ul>
	<li><a href="order/">Ознакомиться с состоянием заказов</a></li>
	<li><a href="/order/">Посмотреть содержимое корзины</a></li>
	<li><a href="order/">Посмотреть отложенные товары</a></li>

	<li><a href="order/?filter_history=Y">Посмотреть историю заказов</a></li>
</ul>

<?php /*?><h2>Подписка</h2>
<ul>
	<li><a href="subscribe/">Изменить подписку</a></li>
</ul><?php */?>

	<?
}
?>
</div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>