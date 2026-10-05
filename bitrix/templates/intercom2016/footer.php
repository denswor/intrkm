<div class="clearfix">

			<?$APPLICATION->IncludeComponent(
				"bitrix:main.include",
				"",
				Array(
					"AREA_FILE_SHOW" => "file",
					"AREA_FILE_SUFFIX" => "inc",
					"EDIT_TEMPLATE" => "",
					"AREA_FILE_RECURSIVE" => "Y",
					"PATH" => "/include/text_".str_replace('/', '_', $APPLICATION->GetCurPage()).".php"
				)
			);?>

			</div>
		</div>
	</div>
	<?$APPLICATION->IncludeComponent(
		"luxar:super",
		"footer_map",
		Array(
			"COMPONENT_TEMPLATE" => "footer_map"
		)
	);?>
	<div id="footer-container">
		<div id="footer-border"></div>
		<div id="footer" class="page_container">
			<div id="footer-menu">
				<?$APPLICATION->IncludeComponent(
	"bitrix:menu",
	"footer",
	array(
		"ROOT_MENU_TYPE" => "bottom",
		"MAX_LEVEL" => "1",
		"CHILD_MENU_TYPE" => "",
		"USE_EXT" => "N",
		"DELAY" => "N",
		"ALLOW_MULTI_SELECT" => "N",
		"MENU_CACHE_TYPE" => "A",
		"MENU_CACHE_TIME" => "3600",
		"MENU_CACHE_USE_GROUPS" => "Y",
		"MENU_CACHE_GET_VARS" => array(
		),
		"COMPONENT_TEMPLATE" => "footer",
		"COMPOSITE_FRAME_MODE" => "Y",
		"COMPOSITE_FRAME_TYPE" => "STATIC"
	),
	false
);?>
			</div>
			<div id="footer_phone" class="phone_container">
				<div class="phone_number">
					<?$APPLICATION->IncludeComponent(
						"bitrix:main.include",
						"",
						Array(
							"AREA_FILE_SHOW" => "file",
							"AREA_FILE_SUFFIX" => "inc",
							"EDIT_TEMPLATE" => "",
							"AREA_FILE_RECURSIVE" => "Y",
							"PATH" => "/include/header_phone.php"
						)
					);?>
				</div>

			</div>
			<div id="footer-sub-menu">
				<div class="footer-sub-menu-item">
					<div class="title">О компании</div>
					<?$APPLICATION->IncludeComponent(
						"bitrix:menu",
						"sub_footer",
						Array(
							"ROOT_MENU_TYPE" => "sub_footer_1",
							"MAX_LEVEL" => "1",
							"CHILD_MENU_TYPE" => "",
							"USE_EXT" => "N",
							"DELAY" => "N",
							"ALLOW_MULTI_SELECT" => "N",
							"MENU_CACHE_TYPE" => "A",
							"MENU_CACHE_TIME" => "3600",
							"MENU_CACHE_USE_GROUPS" => "Y",
							"MENU_CACHE_GET_VARS" => array()
						),
					false
					);?>
				</div>
				<div class="footer-sub-menu-item">
					<div class="title">Информация для покупателя</div>
					<?$APPLICATION->IncludeComponent(
							"bitrix:menu",
							"sub_footer",
							Array(
								"ROOT_MENU_TYPE" => "sub_footer_2",
								"MAX_LEVEL" => "1",
								"CHILD_MENU_TYPE" => "",
								"USE_EXT" => "N",
								"DELAY" => "N",
								"ALLOW_MULTI_SELECT" => "N",
								"MENU_CACHE_TYPE" => "A",
								"MENU_CACHE_TIME" => "3600",
								"MENU_CACHE_USE_GROUPS" => "Y",
								"MENU_CACHE_GET_VARS" => array()
							),
						false
					);?>
				</div>
				<div class="footer-sub-menu-item">
					<div class="title">Партнерам и оптовикам</div>
					<?$APPLICATION->IncludeComponent(
						"bitrix:menu",
						"sub_footer",
						array(
							"ROOT_MENU_TYPE" => "sub_footer_3",
							"MAX_LEVEL" => "1",
							"CHILD_MENU_TYPE" => "",
							"USE_EXT" => "N",
							"DELAY" => "N",
							"ALLOW_MULTI_SELECT" => "N",
							"MENU_CACHE_TYPE" => "A",
							"MENU_CACHE_TIME" => "3600",
							"MENU_CACHE_USE_GROUPS" => "Y",
							"MENU_CACHE_GET_VARS" => array(
							),
							"COMPONENT_TEMPLATE" => "sub_footer",
							"COMPOSITE_FRAME_MODE" => "Y",
							"COMPOSITE_FRAME_TYPE" => "STATIC"
						),
						false
					);?>
				</div>
				<div class="clearfix"></div>
			</div>
			<a href="/" id="footer_logo"><img src="<?=SITE_TEMPLATE_PATH?>/images/footer_logo.png" alt="Интерком" /></a>
			<div id="development"><a href="https://luxar.group/" target="_blank"><img src="<?=SITE_TEMPLATE_PATH?>/images/luxar.png" alt="Разработка сайта" /></a></div>
			<div id="footer_copyright">
				<?$APPLICATION->IncludeComponent(
					"bitrix:main.include",
					"",
					Array(
						"AREA_FILE_SHOW" => "file",
						"AREA_FILE_SUFFIX" => "inc",
						"EDIT_TEMPLATE" => "",
						"AREA_FILE_RECURSIVE" => "Y",
						"PATH" => "/include/footer_copyright.php"
					)
				);?>
			</div>
		</div>
	</div>
</div>


<div style='display: none;'>
<div itemscope itemtype="https://schema.org/LocalBusiness">
<span itemprop="name">«Интерком»</span>
<div itemprop="address" itemscope="" itemtype="https://schema.org/PostalAddress">
<span itemprop="addressCountry">RU</span>,
<span itemprop="postalCode">454087</span>,
<span itemprop="addressLocality">Челябинск</span>,<br>
<span itemprop="streetAddress">улица Блюхера, д. 101</span>
</div>

Телефон:<span itemprop="telephone">+7 351 220 18 88</span><br>
Телефон:<span itemprop="telephone">+7 351 240 85 85</span><br>
E-mail:
<a itemprop="email" href="mailto:intercom.bly@gmail.com">intercom.bly@gmail.com</a><br>
Адрес сайта:
<a href="https://interkom-l.ru" itemprop="url">interkom-l.ru</a>

<img itemprop="logo" src="https://interkom-l.ru/bitrix/templates/intercom2016/images/new_logo.png" alt="Интерком Лада">
<img itemprop="image" src="https://interkom-l.ru/bitrix/templates/intercom2016/images/new_logo.png" alt="Интерком Лада">
<div>Время работы:
  <time itemprop="openingHours" datetime="Mo-Sn 8:00−20:00">С Пн по Вт 8.00 до 20.00</time>,
</div>
<div itemprop="geo" itemscope="" itemtype="https://schema.org/GeoCoordinates">
  <meta itemprop="latitude" content="55.113775">
  <meta itemprop="longitude" content="61.358902">
</div>

ИНН:
<span itemprop="taxID">7451392272</span>
<span itemprop="priceRange">$$</span>
</div>
</div>



<?

?>
<script>
    var isAdmin = <?=$USER->IsAdmin()?'true':'false'?>
</script>



<?/*<script src="//code.jivo.ru/widget/I0zT5TOSE6" async></script>*/?>

<?/*<script src="//code.jivo.ru/widget/4GNv9V6ZaA" async></script>*/?>

<!-- Top.Mail.Ru counter --> <script type="text/javascript"> var tmr = window._tmr || (window._tmr = []); tmr.push({id: "3303435", type: "pageView", start: (new Date()).getTime()}); (function (d, w, id) { if (d.getElementById(id)) return; var ts = d.createElement("script"); ts.type = "text/javascript"; ts.async = true; ts.id = id; ts.src = "https://top-fwz1.mail.ru/js/code.js"; var f = function () {var s = d.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ts, s);}; if (w.opera == "[object Opera]") { d.addEventListener("DOMContentLoaded", f, false); } else { f(); } })(document, window, "tmr-code"); </script> <noscript><div><img src="https://top-fwz1.mail.ru/counter?id=3303435;js=na" style="position:absolute;left:-9999px;" alt="Top.Mail.Ru" /></div></noscript> <!-- /Top.Mail.Ru counter -->



</body>
</html>
