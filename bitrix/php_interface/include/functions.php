<?php

// функция для определения падежа. пример использования getCase(5, 'день', 'дня', 'дней')
function getCase($number, $end1, $end2, $end3)
{
    if($number > 10 and $number < 20)
        $out = $end3;
    else
    {
        switch(substr($number , -1))
        {
            case '1': $out = $end1; break;
            case '2':
            case '3':
            case '4': $out = $end2; break;
            case '5':
            case '6':
            case '7':
            case '8':
            case '9':
            case '0': $out = $end3; break;
        }
    }
    return $out;
}

/**
 * @description функция-надстройка над CFile::ResizeImageGet
 * @param $picture_id ID картинки
 * @param $arSize массив с размерами, ключи width & height
 * @param $resizeType тип ресайза
 * @param $resizeFilters фильтры, наложение ватермарка
 * @return array Массив картинки с ключами SRC, WIDTH, HEIGHT
 */
function ABResizeImageGet($picture_id, $arSize, $resizeType=BX_RESIZE_IMAGE_PROPORTIONAL, $resizeFilters = false)
{
    $arFile = CFile::GetFileArray($picture_id);

    // если на изображение требуется наложить ватермарк, а оно не нуждается в ресайзе - тогда ватермарк не наложится
    // для этого от реального размера изображения отнимем по 1 пикс
    if(is_array($resizeFilters) && $arFile['HEIGHT'] <= $arSize['height'] && $arFile['WIDTH'] <= $arSize['width'])
    {
        $arSize['width'] = $arFile['WIDTH'] - 1;
        $arSize['height'] = $arFile['HEIGHT'] - 1;
    }

    if($arSize['height'] && !$arSize['width'] && $resizeType === BX_RESIZE_IMAGE_PROPORTIONAL)
    {
        $arSize['width'] = round($arFile['WIDTH'] * $arSize['height'] / $arFile['HEIGHT']);
    }
    elseif(!$arSize['height'] && $arSize['width'] && $resizeType === BX_RESIZE_IMAGE_PROPORTIONAL)
    {
        $arSize['height'] = round($arFile['HEIGHT'] * $arSize['width'] / $arFile['WIDTH']);
    }

    $arFileResized = CFile::ResizeImageGet($picture_id, $arSize, $resizeType, true, $resizeFilters);

    $arFile['SRC'] = $arFileResized['src'];
    $arFile['WIDTH'] = $arFileResized['width'];
    $arFile['HEIGHT'] = $arFileResized['height'];

    return $arFile;
}

/**
 * @default Возвращает картинку раздела. Сначала смотрит на заполненность свойства раздела, если пустое - пытается взять картинку любого элемента, входящего в раздел.
 * @param $section_id
 * @return ИД файла-картинки, 0 - не найдено
 */
function GetSectionPicture($section_id)
{
    CModule::IncludeModule('iblock');

    if($section_id == 0) return 0;

    $res = CIBlockSection::GetList( Array("SORT"=>"ASC"), Array('ID' => $section_id));
    if($arRes = $res->Fetch())
    {
        if($arRes['PICTURE'] > 0) return intval($arRes['PICTURE']);
    }

    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC', 'ID' => 'ASC'),
        array(
            'ACTIVE' => 'Y',
            'INCLUDE_SUBSECTIONS' => 'Y',
            'SECTION_ID' => $section_id,
            'IBLOCK_ID' => CATALOG_IBLOCK_ID,
            array(
                'LOGIC' => 'OR',
                array('>PREVIEW_PICTURE' => 0),
                array('>DETAIL_PICTURE' => 0),
            )
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'PREVIEW_PICTURE', 'DETAIL_PICTURE' )
    );

    while($arRes = $res->GetNext(true,false))
    {
        if( $arRes['PREVIEW_PICTURE'] > 0 ) return $arRes['PREVIEW_PICTURE'];
        if( $arRes['DETAIL_PICTURE'] > 0 ) return $arRes['DETAIL_PICTURE'];
    }

    return 0;
}

/**
 * @description Возвращает дефолтную картинку
 * @param int $v
 * @return array
 */
function GetDefaultPicture($v=1)
{
    if($v == 140)
    {
        return array(
            'SRC' => SITE_TEMPLATE_PATH."/image/idefault_140_60.png",
            'WIDTH' => 140,
            'HEIGHT' => 60);
    }

    return array(
    'SRC' => SITE_TEMPLATE_PATH."/image/idefault1.png",
    'WIDTH' => 53,
    'HEIGHT' => 58);
}

// функция транслита
function translit($str,$addRand=false) {
	$str = trim ($str);
    $tr = array(
        "А"=>"a","Б"=>"b","В"=>"v","Г"=>"g",
        "Д"=>"d","Е"=>"e","Ё"=>"e","Ж"=>"j","З"=>"z","И"=>"i",
        "Й"=>"y","К"=>"k","Л"=>"l","М"=>"m","Н"=>"n",
        "О"=>"o","П"=>"p","Р"=>"r","С"=>"s","Т"=>"t",
        "У"=>"u","Ф"=>"f","Х"=>"h","Ц"=>"ts","Ч"=>"ch",
        "Ш"=>"sh","Щ"=>"sch","Ъ"=>"","Ы"=>"yi","Ь"=>"",
        "Э"=>"e","Ю"=>"yu","Я"=>"ya","а"=>"a","б"=>"b",
        "в"=>"v","г"=>"g","д"=>"d","е"=>"e","ё"=>"e","ж"=>"j",
        "з"=>"z","и"=>"i","й"=>"y","к"=>"k","л"=>"l",
        "м"=>"m","н"=>"n","о"=>"o","п"=>"p","р"=>"r",
        "с"=>"s","т"=>"t","у"=>"u","ф"=>"f","х"=>"h",
        "ц"=>"ts","ч"=>"ch","ш"=>"sh","щ"=>"sch","ъ"=>"y",
        "ы"=>"yi","ь"=>"","э"=>"e","ю"=>"yu","я"=>"ya",
        " "=>"-","&"=>"","."=>"","/"=>"-","\""=>"","'"=>"",
        ":"=>"-",","=>"","!"=>"","?"=>"",";"=>"","\\"=>"",
        "@"=>"-","№"=>"","«"=>"","»"=>"","#"=>"",
        "*"=>"","("=>"",")"=>"","^"=>"","&"=>"","%"=>"",
        "®"=>"","і"=>"","#"=>"","ё"=>"yo","Ё"=>"yo"," – "=>"-","–"=>""
    );

    if($addRand) {
        $add = mt_rand(100, 10000);
    }
	else {
        $add = '';
    }
    $str = strtr($str, $tr).$add;
    $str = strtolower($str);
    // заменям все ненужное нам на "-"

    $str = preg_replace('/\W/', '-', $str);
    $str = preg_replace('/-+/', '-', $str);
    //print $str;
    // удаляем начальные и конечные '-'
    $str = trim($str, "-");

    return $str;
}

/**
 * Окружает валюту в span
 * @param $sum
 * @param $currency
 * @return string
 */
function CurrencyFormatWithSpan($sum, $currency)
{
    $sum = CurrencyFormat($sum, $currency);

    $sum = mb_convert_encoding($sum, 'windows-1251', 'utf-8');
    preg_match("/^(.+?)([^\d\s]+)$/", $sum, $match);
    $sum = $match[1].'<span>'.$match[2].'</span>';
    $sum = mb_convert_encoding($sum, 'utf-8', 'windows-1251');

    return $sum;
}

function CurrencyFormatWithSpanOptView($sum, $currency)
{
    $sum = CurrencyFormat($sum, $currency);

    $sum = mb_convert_encoding($sum, 'windows-1251', 'utf-8');
    preg_match("/^(.+?)([^\d\s]+)$/", $sum, $match);
    $sum = str_replace(' ','',$match[1]);
    $sum = mb_convert_encoding($sum, 'utf-8', 'windows-1251');

    return $sum;
}

function GetBasePriceID()
{
    CModule::IncludeModule('catalog');

    $resPrice = GetCatalogGroups('ID', 'ASC');
    while($arPrice = $resPrice->Fetch())
    {
        if($arPrice['BASE'] == 'Y') return $arPrice['ID'];
    }

    return 0;
}

function GetWholesalePriceID()
{
    if(CModule::IncludeModule("sale"))
    {
        $resPrice = GetCatalogGroups('ID', 'DESC');
        while($arPrice = $resPrice->Fetch())
        {
            if($arPrice['BASE'] != 'Y' && $arPrice['CAN_BUY'] == 'Y') return $arPrice['ID'];
        }
    }

    return 4;
}

function GetWholesaleUserGroupID()
{
    return 7;
}

function GetDisplayPriceValue(&$element, $price_id, $wholesale_price_id, $wholesale_user, &$returning_wholesale_price)
{
    $returning_wholesale_price = false;

    if($wholesale_user)
    {
        if(doubleval($element['CATALOG_PRICE_'.$wholesale_price_id]) > 0)
        {
            $returning_wholesale_price = true;
            return doubleval($element['CATALOG_PRICE_'.$wholesale_price_id]);
        }
    }
    return doubleval($element['CATALOG_PRICE_'.$price_id]);
}


/**
 * Получает ID родительских разделов, добавляя их к массиву $result
 * @param $section_id
 * @param $result
 */
function GetParentSectionsIDs($section_id, &$result)
{
    CModule::IncludeModule('iblock');
    if($section_id > 0)
    {
        $resSection = CIBlockSection::GetByID($section_id);
        if($arSection = $resSection->Fetch())
        {
            if($arSection['IBLOCK_SECTION_ID'] > 0)
            {
                $result[] = $arSection['IBLOCK_SECTION_ID'];
                GetParentSectionsIDs($arSection['IBLOCK_SECTION_ID'], $result);
            }
        }
    }
}


/**
 * Получает ID самого верхнего родительского раздела
 * @param $section_id
 */
function GetParentSectionID($section_id)
{
    CModule::IncludeModule('iblock');
    if($section_id > 0)
    {
        $resSection = CIBlockSection::GetByID($section_id);
        if($arSection = $resSection->Fetch())
        {
            if(intval($arSection['IBLOCK_SECTION_ID']) > 0)
            {
                return GetParentSectionID($arSection['IBLOCK_SECTION_ID']);
            }
            else {
                $result = array("ID" => $arSection['ID'], "XML_ID" => $arSection['XML_ID']);
                return $result;
            }
        }
    }
}

/**
 * Возвращает, положен ли товар в корзину пользователя
 * @param $product_id
 * @return bool
 */
function IsProductInBusket($product_id)
{
    if(!isset($GLOBALS['AB_BASKET_ITEMS']))
    {
        CModule::IncludeModule('sale');

        $basketItemsRes = CSaleBasket::GetList(
            array(),
            array(
                "FUSER_ID" => $_SESSION['SALE_USER_ID'],
                "ORDER_ID" => '',
            )
        );

        while( $basketItem = $basketItemsRes->Fetch())
        {
            $GLOBALS['AB_BASKET_ITEMS'][$basketItem['PRODUCT_ID']] = $basketItem['QUANTITY'];
        }

    }

    return intval($GLOBALS['AB_BASKET_ITEMS'][$product_id]);
}


function GetRandomWord($n)
{
    $s = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";

    $res = '';

    for($i = 0; $i < $n; $i++)
    {
        $res .= $s[rand(0, strlen($s)-1)];
    }

    return $res;
}

// функция для скачивания файла с удаленного сервера
// $url - string; возвращает при успешном выполнении полный путь к локальному файлу, либо FALSE при неудаче
function wgetFile($url, $filename)
{

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_TIMEOUT, 300);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION,1);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);


    $st = curl_exec($ch);
    $fd = @fopen(sys_get_temp_dir().'/'.$filename, 'w');
    fwrite($fd, $st);
    @fclose($fd);

    curl_close($ch);

    if(file_exists(sys_get_temp_dir().'/'.$filename)) return sys_get_temp_dir().'/'.$filename;
    else return false;
}

/**
 * Парсит текстовую строку свойств, представленных в товаре
 * @param $source
 */
function ParseTextProperties(&$source, &$result)
{
    if(!empty($source))
    {
        $arFeatures = explode("№", $source);

        foreach($arFeatures as $feature_str)
        {
            $feature_str = trim($feature_str);

            $arFeatureDetails = explode('%', $feature_str);

            $arFeatureDetails[0] = trim($arFeatureDetails[0]);

            // убираем в конце названия ":"
            $arFeatureDetails[0] = preg_replace("/:$/", "", $arFeatureDetails[0]);

            $arFeatureDetails[1] = trim($arFeatureDetails[1]);

            if(!empty($arFeatureDetails[0]) && !empty($arFeatureDetails[1]))
            {
                $result[] = array('NAME' => $arFeatureDetails[0], 'VALUE' => $arFeatureDetails[1] );
            }
        }
    }
}

/**
 * Получает массив кодов свойств товара, которые требуется отобразить в данном разделе каталога
 * @param $section_id
 */
function GetSectionPropertyCodes($section_id)
{
    $section_id = intval($section_id);
    if($section_id <= 0) return;

    CModule::IncludeModule('iblock');

    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'IBLOCK_ID' => FILTER_PROPERTIES_IBLOCK,
            'ACTIVE' => 'Y',
            'PROPERTY_SHOW_IN_BLOCK_VALUE' => 'Y',
            'PROPERTY_SECTIONS_CODE' => $section_id
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'PROPERTY_PROPERTY_CODE', 'PROPERTY_SHOW_IN_BLOCK', 'PROPERTY_SECTIONS_CODE')
    );

    $show_properties = array();

    while($arRes = $res->GetNext(true,false))
    {
        $show_properties[] = $arRes['PROPERTY_PROPERTY_CODE_VALUE'];
    }

    return $show_properties;

}

function GetMinOrderForSection($section_id, $iblock_id)
{
    $section_id = intval($section_id);
    if($section_id <= 0) return 1;

    CModule::IncludeModule('iblock');

    $resSection = CIBlockSection::GetList(
        array("SORT" => "ASC"),
        array("ID" => $section_id, 'IBLOCK_ID' => $iblock_id),
        false,
        array('UF_MIN_ORDER')
    );

    if( $arSection = $resSection->Fetch() )
    {
        $min_order = intval($arSection['UF_MIN_ORDER']);
        if($min_order > 0) return $min_order;
        return GetMinOrderForSection($arSection['IBLOCK_SECTION_ID'], $iblock_id);
    }

    return 1;
}

// функция определяет, можем ли мы показывать пользователю ссылку на счет для оплаты по безналу
function paymentAvailability($order_id)
{
    if(defined("DEV")) $p_id = 41;
    else $p_id = 43;
    // order 43
    $rsPropVals = CSaleOrderPropsValue::GetList(
        array("SORT" => "ASC"),
        array("ORDER_ID" => $order_id, "ORDER_PROPS_ID" => $p_id)
    );

    if($arPropVal = $rsPropVals->GetNext())
    {
        if($arPropVal['VALUE'] == 'Y')
            return false;
        else
            return true;
    }
    else
        return true;
}

/*
 *  Входит ли текущий пользователь в группу
 *
 *  @param $group_id идентификатор группы
 *  @return bool
 */
function InGroup($group_id) {
    global $USER;
    global $USER_GROUPS;
    
    if(!isset($USER_GROUPS) || !is_array($USER_GROUPS) || empty($USER_GROUPS)) {
		$USER_GROUPS = CUser::GetUserGroup($USER->GetID());
	}
    
    return in_array($group_id, $USER_GROUPS);
    
    /*
    if(!isset($IN_GROUP) || intval($IN_GROUP) < 0) {
		$IN_GROUP = CUser::GetUserGroup($USER->GetID());
	}	
	
	if($IN_GROUP == $group_id) {
		return true;
	}
	else {
		return false;
	}
	*/
	
	
    //$arGroups = CUser::GetUserGroup($USER->GetID());
    //return in_array($group_id,$arGroups);
}

function GetUserField ($entity_id, $value_id, $property_id)
{
    $arUF = $GLOBALS["USER_FIELD_MANAGER"]->GetUserFields ($entity_id, $value_id);
    return $arUF[$property_id]["VALUE"];
}

function SetUserField ($entity_id, $value_id, $uf_id, $uf_value)
{
    return $GLOBALS["USER_FIELD_MANAGER"]->Update ($entity_id, $value_id,
        Array ($uf_id => $uf_value));
}

/*
 *  Получение ID инфоблока по символьному коду
 *  @param $code символьный код
 *  @return IBLOCK_ID
 */
function GetIBlockIDByCode($code){

    if(CModule::IncludeModule('iblock')){
        $rs = CIBlock::GetList(
            Array(),
            Array(
                "CODE"=>$code,
                "CHECK_PERMISSIONS"=>"N"
            ), false
        );
        if($arIBlock = $rs->Fetch()){
            return $arIBlock["ID"];
        }
    }

    return 0;
}

/*
 * Получение картинки элемента
 */
function GetPicture($arElem)
{
    if($arElem['PREVIEW_PICTURE'] > 0)
    {
        $previewPic = ABResizeImageGet($arElem['PREVIEW_PICTURE'], array('width' => 115, 'height' => 100));
    }
    elseif($arElem['DETAIL_PICTURE'] > 0)
    {
        $previewPic = ABResizeImageGet($arElem['DETAIL_PICTURE'], array('width' => 115, 'height' => 100));
    }
    else
    {
        $previewPic = GetDefaultPicture();
    }
    return $previewPic;
}

//Сортировка массива по ключу Sort (для функции usort)
function SortElementsBySort($a, $b)
{
    if ($a["SORT"] == $b["SORT"]) {
        return 0;
    }
    return ($a["SORT"] < $b["SORT"]) ? -1 : 1;
}

/*
 * Выборка товаров, привязанных к разделу
 * @linkedIBlockCode - символьный код инфоблока в котором задана привязка
 * @sectID - ID раздела элемента
 * @blockCode - код блока (символьный код раздела инфоблока @linkedIBlock)
 * @arrayExistingElems - массив, в котором содержатся id уже выбранных элементов (связанных товаров с данным товаром)
 * @idList - id выбранных элементов, заполняется в result_modifier
 * @linkedElemsList - массив к которому будет добавляться результат работы функции (связанные товары + инфа)
 */
function GetLinkedToSectionGoods($linkedIBlockCode, $sectID, $blockCode, $arrayExistingElems, &$idList, &$linkedElemsList)
{
    //Инфоблок - "Привязка товаров к разделам для различных блоков"
    $linkedIBlock = GetIBlockIDByCode($linkedIBlockCode);

    //цепочка разделов до родительского
    $sectNavChain = array();
    $sectNavChain[] = $sectID;
    GetParentSectionsIDs($sectID, $sectNavChain);

    //Ищем товары привязанные к разделу
    if ($linkedIBlock && count($sectNavChain))
    {
        $goodsToSects = CIBlockElement :: GetList(
            array(),
            array(
                "ACTIVE" => "Y",
                "IBLOCK_ID" => $linkedIBlock,
                "PROPERTY_SECTIONS" => $sectNavChain,
                "SECTION_CODE" => $blockCode
            ),
            false,
            false,
            array("ID", "PROPERTY_GOODS")
        );

        $goodsToSectsIds = array();
        $goodsToSectsIds[] = -1;

        //Проверяем, содержатся ли элементы в ранее выбранных (привязка к элементу)
        while ($arGoodsToSects = $goodsToSects -> Fetch())
        {
            if (!in_array($arGoodsToSects["PROPERTY_GOODS_VALUE"], $arrayExistingElems))
                $goodsToSectsIds[] = $arGoodsToSects["PROPERTY_GOODS_VALUE"];
        }

        //Выборка инфы по найденным привязанным элементам_
        $goodsToSectsInf = CIBlockElement :: GetList(
            array('SORT' => 'ASC'),
            array(
                'ACTIVE' => 'Y',
                "ID" => $goodsToSectsIds
            ),
            false,
            false,
            array('ID', 'IBLOCK_ID', 'NAME', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'DETAIL_PAGE_URL', 'SORT')
        );

        //Заполняем массив связанных элементов
        while($arGoodsToSectsInf = $goodsToSectsInf->Fetch())
        {
            $idList[] = $arGoodsToSectsInf['ID'];

            $arGoodsToSectsInf['PREVIEW_PICTURE'] = GetPicture($arGoodsToSectsInf);

            $arGoodsToSectsInf['PRICE'] = CPrice::GetBasePrice($arGoodsToSectsInf['ID']);
            $arGoodsToSectsInf['CATALOG_INFO'] = CCatalogProduct::GetByID($arGoodsToSectsInf['ID']);

            $linkedElemsList[] = $arGoodsToSectsInf;
        }
        usort($linkedElemsList, "SortElementsBySort");
    }
}
