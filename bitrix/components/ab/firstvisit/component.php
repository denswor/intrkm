<?
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

$arResult['SHOPS_CITY'] = array();
$arResult['ALL_CITY'] = array();

if (isset($_COOKIE["cookie_city"])) { // город в куках есть, чел уже заходил
    $arResult["COOKIE_CITY"] = $_COOKIE["cookie_city"];
    $arResult['SHOW_FORM'] = false;
    $_SESSION['USER_CITY_ID'] = $_COOKIE["cookie_city"];
} else { // куков нету, смотрим в сессии, определенной в init.php
    $arResult['SHOW_FORM'] = true;
    if($arParam['DEFAULT_CITY']) {
        $arResult["COOKIE_CITY"] = $arParam['DEFAULT_CITY'];
    } else { // в init.php город не определили
        $arResult["COOKIE_CITY"] = 0;
    }

}


if($arResult['SHOW_FORM']) {
// получаем все города
    CModule::IncludeModule('sale');
    $rsCities = CSaleLocation::GetList(array("CITY_NAME" => "ASC"), array("LID" => LANGUAGE_ID, "!CITY_NAME" => ""));

    while ($arCity = $rsCities->Fetch()) {
        $arResult['ALL_CITY'][$arCity['ID']] = $arCity['CITY_NAME'];
        $arResult['CITY_CITY'][$arCity['CITY_NAME']] = $arCity['ID'];
    }

    $userCityName = '';
    if (array_key_exists($arResult["COOKIE_CITY"], $arAllCities)) {
        $userCityName = $arResult['SHOPS_CITY'][$arResult["COOKIE_CITY"]]; // типо нашли из всех городов название определенного по геолокатион
    }
    $arResult['USER_CITY_NAME'] = $userCityName;

// получаем города с пунктами продаж
    $arCities = array();
    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ACTIVE' => 'Y',
            'IBLOCK_ID' => 7
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'NAME')
    );
    while ($arRes = $res->GetNext(true, false)) {
        $arResult['SHOPS_CITY'][$arRes['ID']] = $arRes['NAME'];
    }


    $this->IncludeComponentTemplate();
}

?>

<? /*
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();
if (isset($_COOKIE["gormest"]))
{
    $arResult["COOKIE_CITY"] = htmlspecialchars($_COOKIE["gormest"]);
    //совместимость со старым функционалом
    $_SESSION["gormest"] = $_COOKIE["gormest"];
}

if (isset($_POST["gormest"]))
{
    $arResult["POST_CITY"] = htmlspecialchars($_POST["gormest"]);
    //совместимость со старым функционалом
    $_SESSION["gormest"] = $_POST["gormest"];
}

$arResult["ITEMS"] = array();


$obCache = new CPHPCache;
$lifeTime = intval($arParams["CACHE_TIME"]) ? intval($arParams["CACHE_TIME"]) : 3600;
$cacheId = "locationsCache".$_COOKIE["gormest"];

if($obCache -> StartDataCache($lifeTime, $cacheId, "/geoPVZ"))
{
    $arCacheItemsResult = array();
    if (CModule :: IncludeModule('iblock'))
    {
        $resElem = CIBlockElement :: GetList(
            array("name" => "asc"),
            array(
                "IBLOCK_CODE" => $arParams["IBLOCK_PVZ_CODE"],
                "ACTIVE" => "Y"
            ),
            false,
            false,
            array("NAME", "ID", "IBLOCK_ID", "PROPERTY_ADDRESS", "PROPERTY_PHONE", "PROPERTY_TYPE", "PROPERTY_REGION", "DETAIL
        );
        while ($arElem = $resElem -> GetNext())
        {
            $arCacheItemsResult[] = $arElem;
        }
    }
    $obCache -> EndDataCache(

        array("arCacheItemsResult" => $arCacheItemsResult)
    );
}
else
{
    extract($obCache -> GetVars());
}

$arResult["ITEMS"] = $arCacheItemsResult;

//Транспонируем для разбивки по 4 колонки
//сильно не ругать, писалось ночью =)
define("cols_cnt", 4);
$tmp_table = array();
foreach ($arResult["ITEMS"] as $arItem)
{
    $tmp_table[] = array("NAME" => $arItem["NAME"], "ID" => $arItem["ID"]);
}
//Сколько строчек
$cnt_rows = ceil(count($tmp_table) / cols_cnt); //3
$max_cnt = $cnt_rows * cols_cnt; //12
$row_step = $max_cnt / $cnt_rows; //4
$col_idx = 0;
$cur_row = 1;
$cur_col = 1;
$row_idx = $cur_col - 1;
$tmp_table_T = array();
for ($i = 0; $i < $max_cnt; $i++)
{
    if (isset($tmp_table[$i]))
        $tmp_table_T[$row_idx] = $tmp_table[$i];
    else
        $tmp_table_T[$row_idx]["NAME"] = "&nbsp;";
    $row_idx += $row_step;
    $cur_row ++;
    if ($cur_row > $cnt_rows)
    {
        $cur_row = 1;
        $cur_col ++;
        $row_idx = $cur_col - 1;
    }
}

$sorted_tmp_table_T = array();

for ($i = 0; $i < count($tmp_table_T); $i++)
{
    $sorted_tmp_table_T[] = $tmp_table_T[$i];
}
$arResult["ITEMS_T"] = $sorted_tmp_table_T;

function MarkItemSelected(&$arItems, $compareCity, &$infoValues, &$boolFlag)
{
    $boolFlag = false;
    foreach ($arItems as &$item)
    {
        if ($item["NAME"] == $compareCity)
        {
            $item["SELECTED"] = true;
            $boolFlag = true;
            $infoValues["TEL"] = implode(', ', $item["PROPERTY_PHONE_VALUE"]);
            $infoValues["TYPE"] = $item["PROPERTY_TYPE_VALUE"];
            if (count($item["PROPERTY_ADDRESS_VALUE"]) > 1)
            {
                $infoValues["ADDR"] = $item["PROPERTY_ADDRESS_VALUE"][0];
                $infoValues["MORE_ADDR"] = true;
            }
            else
            {
                $infoValues["ADDR"] = $item["PROPERTY_ADDRESS_VALUE"][0];
            }
            $infoValues["DETAIL_PAGE_URL"] = strtolower($item["DETAIL_PAGE_URL"]);
            $infoValues["CITY"] = $item["NAME"];
            $infoValues["CITY_ID"] = $item["ID"];
            break;
        }
    }
    unset ($item);
}

$infoValues["TEL"] = implode(', ', $item["PROPERTY_PHONE_VALUE"]);
$infoValues["TYPE"] = $item["PROPERTY_TYPE_VALUE"];
$infoValues["ADDR"] = implode(', ', $item["PROPERTY_ADDRESS_VALUE"]);$infoValues = array();

//POST

//Ситуация, если пользователь сменил город из выпадающего списка
//Если есть город в POST, пробуем его поискать в списке
$post_city = false;
if (isset($arResult["POST_CITY"]))
{
    MarkItemSelected($arResult["ITEMS"], $arResult["POST_CITY"], $infoValues, $post_city);
}

//COOKIE
//Ситуация, если пользователь зашел снова на сайт и в cookie у него сохранился город
//Если есть город в COOKIE, пробуем его поискать в списке
$cookie_city = false;
if (isset($arResult["COOKIE_CITY"]) && !$post_city)
{
    MarkItemSelected($arResult["ITEMS"], $arResult["COOKIE_CITY"], $infoValues, $cookie_city);
}

//geoip
//Ситуация, если пользователь впервые зашел на сайт, определяем его город по ip и пробуем поискать в списке
//Если город определился и нашелся в списке, то выделяем его
$geoip_city = false;
if (!$post_city && !$cookie_city)
{
    $gb = new \AB\IPGeoBase();
    $data = $gb->getRecord($_SERVER["REMOTE_ADDR"]);
    //$data = $gb->getRecord('192.168.0.1');


    if (is_array($data))
    {
        $arResult["GEOIP"]["RANGE"] = $data["range"];
        $arResult["GEOIP"]["CC"] = $data["cc"];
        $arResult["GEOIP"]["CITY"] = iconv('cp1251', 'utf8', $data["city"]);
        $arResult["GEOIP"]["REGION"] = iconv('cp1251', 'utf8', $data["region"]);
        $arResult["GEOIP"]["DISTRICT"] = iconv('cp1251', 'utf8', $data["district"]);
        $arResult["GEOIP"]["LAT"] = $data["lat"];
        $arResult["GEOIP"]["LNG"] = $data["lng"];

        MarkItemSelected($arResult["ITEMS"], $arResult["GEOIP"]["CITY"], $infoValues, $geoip_city);
    }
}

$arResult["BOOL_GEOIP_CITY"] = $geoip_city;
$arResult["BOOL_COOKIE_CITY"] = $cookie_city;
$arResult["BOOL_POST_CITY"] = $post_city;

//Если ничего не найдено
if ($geoip_city || $cookie_city || $post_city)
{
    $arResult["HAS_SELECTED_CITY"] = true;
}
else
{
    $arResult["HAS_SELECTED_CITY"] = false;
    $infoValues["TEL"] = $arParams["DEFAULT_TEL"];
    $infoValues["TYPE"] = $arParams["DEFAULT_TYPE"];
    $infoValues["ADDR"] = $arParams["DEFAULT_ADDR"];
    $infoValues["CITY"] = (isset($arResult["GEOIP"]["CITY"]) ? $arResult["GEOIP"]["CITY"] : $arParams["DEFAULT_CITY"]);
    $infoValues["CITY_ID"] = "";
}

$arResult["INFO_VALUES"] = $infoValues;

//echo "<pre>"; var_dump($arResult); echo "</pre>";

$this->IncludeComponentTemplate();
*/ ?>
