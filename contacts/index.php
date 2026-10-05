<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("");?><? $APPLICATION->SetTitle('Контакты') ?>
<div>
	 <?$APPLICATION->IncludeComponent(
	"bitrix:breadcrumb",
	"",
	Array(
		"PATH" => "",
		"SITE_ID" => "s1",
		"START_FROM" => "0"
	)
);?>
	<div class="contacts_block">
		<h1>Контакты</h1>
		 <?
        if($_SESSION['USER_CITY_ID'] == '675')
        {
            $file_name = "contacts_perm.php";
        }
        else if($_SESSION['USER_CITY_ID'] == '945')
        {
            $file_name = "contacts_ufa.php";
        }
        else $file_name = "contacts.php";
        ?>
		<p class="block_description">
			<?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "file",
		"PATH" => "/include/$file_name"
	)
);?>
		</p>
		 <?if($_SESSION['USER_CITY_ID'] == '675'):?> <?$iblock_contacts = 42;?> <?elseif($_SESSION['USER_CITY_ID'] == '945'):?> <?$iblock_contacts = 42;?> <?else:?> <?$iblock_contacts = 42;?> <?endif;?> <?$APPLICATION->IncludeComponent(
	"bitrix:news.list",
	"contacts_list",
	Array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_FILTER" => "Y",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "N",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(0=>"ID",1=>"CODE",2=>"XML_ID",3=>"NAME",4=>"TAGS",5=>"SORT",6=>"PREVIEW_TEXT",7=>"PREVIEW_PICTURE",8=>"DETAIL_TEXT",9=>"DETAIL_PICTURE",10=>"DATE_ACTIVE_FROM",11=>"ACTIVE_FROM",12=>"DATE_ACTIVE_TO",13=>"ACTIVE_TO",14=>"SHOW_COUNTER",15=>"SHOW_COUNTER_START",16=>"IBLOCK_TYPE_ID",17=>"IBLOCK_ID",18=>"IBLOCK_CODE",19=>"IBLOCK_NAME",20=>"IBLOCK_EXTERNAL_ID",21=>"DATE_CREATE",22=>"CREATED_BY",23=>"CREATED_USER_NAME",24=>"TIMESTAMP_X",25=>"MODIFIED_BY",26=>"",),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => $iblock_contacts,
		"IBLOCK_TYPE" => "wholesale",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"NEWS_COUNT" => "100",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => "",
		"PAGER_TITLE" => "Новости",
		"PARENT_SECTION" => "",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(0=>"EMAIL",1=>"ADDRESS",2=>"IS_OFFICE",3=>"LOCATION",4=>"WORKING_HOURS",5=>"PHONE",6=>"FAX",7=>"WORKING_HOURS_2",8=>"",),
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SORT_BY1" => "SORT",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "ASC",
		"SORT_ORDER2" => "ASC"
	)
);?> <?
        if($_SESSION['USER_CITY_ID'] == '675')
        {
            $iblock_id = 61;
            $file_name = "contacts_info_perm.php";
        }
        else if($_SESSION['USER_CITY_ID'] == '945')
        {
            $iblock_id = 50;
            $file_name = "contacts_info_ufa.php";
        }
        else
        {
            $iblock_id = 14;
            $file_name = "contacts_info.php";
        }
        ?> <?$APPLICATION->IncludeComponent(
	"bitrix:catalog.section.list",
	"managers_list",
	Array(
		"ADD_SECTIONS_CHAIN" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"COUNT_ELEMENTS" => "N",
		"IBLOCK_ID" => $iblock_id,
		"IBLOCK_TYPE" => "contacts",
		"SECTION_CODE" => "",
		"SECTION_FIELDS" => array(0=>"",1=>"",),
		"SECTION_ID" => "",
		"SECTION_URL" => "",
		"SECTION_USER_FIELDS" => array(0=>"UF_OPT",1=>"",),
		"TOP_DEPTH" => "0"
	)
);?> <?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "file",
		"PATH" => "/include/$file_name"
	)
);?>
		<div class="feedback">
			<form id="contactFeedbackForm" name="contactFeedbackForm" action="/contact_feedback.php" method="post">
				<h2>Обратная связь</h2>
				<p class="block_description">
					Отправьте ваш вопрос через форму обратной связи и наши менеджеры ответят на него в приоритетном порядке.
				</p>
				<div class="field">
					<span class="text_input text_input_2 input_with_holder"><span class="holder">Телефон или e-mail<span class="footnote">*</span></span><input name="phone" type="text" value=""></span>
				</div>
				<div class="field">
					<span class="textarea textarea_2 input_with_holder"><span class="holder">Содержание вашего вопроса<span class="footnote">*</span></span><textarea name="message" rows="5" cols="60"></textarea></span>
				</div>
				<div class="submit">
					<span class="button_1"><input type="submit" value="Отправить сообщение"></span>
				</div>
			</form>
		</div>
	</div>
</div><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>