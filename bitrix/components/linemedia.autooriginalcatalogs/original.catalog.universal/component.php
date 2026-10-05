<?php
/*
 * компонент выводит автокаталог текдока из нашего API
 */
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();


/*
* Проверка наличия необходимых модулей
*/
if (!CModule::IncludeModule("linemedia.autooriginalcatalogs")) {
	ShowError(GetMessage("LM_AUTOPORTAL_MODULE_NOT_INSTALL"));
	return;
}

/*
* Подключим на страницу jquery
*/
if ($arParams['INCLUDE_JQUERY'] == 'Y')
	CJSCore::Init(array('jquery'));

/*
* Добавим сборщик статистики Linemedia
*/
if($arParams['DISABLE_STATS'] != 'Y')
	$APPLICATION->AddHeadScript('http://api.auto-expert.info/api.js');


/*
 * Учитывать ли бренд в ссылке на поиск
 */
$arParams['NO_BRAND'] = $arParams['NO_BRAND'] ?: 'N';




/*
 * Учитывать ли бренд в ссылке на поиск
 */
$BRAND = (string) $BRAND ?: '';


/*
 * Защита от парсинга каталога для авторизованного пользователя
 */
if (LinemediaAutoOriginalCatalogsUserHelper::isRobot('LM_AUTO_ORIG_CAT_HIT')) {
	$arResult['ERROR'] = GetMessage('LM_AUTO_ORIGINAL_SCAN_ERROR');
	$this->IncludeComponentTemplate('error');
	return;
}


$arUrlTemplates = array(
	"part_details" => "part-info/#BRAND#/#ARTICLE_ID#/",

	"brands" => "index.php",
	"models" => "index.php?BRAND=#BRAND#",
	"group_types" => "index.php?BRAND=#BRAND#&MODEL=#MODEL#",
	"groups" => "index.php?BRAND=#BRAND#&MODEL=#MODEL#&GROUP_TYPE=#GROUP_TYPE#",
	"group_sections" => "index.php?BRAND=#BRAND#&MODEL=#MODEL#&GROUP_TYPE=#GROUP_TYPE#&GROUP=#GROUP#",
	"parts" => "index.php?BRAND=#BRAND#&MODEL=#MODEL#&GROUP_TYPE=#GROUP_TYPE#&GROUP=#GROUP#&GROUP_SECTION=#GROUP_SECTION#",
	"vin"   => "index.php?vin=#VIN#"
);


$arUrlTemplatesSEF = array(
	"part_details" => "part-info/#BRAND#/#ARTICLE_ID#/",

	"brands" => "index.php",
	"models" => "#BRAND#/",
	"group_types" => "#BRAND#/#MODEL#/",
	"groups" => "#BRAND#/#MODEL#/#GROUP_TYPE#/",
	"group_sections" => "#BRAND#/#MODEL#/#GROUP_TYPE#/#GROUP#/",
	"parts" => "#BRAND#/#MODEL#/#GROUP_TYPE#/#GROUP#/#GROUP_SECTION#/",
	"vin"   => "vin/?vin=#VIN#",
);

$arVariables = array();


/*
 * Обработка адресов.
 */
$url  = $APPLICATION->GetCurPage(true);
if ($arParams['SEF_MODE'] == 'Y') {
	$arUrlTemplates = $arUrlTemplatesSEF;
}
$page = CComponentEngine::ParseComponentPath($arParams['SEF_FOLDER'], $arUrlTemplates, $arVariables, $url);


/*
 * Если $page === false, то у нас ни один из $arUrlTemplates не подошёл.
 * Будем считать, что это возможно в случае, когда у нас нет завершающего слеша
 * Поэтому редиректим на страницу со слешем на конце (но только в случае включённого чпу).
 */
if ($page == false && $arParams['SEF_MODE'] == 'Y') {
	$uri = filter_input(INPUT_SERVER, 'REQUEST_URI', FILTER_DEFAULT);
	$path = parse_url($uri, PHP_URL_PATH);
	$path = str_replace('index.php', '', $path);
	if (strrpos($path, '/') != strlen($path)-1) {
		$q = parse_url($uri, PHP_URL_QUERY);
		if (strlen($q)) {
			LocalRedirect($path.'/?'.$q, 1, '301 Moved Permanently');
		} else {
			LocalRedirect($path.'/', 1, '301 Moved Permanently');
		}
		return;
	}
}


/*
 * Для того, чтобы можно было вызвать компонента на другой странице с последующим редиректом в по пути SEF_FOLDER
 */
if ($page == false) {
	$page = 'brands';
}
/*
* Подключаемся к API
*/
$api = new LinemediaAutoOriginalCatalogsApiDriver();

$BRAND = (string) $arVariables['BRAND'];
$arResult['BRAND'] = $BRAND;

$arVariables = array_map('intval', $arVariables);


/*
* Дополнительная фильтрация из запроса по VIN
*/
$additional_url = '';

$available_additional_vars = array('body_code', 'engine_code', 'transm_code');

foreach($available_additional_vars AS $var_code) {
	if($_GET[$var_code]) {
		$$var_code = strval($_GET[$var_code]);
		$additional_url[] = $var_code . '=' . $$var_code;
	}
}
$additional_url = count($additional_url) ? '?' . join('&', $additional_url) : '';
$arResult['ADDITIONAL_URL'] = $additional_url;

if ($page == 'part_details') {

	try {
		$data = $api->query('getOriginalArticleDetails', array('brand_code' => $BRAND, 'article_id' => $arVariables['ARTICLE_ID']));
	} catch (Exception $e) {
		$arResult['ERROR'] = $e->GetMessage();
		$this->IncludeComponentTemplate('error');
		return;
	}

	$article = $data['data']['article'];

	if ($arParams['NO_BRAND'] == 'Y' ) {
		$searchInfo = array(
			'article' => $article['Article'],
		);
	} else {
		$searchInfo = array(
			'article' => $article['Article'],
			'brand_title' => $article['Brand'],
		);
	}
	
	$article['search_url'] = LinemediaAutoOriginalCatalogsUrlHelper::getPartUrl($searchInfo, $arParams['SEARCH_ARTICLE_URL']);

	/*
	 * Если запчасть не найдена
	 */
	if ($article['Article'] == '') {
		CHTTP::SetStatus(404);
	}

	$arResult['ARTICLE'] = $article;
	$template = 'part_info';

} elseif ($page == 'parts') {

	try {
		$data = $api->query('getOriginalArticles', array(
			'brand_code' => $BRAND,
			'group_section_id' => $arVariables['GROUP_SECTION'],
			'body_code' => $body_code,
			'engine_code' => $engine_code,
			'transm_code' => $transm_code,
		));
	} catch (Exception $e) {
		$arResult['ERROR'] = $e->GetMessage();
		$this->IncludeComponentTemplate('error');
		return;
	}
	
	$brand_title = $data['data']['brand']['Name'];
	$articles = $data['data']['articles'];


	foreach ($articles as $key => $detail) {
	
		/*
		 * Это не деталь, а группа
		 */
		if ($detail['is_group'] == 1) {
			continue;
		}

		if ($arParams['NO_BRAND'] == 'Y') {
			$searchInfo = array(
				'article' => $detail['Article'],
			);
		} else {
			$searchInfo = array(
				'article' => $detail['Article'],
				'brand_title' => $brand_title,
			);
		}
		
		$articles[$key]['search_url'] = LinemediaAutoOriginalCatalogsUrlHelper::getPartUrl($searchInfo, $arParams['SEARCH_ARTICLE_URL']);
		
		$articles[$key]['Description'] = str_replace('</br>', "\n", $articles[$key]['Description']);

		/*
		 * Ссылка на детальную страницу запчасти
		 */
		$articles[$key]['part_info_url'] = $arParams['SEF_FOLDER'] . 'part-info/' . $BRAND . '/' . $articles[$key]['ID_art'];

		
		if (CUser::GetId() < 1) {
			$articles[$key]['Article'] 		 = str_pad(substr($articles[$key]['Article'], 0, 2), strlen($articles[$key]['Article']) - 2, '*');
			$articles[$key]['search_url']	 = '?SHOW_AUTH_FORM=1';
			$articles[$key]['part_info_url'] = false;
		}
	}

	foreach ($articles as $key => $part) {
		if (count($part['PRICES']) > 0) {
			$articles[$key]['min_price'] = min(array_keys($part['PRICES']));
			$articles[$key]['max_price'] = max(array_keys($part['PRICES']));
		}
		
		//Добавлено для отключения выводя таблицы в случае отсутствия товаров
		
		if(/*isset($part['PRICES']) && */isset($part['Article'])) {
			$arResult['CAN_SHOW_TABLE'] = 1;
		}
	}

	$arResult['ARTICLES'] = $articles;
	$arResult['MODEL'] = $data['data']['model'];
	$arResult['GROUP_TYPE'] = $data['data']['group_type'];
	$arResult['GROUP'] = $data['data']['group'];
	$arResult['GROUP_SECTION'] = $data['data']['group_section'];
	$arResult['images_prefix'] = $data['data']['images_prefix'];
	$template = 'parts';


} elseif ($page == 'group_sections') {

	try {
		$data = $api->query('getOriginalGroupSections', array('brand_code' => $BRAND, 'group_id' => $arVariables['GROUP']));
	} catch (Exception $e) {
		$arResult['ERROR'] = $e->GetMessage();
		$this->IncludeComponentTemplate('error');
		return;
	}
	$arResult['GROUP_SECTIONS'] = $data['data']['group_sections'];
	$arResult['MODEL'] = $data['data']['model'];
	$arResult['GROUP_TYPE'] = $data['data']['group_type'];
	$arResult['GROUP'] = $data['data']['group'];
	$arResult['images_prefix'] = $data['data']['images_prefix'];
	$template = 'group_sections';

} elseif ($page == 'groups') {

	try {
		$data = $api->query('getOriginalGroups', array('brand_code' => $BRAND, 'group_type_id' => $arVariables['GROUP_TYPE']));
	} catch (Exception $e) {
		$arResult['ERROR'] = $e->GetMessage();
		$this->IncludeComponentTemplate('error');
		return;
	}
	$arResult['GROUPS'] = $data['data']['groups'];
	$arResult['MODEL'] = $data['data']['model'];
	$arResult['GROUP_TYPE'] = $data['data']['group_type'];
	$template = 'groups';

} elseif($page == 'group_types') {

	try {
		$data = $api->query('getOriginalModifications', array('brand_code' => $BRAND, 'model_id' => $arVariables['MODEL']));
	} catch (Exception $e) {
		$arResult['ERROR'] = $e->GetMessage();
		$this->IncludeComponentTemplate('error');
		return;
	}
	$arResult['MODIFICATIONS'] = $data['data']['modifications'];
	$arResult['MODEL'] = $data['data']['model'];


	$template = 'group_types';

} elseif($page == 'models') {

	try {
		$data = $api->query('getOriginalModels', array('brand_code' => $BRAND, 'brand_id' => $arVariables['BRAND']));
	} catch (Exception $e) {
		$arResult['ERROR'] = $e->GetMessage();
		$this->IncludeComponentTemplate('error');
		return;
	}
	$arResult['MODELS'] = $data['data']['models'];

	$arResult['images_prefix'] = $data['data']['images_prefix'];
	$template = 'models';
} elseif($page == 'brands') {
	try {
		$data = $api->query('getOriginalBrands', array());
	} catch (Exception $e) {
		echo $e->GetMessage();
		return;
	}

	$arResult['catalogs'] = array();
	$catalogs = (array) $data['data']['brands'];

	foreach($catalogs as $catalog) {
		if(!$catalog['available'] AND !CUser::IsAdmin())
			continue;


		$uri = filter_input(INPUT_SERVER, 'REQUEST_URI', FILTER_DEFAULT);
		$path = parse_url($uri, PHP_URL_PATH);
		$path = str_replace('index.php', '', $path);/* prevent "/index.php/" addresses*/

		/*
		 * Для того, чтобы можно было вывести каталоги на главной и споследующим переходом в основную папку каталогов
		 */
		$path = $arParams['SEF_FOLDER'] ?: $path;
		if (strrpos($path, '/') == strlen($path)-1) {
			$catalog['URL'] = $path . $catalog['code'] . '/';
		}
		$arResult['catalogs'][ strtolower($catalog['code']) ] = $catalog;
	}
	$template = 'brands';

} elseif($page == 'vin' || $page == 'vin_search') {

	$VIN = (string) $_REQUEST['vin'];
	$VIN = trim(htmlspecialchars($VIN));
	$arResult['VIN_CODE'] = $VIN;

	if ($VIN != '') {
		/*
		 * Подключаемся к API
		 */
		$api = new LinemediaAutoOriginalCatalogsApiDriver();

		try {
			$data = $api->query('decodeVinUniversal', array('vin' => addslashes($VIN)));
		} catch (Exception $e) {
			$arResult['ERROR'] = $e->GetMessage();
		}

		$catalogsDir = str_replace('index.php', '', $_SERVER['REAL_FILE_PATH']);

		$arResult['CATALOG_URL'] = str_replace(array('#BRAND#','#MODEL#', '#TYPE#'), array($data['data']['brand_code'], $data['data']['vin']['ID_mod'], $data['data']['vin']['ID_typ']), $catalogsDir . "#BRAND#/#MODEL#/#TYPE#/") . '?body_code=' . $data['data']['vin']['BodyCode'] .'&engine_code=' . $data['data']['vin']['EngineCode'] .'&transm_code=' .
		$data['data']['vin']['TransmCode'] . '&year=' . $data['data']['vin']['Year'];

		$arResult['VIN'] = $data['data']['vin'];
	}

	$template = 'vin';

} else {
	// error?
	//die('error');
}



/*
 *  Хлебные крошки.
 */
if ($arParams['ADD_SECTIONS_CHAIN'] == 'Y') {

    if(isset($data['data']['brand']['Name'])) {
        $brand_title = $data['data']['brand']['Name'];
        $APPLICATION->SetTitle(GetMessage('LM_AUTOPORTAL_TITLE_CATALOG', array("#BRAND#" => $brand_title)));
    }

	if($brand_title) {
		$APPLICATION->AddChainItem($brand_title, $arParams['SEF_FOLDER'].$BRAND.'/');
	}


	/*
	* Присутствует выбор запчасти (детальная информация)
	*/
	if ($arVariables['ARTICLE_ID'] != '') {
		$article_title = $data['data']['article']['Brand'] . ' ' .$data['data']['article']['Article'];
		$APPLICATION->AddChainItem(GetMessage('LM_AUTOPORTAL_PART_INFO_FOR').$article_title, $arParams['SEF_FOLDER'].'part-info/'.$BRAND.'/'.$arVariables['ARTICLE_ID'].'/');
		$APPLICATION->SetTitle(GetMessage('LM_AUTOPORTAL_PART_INFO_FOR').$article_title);
	}



	/*
	* Присутствует выбор модели
	*/
	if($arVariables['MODEL'] != '') {
		$model_title = $data['data']['model']['Name'];
		$APPLICATION->AddChainItem($model_title, $arParams['SEF_FOLDER'].$BRAND.'/'.$arVariables['MODEL'].'/');
		$APPLICATION->SetTitle(GetMessage('LM_AUTOPORTAL_CATALOG_FOR').$brand_title.' '.$model_title);
	}


	/*
	* Присутствует выбор типа группы
	*/
	if($arVariables['GROUP_TYPE'] != '') {
		$group_type_title = $data['data']['group_type']['Name'];
		$APPLICATION->AddChainItem($group_type_title, $arParams['SEF_FOLDER'].$BRAND.'/'.$arVariables['MODEL'].'/'.$arVariables['GROUP_TYPE'].'/');
		$APPLICATION->SetTitle($group_type_title . ' ' .$brand_title.' '.$model_title);
	}

	/*
	* Присутствует выбор группы
	*/
	if($arVariables['GROUP'] != '') {
		$group_title = $data['data']['group']['Name'];
		$APPLICATION->AddChainItem($group_title, $arParams['SEF_FOLDER'].$BRAND.'/'.$arVariables['MODEL'].'/'.$arVariables['GROUP_TYPE'].'/'.$arVariables['GROUP'].'/');
		$APPLICATION->SetTitle($group_title . ' ' .$brand_title.' '.$model_title);
	}


	/*
	* Присутствует выбор секции группы
	*/
	if($arVariables['GROUP_SECTION'] != '') {
		$group_section_title = $data['data']['group_section']['Name'];
		$APPLICATION->AddChainItem($group_section_title, $arParams['SEF_FOLDER'].$BRAND.'/'.$arVariables['MODEL'].'/'.$arVariables['GROUP_TYPE'].'/'.$arVariables['GROUP'].'/'.$arVariables['GROUP_SECTION'].'/');
		$APPLICATION->SetTitle($group_section_title . ' ' .$brand_title.' '.$model_title);
	}


}


/*
* Форма авторизации для незарегистрированных пользователей
*/
if(CUser::GetID() < 1 AND isset($_REQUEST['SHOW_AUTH_FORM']))
{
	$APPLICATION->AuthForm(GetMessage('LM_AUTO_ORIGINAL_NEED_AUTH'));
} else {
	/*
	* Подключение шаблона
	*/
	$this->IncludeComponentTemplate($template);
}