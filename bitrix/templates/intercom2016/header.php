<? use Bitrix\Main\Page\Asset;

if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<!DOCTYPE html>
<html lang="<?=LANGUAGE_ID?>">
<html>
<head>
<title><?$APPLICATION->ShowTitle()?></title>
<?$APPLICATION->ShowHead()?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<?
/*
CJSCore::Init(array('jquery', 'popup'));
Asset::getInstance()->addCss('https://fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,700italic&subset=latin,cyrillic');
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/normalize.css');
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/popup.css');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/jquery.inputmask-3.x/js/inputmask.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/jquery.inputmask-3.x/js/jquery.inputmask.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/waypoints.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/script.js');
*/
$APPLICATION->AddHeadString('<link rel="canonical" href="https://interkom-l.ru' . str_replace('index.php', '', $APPLICATION->GetCurPage(true)) . '">');
//Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/sidebar.css');


CJSCore::Init(array('jquery', 'popup'));
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/jquery.mask.js');
Asset::getInstance()->addCss('https://fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,700italic&subset=latin,cyrillic');
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/normalize.css');
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/popup.css');
//Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/responsive_400.css');
//Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/sidebar.css');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/waypoints.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/ucenka.js');
//Asset::getInstance()->addJs("//cdn.jsdelivr.net/npm/suggestions-jquery@21.12.0/dist/js/jquery.suggestions.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/js/suggestions/dist/js/jquery.suggestions.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/js/suggestions/dist/css/suggestions.css");
//Asset::getInstance()->addCss("//cdn.jsdelivr.net/npm/suggestions-jquery@21.12.0/dist/css/suggestions.min.css");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/fancy/jquery.fancybox.css');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/fancy/jquery.fancybox.min.js');
/*if ($USER->IsAdmin()):
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/jquery.maskedinput-master/dist/jquery.maskedinput.js');
else:*/
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/jquery.inputmask-3.x/js/inputmask.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/jquery.inputmask-3.x/js/jquery.inputmask.js');
//endif;

Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/responsive_400.css', true);
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/css/sidebar.css', true);

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/js/jquery.form.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/script.js');

if (!defined('INDEX_PAGE'))
{
/*if ($APPLICATION->GetCurDir() == '/')
	define('INDEX_PAGE', true);
else*/
	define('INDEX_PAGE', false);
}
?>
<link rel="apple-touch-icon" sizes="180x180" href="/bitrix/templates/intercom2016/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/bitrix/templates/intercom2016/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/bitrix/templates/intercom2016/favicon-16x16.png">
<link rel="manifest" href="/bitrix/templates/intercom2016/site.webmanifest">
<link rel="mask-icon" href="/bitrix/templates/intercom2016/safari-pinned-tab.svg" color="#5bbad5">
<meta name="msapplication-TileColor" content="#da532c">
<meta name="theme-color" content="#ffffff">

<script data-skip-moving="true" src="https://api-maps.yandex.ru/2.1/?lang=ru_RU&apikey=c7d02be2-2fc0-4d5a-9e35-ad5b5541e56e"></script>

<script type="text/javascript">!function(){var t=document.createElement("script");t.type="text/javascript",t.async=!0,t.src='https://vk.com/js/api/openapi.js?173',t.onload=function(){VK.Retargeting.Init("VK-RTRG-1895985-qKUj"),VK.Retargeting.Hit()},document.head.appendChild(t)}();</script><noscript><img src="https://vk.com/rtrg?p=VK-RTRG-1895985-qKUj" style="position:fixed; left:-999px;" alt=""/></noscript>

<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://cdn.jsdelivr.net/npm/yandex-metrica-watch/tag.js", "ym");

   ym(48069854, "init", {
        id:48069854,
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true,
        ecommerce:"dataLayer"
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/48069854" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->

<script src="https://vk.com/js/api/openapi.js?169" type="text/javascript"></script>

</head>
<body>

<div id="vk_community_messages"></div>

<script type="text/javascript">
VK.Widgets.CommunityMessages("vk_community_messages", 63217038);
</script>

<?/*<!--script type="text/javascript"> var digiScript = document.createElement('script');
digiScript.src = '//cdn.diginetica.net/4864/client.js';
digiScript.defer = true;
digiScript.async = true;
document.body.appendChild(digiScript);
</script-->*/?>

	<div id="panel"><?$APPLICATION->ShowPanel();?></div>
<?/*<div style="display: none;"><?$APPLICATION->IncludeComponent(
        "luxar:callback.form",
        "fast_order",
        Array(
            "COMPONENT_TEMPLATE" => "fast_order",
            "IBLOCK_TYPE" => "info",
            "IBLOCK_ID" => "76",
            "FIELDS" => array("COMMENT", "NAME", "PHONE"),
            "REQUIRED_FIELDS" => array("NAME", "PHONE"),
            "SEND_OK_MESSAGE" => "Мы скоро Вам перезвоним",
            "ID" => "catalog_fast_order_"
        )

    );?></div>*/?>
	<!--div id="top"></div-->
	<!--a href="#" id="scroll_top"></a-->

	<?$APPLICATION->IncludeComponent(
		"luxar:super",
		"fast_order_fixed",
		Array(
			"COMPONENT_TEMPLATE" => "fast_order_fixed"
		)
	);?>
	<div class="html">
		<div id="sidebar">
			<div id="sidebar_top">

				<div id="sidebar_search">
					<?$APPLICATION->IncludeComponent(
						"bitrix:search.title",
						"slidebar",
						Array(
							"CATEGORY_0" => array("iblock_catalog"),
							"CATEGORY_0_TITLE" => "Товары",
							"CATEGORY_0_iblock_catalog" => array("33"),
							"CHECK_DATES" => "N",
							"COMPONENT_TEMPLATE" => ".default",
							"CONTAINER_ID" => "slidebar-title-search",
							"INPUT_ID" => "slidebar-title-search-input",
							"NUM_CATEGORIES" => "1",
							"ORDER" => "date",
							"PAGE" => "#SITE_DIR#search/",
							"SHOW_INPUT" => "Y",
							"SHOW_OTHERS" => "N",
							"TOP_COUNT" => "15",
							"USE_LANGUAGE_GUESS" => "Y"
						)
					);?>
					
				</div>
				<div class="clearfix"></div>
			</div>
            <div id="sidebar_cart">

					<?$APPLICATION->IncludeComponent(
						"bitrix:sale.basket.basket.line",
						"header_ucenka",
						array(
							"PATH_TO_BASKET" => "/order/",
							"PATH_TO_PERSONAL" => SITE_DIR."personal/",
							"PATH_TO_PROFILE" => SITE_DIR."personal/",
							"PATH_TO_REGISTER" => SITE_DIR."login/",
							"POSITION_FIXED" => "N",
							"SHOW_AUTHOR" => "N",
							"SHOW_EMPTY_VALUES" => "N",
							"SHOW_NUM_PRODUCTS" => "Y",
							"SHOW_PERSONAL_LINK" => "N",
							"SHOW_PRODUCTS" => "N",
							"SHOW_TOTAL_PRICE" => "Y",
							"COMPONENT_TEMPLATE" => "header",
							"PATH_TO_ORDER" => SITE_DIR."personal/order/make/",
							"PATH_TO_AUTHORIZE" => "",
							"SHOW_REGISTRATION" => "Y",
							"HIDE_ON_BASKET_PAGES" => "N",
							"COMPOSITE_FRAME_MODE" => "Y",
							"COMPOSITE_FRAME_TYPE" => "STATIC"
						),
						false
					);?>
            </div>
			<nav>
				<?/*$APPLICATION->IncludeComponent(
					"luxar:super",
					"city_choise_sidebar",
					Array(
						"COMPONENT_TEMPLATE" => "city_choise_sidebar"
					)
				);*/?>
			</nav>
			<nav>
				<?$APPLICATION->IncludeComponent(
					"bitrix:menu",
					"sidebar",
					Array(
						"ROOT_MENU_TYPE" => "top",
						"MAX_LEVEL" => "1",
						"CHILD_MENU_TYPE" => "top",
						"USE_EXT" => "Y",
						"DELAY" => "N",
						"ALLOW_MULTI_SELECT" => "N",
						"MENU_CACHE_TYPE" => "A",
						"MENU_CACHE_TIME" => "3600",
						"MENU_CACHE_USE_GROUPS" => "N",
						"MENU_CACHE_GET_VARS" => array()
					),
				false
				);?>
			</nav>
			<nav>
				<?$APPLICATION->IncludeComponent(
					"bitrix:menu",
					"sidebar",
					Array(
						"ROOT_MENU_TYPE" => "header_top_menu",
						"MAX_LEVEL" => "1",
						"CHILD_MENU_TYPE" => "",
						"USE_EXT" => "N",
						"DELAY" => "N",
						"ALLOW_MULTI_SELECT" => "N",
						"MENU_CACHE_TYPE" => "A",
						"MENU_CACHE_TIME" => "3600",
						"MENU_CACHE_USE_GROUPS" => "N",
						"MENU_CACHE_GET_VARS" => array()
					),
				false
				);?>
			</nav>
			<nav>
				<div class="header-sales"><a href="/info/actions/">Акции</a></div>
			</nav>
			<nav>
				<div class="sidebar_user">
				<? if ($USER->IsAuthorized()):?>
					<a href="/personal/" class="user" title="Перейти в личный кабинет"><span></span> <?=$USER->GetFullName()?></a>
					<a href="/auth/?logout=yes&back_url=<?=rawurlencode($_SERVER['REQUEST_URI'])?>" title="Выйти" class="exit" onClick="return confirm('Вы действительно хотите выйти?');"></a>
				<? else:?>
					<a href="/auth/" class="login"><span></span> Вход / Регистрация</a>

				<? endif?>
				</div>
			</nav>
		</div>
		<div class="wrapper">
			<div class="inner">
				<div id="header">
					<div class="page_container">
						<div id="header-burger"><a href="#" id="showHideSidebar"></a></div>
						<div id="header_cart">

                            <?$APPLICATION->IncludeComponent(
                                "bitrix:sale.basket.basket.line",
                                "header_ucenka",
                                array(
                                    "PATH_TO_BASKET" => "/order/",
                                    "PATH_TO_PERSONAL" => SITE_DIR."personal/",
                                    "PATH_TO_PROFILE" => SITE_DIR."personal/",
                                    "PATH_TO_REGISTER" => SITE_DIR."login/",
                                    "POSITION_FIXED" => "N",
                                    "SHOW_AUTHOR" => "N",
                                    "SHOW_EMPTY_VALUES" => "N",
                                    "SHOW_NUM_PRODUCTS" => "Y",
                                    "SHOW_PERSONAL_LINK" => "N",
                                    "SHOW_PRODUCTS" => "N",
                                    "SHOW_TOTAL_PRICE" => "Y",
                                    "COMPONENT_TEMPLATE" => "header",
                                    "PATH_TO_ORDER" => SITE_DIR."personal/order/make/",
                                    "PATH_TO_AUTHORIZE" => "",
                                    "SHOW_REGISTRATION" => "Y",
                                    "HIDE_ON_BASKET_PAGES" => "N",
                                    "COMPOSITE_FRAME_MODE" => "Y",
                                    "COMPOSITE_FRAME_TYPE" => "STATIC"
                                ),
                                false
                            );?>

						</div>
						<div id="header_top_menu">
							<?$APPLICATION->IncludeComponent(
								"luxar:super",
								"user_block",
								Array(
									"COMPONENT_TEMPLATE" => "user_block"
								)
							);?>
							<?/*$APPLICATION->IncludeComponent(
								"luxar:super",
								"city_choise",
								Array(
									"COMPONENT_TEMPLATE" => "city_choise"
								)
							);*/?>
							<?$APPLICATION->IncludeComponent(
	"bitrix:menu", 
	"header_top_menu", 
	array(
		"ROOT_MENU_TYPE" => "header_top_menu",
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
		"COMPONENT_TEMPLATE" => "header_top_menu",
		"COMPOSITE_FRAME_MODE" => "Y",
		"COMPOSITE_FRAME_TYPE" => "STATIC"
	),
	false
);?>
						</div>
						<div id="logo"><a href="/"><img src="<?=SITE_TEMPLATE_PATH?>/images/new_logoss.png" alt="Интерком Л" /></a></div>
						<div id="automarket"></div>
						<div id="header_phone" class="phone_container">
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
						<div id="header_search">
							<?$APPLICATION->IncludeComponent(
								"bitrix:search.title",
								"header",
								Array(
									"CATEGORY_0" => array("iblock_catalog"),
									"CATEGORY_0_TITLE" => "Товары",
									"CATEGORY_0_iblock_catalog" => array("33"),
									"CHECK_DATES" => "N",
									"COMPONENT_TEMPLATE" => ".default",
									"CONTAINER_ID" => "title-search",
									"INPUT_ID" => "title-search-input",
									"NUM_CATEGORIES" => "1",
									"ORDER" => "date",
									"PAGE" => "#SITE_DIR#search/",
									"SHOW_INPUT" => "Y",
									"SHOW_OTHERS" => "N",
									"TOP_COUNT" => "15",
									"USE_LANGUAGE_GUESS" => "Y"
								)
							);?>
						</div>
						<div id="top_menu_container">
							<div class="header-sales"><a href="/info/actions/">Акции</a></div>
							<?$APPLICATION->IncludeComponent(
	"bitrix:menu", 
	"main", 
	array(
		"ROOT_MENU_TYPE" => "top",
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
		"COMPONENT_TEMPLATE" => "main",
		"COMPOSITE_FRAME_MODE" => "Y",
		"COMPOSITE_FRAME_TYPE" => "STATIC"
	),
	false
);?>
							<div class="clearfix"></div>
						</div>
					</div>
					<div id="top_menu_container_bcg"></div>
				</div>
				<div<? if (!INDEX_PAGE):?> class="page_container"<? endif?> id="body">
					<div id="page-wrapper">
					<?$APPLICATION->IncludeComponent(
						"bitrix:main.include",
						"",
						Array(
							"COMPONENT_TEMPLATE" => ".default",
							"AREA_FILE_SHOW" => "sect",
							"AREA_FILE_SUFFIX" => "top",
							"EDIT_TEMPLATE" => "",
							"AREA_FILE_RECURSIVE" => "Y"
						)
					);?>
					<?$APPLICATION->IncludeComponent(
	"bitrix:breadcrumb", 
	".default", 
	array(
		"COMPONENT_TEMPLATE" => ".default",
		"START_FROM" => "0",
		"PATH" => "",
		"SITE_ID" => "lm",
		"COMPOSITE_FRAME_MODE" => "Y",
		"COMPOSITE_FRAME_TYPE" => "STATIC"
	),
	false
);?>