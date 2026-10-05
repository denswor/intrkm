<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

// если пользователь неавторизован, отправляем его на форму авторизации
if(!$USER->IsAuthorized())
{
	// создание пользователя для заказа
	$user = new CUser;

	$arUserFields = array(
		'ACTIVE' => 'Y',
		'GROUP_ID' => array(),
		'NAME' => '',
		'PASSWORD' => GetRandomWord(7)
	);

	$arUserFields['LOGIN'] = 'customer'.microtime(true);
	$arUserFields['EMAIL'] = $arUserFields['LOGIN'].'@customers.interkom-l.ru';
	
	$uid = $user->Add($arUserFields);
	$USER->Authorize($uid);

    //$this->IncludeComponentTemplate('auth');
    //return;
}

if (!function_exists('GetDeliveryFieldValue'))
{
	function GetDeliveryFieldValue($field, &$USER)
	{
		// если значение в POST передано, оно становится приоритетным
		if(isset($_POST['field_'.$field['CODE']]))
		{
			return $_POST['field_'.$field['CODE']];
		}
		else
		{
			if( !empty( $_SESSION['DELIVERY']['FIELDS'][$field['CODE']] ) )
			{
				return $_SESSION['DELIVERY']['FIELDS'][$field['CODE']];
			}
			else
			{
				if(!empty($field['USER_FIELD']))
				{
					// запрос пользовательского поля
					$resUser = $USER->GetByID( $USER->GetID() );
					$arUser = $resUser->Fetch();
					return $arUser[$field['USER_FIELD']];
				}
			}
		}
	}
}
if (!function_exists('GetOrderInfo4Delivery'))
{
	function GetOrderInfo4Delivery()
	{
		// список товаров в корзине пользователя
		$dbBasketItems = CSaleBasket::GetList(
			array(
					"NAME" => "ASC",
					"ID" => "ASC"
				),
			array(
					"FUSER_ID" => CSaleBasket::GetBasketUserID(),
					"LID" => SITE_ID,
					"ORDER_ID" => "NULL",
					"CAN_BUY" => "Y",
					"DELAY" => "N"
				),
			false,
			false,
			array("ID", "NAME", "CALLBACK_FUNC", "MODULE", "PRODUCT_ID", "QUANTITY", "DELAY", "CAN_BUY", "PRICE", "WEIGHT", "DETAIL_PAGE_URL", "NOTES", "CURRENCY", "VAT_RATE")
		);
	
		$totalPrice = 0;
		$totalCount = 0;
		$totalWeight = 0;
	
		while ($arItems = $dbBasketItems->GetNext())
		{
			if (strlen($arItems["CALLBACK_FUNC"]) > 0)
			{
				CSaleBasket::UpdatePrice($arItems["ID"], $arItems["CALLBACK_FUNC"], $arItems["MODULE"], $arItems["PRODUCT_ID"], $arItems["QUANTITY"]);
				$arItems = CSaleBasket::GetByID($arItems["ID"]);
			}
	
			$arItems['QUANTITY'] = round($arItems['QUANTITY']);
	
			$totalPrice += $arItems['PRICE'] * $arItems['QUANTITY'];
			$totalCount += $arItems['QUANTITY'];
			$totalWeight += $arItems['QUANTITY'] * $arItems['WEIGHT'];
		}
	
		$arResult['PRICE'] = $totalPrice;
		$arResult['QUANTITY'] = $totalCount;
		$arResult['WEIGHT'] = $totalWeight;
	
		return $arResult;
	}
}

CModule::IncludeModule('sale');
$templateName = '';

// проверка количества товаров в корзине
$dbBasketItems = CSaleBasket::GetList(
    array(
        "NAME" => "ASC",
        "ID" => "ASC"
    ),
    array(
        "FUSER_ID" => CSaleBasket::GetBasketUserID(),
        "LID" => SITE_ID,
        "ORDER_ID" => "NULL",
        "CAN_BUY" => "Y",
        "DELAY" => "N"
    )
);

if(!$dbBasketItems->Fetch())
{
    $this->IncludeComponentTemplate('go2basket');
    return;
}


if( intval($_POST['delivery_method']) > 0)
{
    $_SESSION['DELIVERY']['ID'] = intval($_POST['delivery_method']);
}

//$_SESSION['USER_SHOP_ID'] = 97359;

$res = CIBlockElement::GetByID($_SESSION['USER_SHOP_ID']);

if($ar_res = $res->GetNext()) {
	
	if($ar_res['IBLOCK_SECTION_ID'] > 0) {
		
		$_SESSION['DELIVERY_POINT'] = true;
		
		
		$inf = CIBlockElement::GetProperty(SHOPS_IBLOCK, $_SESSION['USER_SHOP_ID'], array("sort" => "asc"), array("CODE" => "CITY"));
		
		if($city_id = $inf->GetNext()) {
			
			if($city_info = CIBlockElement::GetByID($city_id['VALUE'])) {
				if($city = $city_info->GetNext()) {
					$_SESSION['SHOP_INFO']['CITY_NAME'] = $city['NAME'];
					$_SESSION['SHOP_INFO']['CITY_ID'] = $city['ID'];
					
				}
				
			}
			//$_SESSION['SHOP_INFO']['LOCATION'] = $info['VALUE'];
		}
		
		if($_SESSION['SHOP_INFO']['CITY_ID'] > 0) {
			$res = CIBlockElement::GetProperty(SHOPS_IBLOCK, $_SESSION['USER_SHOP_ID'], array("sort" => "asc"), array("CODE" => "LOCATION"));
			
			if($location = $res->GetNext()) {
				$_SESSION['SHOP_INFO']['LOCATION'] = $location['VALUE'];
			}
		}
		
	}
	else {
		$_SESSION['DELIVERY_POINT'] = false;
	}
	
	$_SESSION['SHOP_INFO']['NAME'] = $ar_res['NAME'];
	
}



foreach($arParams['DELIVERY_SERVICES'] as $service)
{
    $arDeliveryService = CSaleDelivery::GetByID($service['ID']);
    $arDeliveryService['TYPE'] = $service['TYPE'];

    if($arDeliveryService['DESCRIPTION'] == 'INCLUDE_EXPRESS_DESCRIPTION')
    {
        ob_start();

        $APPLICATION->IncludeComponent(
            "bitrix:main.include",
            "",
            Array(
                "AREA_FILE_SHOW" => "file",
                "PATH" => "/include/express_description.php",
            )
        );

        $arDeliveryService['DESCRIPTION'] = ob_get_clean();
    }

    if( $_SESSION['DELIVERY']['ID'] ==  $service['ID'] )
    {
        $templateName = $service['TYPE'];
        $arDeliveryService['SELECTED'] = true;
    }
    
    if(($_SESSION['DELIVERY_POINT'] == true && $arDeliveryService['ID'] == '2') || $_SESSION['DELIVERY_POINT'] == false) {
		$arResult['SERVICES'][] = $arDeliveryService;
	}
}

// ========================================
// ЭКСПРЕСС ДОСТАВКА
// ========================================

if($templateName == 'express')
{
    // подготовка полей данных
    foreach( $arParams['FIELDS'] as $field )
    {
        $field['VALUE'] = GetDeliveryFieldValue($field, $USER);
        $arResult['FIELDS'][$field['CODE']] = $field;
    }

    $arResult['FIELDS']['CITY']['VALUE'] = GetDeliveryFieldValue( array( 'CODE' => 'CITY', 'USER_FIELD' => 'PERSONAL_CITY' ), $USER );
    $arResult['FIELDS']['DELIVERYTIME']['VALUE'] = GetDeliveryFieldValue( array( 'CODE' => 'DELIVERYTIME', 'USER_FIELD' => '' ), $USER );

    $arResult['DELIVERYTIMES'] = $arParams['EXPRESS_DELIVERY_TIMES'];

    if( $_POST['check'] > 0 )
    {

        $_SESSION['DELIVERY']['OK'] = false; // сбрасываем флаг успешного заполнения полей доставки
        $hasErrors = false;

        // проверка пришедших данных с формы
        if(empty($arResult['FIELDS']['CITY']['VALUE']))
        {
            $arResult['FIELDS']['CITY']['ERROR'] = "Не заполнено поле &quot;Город&quot;";
            $hasErrors = true;
        }

        foreach($arParams['FIELDS'] as $field)
        {
            if($field['MANDATORY'])
            {
                if(empty($arResult['FIELDS'][$field['CODE']]['VALUE']))
                {
                    $arResult['FIELDS'][$field['CODE']]['ERROR'] = "Не заполнено поле &quot;{$field['NAME']}&quot;";
                    $hasErrors = true;
                    $arResult['POSITION'] = 'deliveryFieldsForm';
                }
            }
        }

        // если есть ошибки, то показываем форму с ошибкой
        if(!$hasErrors)
        {
            $arUserFields = array();

            // сохраняем данные
            $_SESSION['DELIVERY']['FIELDS']['CITY'] = $arResult['FIELDS']['CITY']['VALUE'];
            $arUserFields['PERSONAL_CITY'] = $arResult['FIELDS']['CITY']['VALUE'];

            $_SESSION['DELIVERY']['FIELDS']['DELIVERYTIME'] = $arResult['FIELDS']['DELIVERYTIME']['VALUE'];

            foreach( $arParams['FIELDS'] as $field )
            {
                $_SESSION['DELIVERY']['FIELDS'][$field['CODE']] = $arResult['FIELDS'][$field['CODE']]['VALUE'];
                if(!empty($field['USER_FIELD'])) $arUserFields[$field['USER_FIELD']] = $arResult['FIELDS'][$field['CODE']]['VALUE'];
            }

            $_SESSION['DELIVERY']['OK'] = true;

            // считаем сумму заказа, чтобы вычислить стоимость доставки
            $arOrderInfo = GetOrderInfo4Delivery();
            if( $arOrderInfo['PRICE'] >= 1000  )
            {
                $_SESSION['DELIVERY']['COST'] = 0;
            }
            else
            {
                $_SESSION['DELIVERY']['COST'] = 500;
            }

            // сохранение данных в профиль пользователя
            $edituser = new CUser;
            $edituser->Update( $USER->GetID(), $arUserFields );

            //наихитрейшим образом подключаем форму оплаты
            $_REQUEST['step'] = $_GET['step'] = $_POST['step'] = 4;
			unset($_POST['check']);

            $APPLICATION->RestartBuffer();

            $APPLICATION->IncludeComponent("ab:processing", ".default", array(
                "INIT" => false,
                "PATH_TO_AJAX" => "/order/ajax.php",
                "DELIVERY_SERVICES" => $arParams['DELIVERY_SERVICES'],
                "FIELDS" => $arParams['FIELDS'],
                "EXPRESS_DELIVERY_TIMES" => $arParams["EXPRESS_DELIVERY_TIMES"]
            	),
            	false
            );
			die();
        }

    }

    $arLocations = array();

    $resLocationList = CSaleDelivery::GetLocationList(array('DELIVERY_ID' => $_SESSION['DELIVERY']['ID']));

    while($arLocationList = $resLocationList->Fetch())
    {
        if($arLocationList['LOCATION_TYPE'] == 'G' )
        {
            $resLocationGroupList = CSaleLocationGroup::GetLocationList(array('LOCATION_GROUP_ID' => $arLocationList['LOCATION_ID'] ));
            while($arLocationGroupList = $resLocationGroupList->Fetch())
            {
                $arLocations[] = $arLocationGroupList['LOCATION_ID'];
            }
        }
        else
        {
            $arLocations[] = $arLocationList['LOCATION_ID'];
        }
    }

    if(!empty($arLocations))
    {
        $resLocations = CSaleLocation::GetList(
            array('SORT' => 'ASC', 'CITY_NAME_LANG' => 'ASC'),
            array(
                'ID' => $arLocations,
                'COUNTRY_LID' => LANGUAGE_ID,
                'CITY_LID' => LANGUAGE_ID
            )
        );

        while( $arLocation = $resLocations->Fetch() )
        {
            $arResult['LOCATIONS'][] = $arLocation;
        }
    }
}

// ========================================
// ДОСТАВКА ТРАНСПОРТНОЙ КОМПАНИЕЙ
// ========================================

else if($templateName == 'transport')
{
    // если пришел пост запрос с изменением города
    if(!empty($_POST['deliveryCity']))
    {
        // ищем город по базе
        $resLocations = CSaleLocation::GetList(
            array('SORT' => 'ASC', 'CITY_NAME_LANG' => 'ASC'),
            array(
                'COUNTRY_LID' => LANGUAGE_ID,
                'CITY_LID' => LANGUAGE_ID,
                'CITY_NAME' => $_POST['deliveryCity']
            )
        );

        if( $arLocation = $resLocations->Fetch() )
        {
            $_SESSION['DELIVERY']['LOCATION_TO'] = $arLocation['ID'];
            $_SESSION['DELIVERY']['LOCATION_TO_STR'] = $arLocation['CITY_NAME'];
        }
        else
        {
            $_SESSION['DELIVERY']['LOCATION_TO'] = 0;
            $_SESSION['DELIVERY']['LOCATION_TO_STR'] = '';
        }
    }

    // если предоставлены данные по местоположению пользователя, то делаем расчет стоимости доставки
    if($_SESSION['DELIVERY']['LOCATION_TO'] > 0)
    {
        $arResult['LOCATION_TO_STR'] = $_SESSION['DELIVERY']['LOCATION_TO_STR'];

        $arParams["LOCATION_FROM"] = intval($arParams["LOCATION_FROM"]);
        if ($arParams["LOCATION_FROM"] <= 0)
        {
        	$arParams["LOCATION_FROM"] = COption::GetOptionInt('sale', 'location');
        }

        // считаем параметры заказа, чтобы вычислить стоимость доставки
        $arOrderInfo = GetOrderInfo4Delivery();

        $handlers = ab_edost::edost_calc($arResult['LOCATION_TO_STR'], $arOrderInfo['WEIGHT']/1000, $err, $status );

        // если едост по какой то причине неосилел
        if(empty($handlers))
        {
            $handlers = ab_edost::get_predefined_data($arResult['LOCATION_TO_STR']);
        }

        $arResult['DELIVERY']['HANDLERS'] = $handlers;

        // замена данных в массиве $_SESSIOn
        $_SESSION['DELIVERY']['HANDLERS'] = $arResult['DELIVERY']['HANDLERS'];

        if( !empty($_POST['deliveryHandler'])) $_SESSION['DELIVERY']['HANDLER'] = $_POST['deliveryHandler'];

        if(!array_key_exists($_SESSION['DELIVERY']['HANDLER'], $_SESSION['DELIVERY']['HANDLERS']))
        {
            $_SESSION['DELIVERY']['HANDLER'] = '';
        }

        // подготовка полей данных
        foreach( $arParams['FIELDS'] as $field )
        {
            $field['VALUE'] = GetDeliveryFieldValue($field, $USER);
            $arResult['FIELDS'][$field['CODE']] = $field;
        }

        // если пришла заполненная форма с полями доставки
        if($_POST['check'] > 0)
        {
            $hasErrors = false;
            $_SESSION['DELIVERY']['OK'] = false; // сбрасываем флаг успешного заполнения полей доставки

            // если неизвестна компания
            if( empty($_SESSION['DELIVERY']['HANDLER']) )
            {
                $arResult['DELIVERY_ERROR'] = "Не указана служба доставки";
                $arResult['POSITION'] = 'deliveryFieldsForm';
                $hasErrors = true;
            }

            // проверка полей формы
            foreach($arParams['FIELDS'] as $field)
            {
                if($field['MANDATORY'])
                {
                    if(empty($arResult['FIELDS'][$field['CODE']]['VALUE']))
                    {
                        $arResult['FIELDS'][$field['CODE']]['ERROR'] = "Не заполнено поле &quot;{$field['NAME']}&quot;";
                        $arResult['POSITION'] = 'addressAndDeliveryDateID';
                        $hasErrors = true;
                    }
                }
            }

            // если нет ошибок, то сохраняем данные и переходим к оплате
            if(!$hasErrors)
            {
                $arUserFields = array();

                // сохраняем данные
                $arUserFields['PERSONAL_CITY'] = $arResult['FIELDS']['CITY']['VALUE'];

                foreach( $arParams['FIELDS'] as $field )
                {
                    $_SESSION['DELIVERY']['FIELDS'][$field['CODE']] = $arResult['FIELDS'][$field['CODE']]['VALUE'];
                    if(!empty($field['USER_FIELD'])) $arUserFields[$field['USER_FIELD']] = $arResult['FIELDS'][$field['CODE']]['VALUE'];
                }

                $_SESSION['DELIVERY']['OK'] = true;

                $_SESSION['DELIVERY']['COST'] = (double) $_SESSION['DELIVERY']['HANDLERS'][ $_SESSION['DELIVERY']['HANDLER'] ]['PRICE'] ;
                $_SESSION['DELIVERY']['COST_STR'] = $_SESSION['DELIVERY']['HANDLERS'][ $_SESSION['DELIVERY']['HANDLER'] ]['PRICE_STR'];

                // сохранение данных в профиль пользователя
                $edituser = new CUser;
                $edituser->Update( $USER->GetID(), $arUserFields );

                //наихитрейшим образом подключаем форму оплаты
                $_REQUEST['step'] = $_GET['step'] = $_POST['step'] = 4;
				unset($_POST['check']);

                $APPLICATION->RestartBuffer();

                $APPLICATION->IncludeComponent("ab:processing", ".default", array(
                    "INIT" => false,
                    "PATH_TO_AJAX" => "/order/ajax.php",
                    "DELIVERY_SERVICES" => $arParams['DELIVERY_SERVICES'],
                    "FIELDS" => $arParams['FIELDS'],
                    "EXPRESS_DELIVERY_TIMES" => $arParams["EXPRESS_DELIVERY_TIMES"]
                    ),
                    false
                );

                die(); 
            }
        }
    }
}


// ========================================
// САМОВЫВОЗ
// ========================================

else if( $templateName == 'self' )
{
    CModule::IncludeModule('iblock');

    $arCitiesID = array();
    $arShopsID = array();
	
	//if($_SESSION['DELIVERY_POINT'] == false) {
	
		$resCities = CIBlockElement::GetList(
			array('SORT' => 'ASC'),
			array(
				'ACTIVE' => 'Y',
				'IBLOCK_ID' => CITIES_IBLOCK
			),
			false,
			false,
			array('ID', 'IBLOCK_ID', 'NAME', 'PROPERTY_LATITUDE', 'PROPERTY_LONGITUDE')
		);
	
	

		while($arCity = $resCities->GetNext(true,false))
		{
			// выбор магазинов в городе
			$resShops = CIBlockElement::GetList(
				array('SORT' => 'ASC'),
				array(
					'ACTIVE' => 'Y',
					'IBLOCK_ID' => SHOPS_IBLOCK,
					'PROPERTY_CITY' => $arCity['ID'],
				//	'PROPERTY_DOSTAVKA_VALUE' => 'да',
				),
				false,
				false,
				array('ID', 'IBLOCK_ID', 'PREVIEW_TEXT', 'NAME', 'DETAIL_PAGE_URL', 'PROPERTY_ADDRESS', 'PROPERTY_WORKING_HOURS', 'PROPERTY_WORKING_HOURS_2', 'PROPERTY_LOCATION', //'PROPERTY_DOSTAVKA',
				)
			);

			while($arShop = $resShops->GetNext(true,false))
			{
				$ar = array();
				$ar[] = "г. {$arCity['NAME']}";
				if(!empty($arShop['PROPERTY_ADDRESS_VALUE'])) $ar[] = $arShop['PROPERTY_ADDRESS_VALUE'];
				if(!empty($arShop['PROPERTY_WORKING_HOURS_VALUE'])) $ar[] = $arShop['PROPERTY_WORKING_HOURS_VALUE'];
				if(!empty($arShop['PROPERTY_WORKING_HOURS_2_VALUE'])) $ar[] = $arShop['PROPERTY_WORKING_HOURS_2_VALUE'];

				$arShop['INFO'] = implode(', ', $ar);

				$arShop['INFO_BALOON'] = $arShop['INFO']."<br><a href='{$arShop['DETAIL_PAGE_URL']}' target='_blank'>Перейти на страницу магазина</a>";

				$arCity['SHOPS'][] = $arShop;
				$arShopsID[] = $arShop['ID'];
			}

			if(!empty($arCity['SHOPS']))
			{
				$arResult['CITIES'][] = $arCity;
				$arCitiesID[] = $arCity['ID'];
			}
		}
	//}
	/*
    else {
		$resShops = CIBlockElement::GetList(
			array('SORT' => 'ASC'),
			array(
				'ACTIVE' => 'Y',
				'IBLOCK_ID' => SHOPS_IBLOCK,
				'PROPERTY_CITY' => $_SESSION['SHOP_INFO']['CITY_ID']
			),
			false,
			false,
			array('ID', 'IBLOCK_ID', 'NAME', 'DESCRIPTION', 'DETAIL_PAGE_URL', 'PROPERTY_ADDRESS', 'PROPERTY_WORKING_HOURS', 'PROPERTY_WORKING_HOURS_2', 'PROPERTY_LOCATION')
		);

		while($arShop = $resShops->GetNext(true,false))
		{
			
			
			$ar = array();
			$ar[] = "г. {$arCity['NAME']}";
			if(!empty($arShop['PROPERTY_ADDRESS_VALUE'])) $ar[] = $arShop['PROPERTY_ADDRESS_VALUE'];
			if(!empty($arShop['PROPERTY_WORKING_HOURS_VALUE'])) $ar[] = $arShop['PROPERTY_WORKING_HOURS_VALUE'];
			if(!empty($arShop['PROPERTY_WORKING_HOURS_2_VALUE'])) $ar[] = $arShop['PROPERTY_WORKING_HOURS_2_VALUE'];

			$arShop['INFO'] = implode(', ', $ar);

			$arShop['INFO_BALOON'] = $arShop['INFO']."<br><a href='{$arShop['DETAIL_PAGE_URL']}' target='_blank'>Перейти на страницу магазина</a>";

			$arCity['SHOPS'][] = $arShop;
			$arShopsID[] = $arShop['ID'];
		}

		if(!empty($arCity['SHOPS']))
		{
			$arResult['CITIES'][] = $arCity;
			$arCitiesID[] = $arCity['ID'];
		}
		
	}
    */
    
    //echo '<pre>';
	//echo print_r($arResult, true);
	//echo '</pre>';

    if( intval($_POST['city']) > 0 )
    {
        if(in_array($_POST['city'], $arCitiesID))
        {
            $_SESSION['DELIVERY']['SELF_CITY'] = intval($_POST['city']);
            $_SESSION['DELIVERY']['SELF_SHOP'] = 0;
            $_SESSION['DELIVERY_POINT'] = false;
        }
    }

    if($_SESSION['DELIVERY']['SELF_CITY'] == 0 ) $_SESSION['DELIVERY']['SELF_CITY'] = DEFAULT_CITY;

    if( intval($_POST['shop']) > 0 )
    {
        if(in_array($_POST['shop'], $arShopsID)) $_SESSION['DELIVERY']['SELF_SHOP'] = intval($_POST['shop']);
    }

    // если пришла заполненная форма с полями доставки
    if($_POST['check'] > 0)
    {
        $hasErrors = false;
        $_SESSION['DELIVERY']['OK'] = false; // сбрасываем флаг успешного заполнения полей доставки

        if($_SESSION['DELIVERY']['SELF_SHOP'] == 0 && $_SESSION['DELIVERY_POINT'] == false)
        {
            $hasErrors = true;
            $arResult['DELIVERY_ERROR'] = "Выберите магазин для самовывоза";
        }

        // если нет ошибок, то сохраняем данные и переходим к оплате
        if(!$hasErrors)
        {
            $_SESSION['DELIVERY']['OK'] = true;
            $_SESSION['DELIVERY']['COST'] = 0 ;

            //наихитрейшим образом подключаем форму оплаты
            $_REQUEST['step'] = $_GET['step'] = $_POST['step'] = 4;
			unset($_POST['check']);

            $APPLICATION->RestartBuffer();

            $APPLICATION->IncludeComponent("ab:processing", ".default", array(
                "INIT" => false,
                "PATH_TO_AJAX" => "/order/ajax.php",
                "DELIVERY_SERVICES" => $arParams['DELIVERY_SERVICES'],
                "FIELDS" => $arParams['FIELDS'],
                "EXPRESS_DELIVERY_TIMES" => $arParams["EXPRESS_DELIVERY_TIMES"]
                ),
                false
            );
			die(); // нужно делать так!
        }
    }


}

$this->IncludeComponentTemplate($templateName);
