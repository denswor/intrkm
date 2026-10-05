<?
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.cookie.js');
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.form.min.js');



use Bitrix\Main\Loader;
use Bitrix\Sale;

if (
    isset($_POST['oneClickAction'])
    && $_POST['oneClickAction'] == 'sendOrder'
    && check_bitrix_sessid()
)
{
	$APPLICATION->RestartBuffer();
	
	$USER_PHONE = trim($_POST['USER_PHONE']);
	$USER_NAME = trim($_POST['USER_NAME']);
	$USER_EMAIL = trim($_POST['USER_EMAIL']);
	$BRANCH_ID = trim($_POST['BRANCH_ID']);
	$ELEMENT_ID = (int)$_POST['ELEMENT_ID'];
	$COUNT = (int)$_POST['COUNT'];

    if ($COUNT < 1) {
        $COUNT = 1;
    }

    $store_id = (int)$_POST['store_id'];

	$errors = array();
	if (empty($USER_NAME))
		$errors[] = 'Вы не указали свое имя';
	if (empty($USER_PHONE))
		$errors[] = 'Вы не указали контактный телефон';

    if (!preg_match('/\+7\s\(\d{3}\)\s\d{3}-\d{2}-\d{2}/i', $USER_PHONE))
        $errors[] = 'Вы не правильно указали контактный телефон. Проверьте его и попробуйте еще раз.';

	if (empty($BRANCH_ID))
		$errors[] = 'Вы не указали пункты выдачи';
	if ($ELEMENT_ID < 1)
		$errors[] = 'Ошибка заказа. Обновите страницу и попробуйте еще раз';
	
	if (sizeof($errors) > 0)
	{
		echo json_encode(array(
			'status' => 'error',
			'msg' => implode("\n", $errors),
		));
		die();
	}

    Loader::includeModule('catalog');
    Loader::includeModule('sale');
    Loader::includeModule('luxar.basket');

	// Добавляем товар в корзину
	Add2BasketByProductID($ELEMENT_ID, $COUNT);
	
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
			"DELAY" => "N",
			"PRODUCT_ID" => $ELEMENT_ID,
		),
		false,
		false,
		array("ID", "NAME", "CALLBACK_FUNC", "MODULE", "PRODUCT_ID", "QUANTITY", "DELAY", "CAN_BUY", "PRICE", "WEIGHT", "DETAIL_PAGE_URL", "NOTES", "CURRENCY", "VAT_RATE")
	);
	
	$totalPrice = 0;
	$totalCount = 0;
	
	while ($arItems = $dbBasketItems->GetNext())
	{
		if (strlen($arItems["CALLBACK_FUNC"]) > 0)
		{
			CSaleBasket::UpdatePrice($arItems["ID"], $arItems["CALLBACK_FUNC"], $arItems["MODULE"], $arItems["PRODUCT_ID"], $arItems["QUANTITY"]);
			$arItems = CSaleBasket::GetByID($arItems["ID"]);
		}

        if ($arItems['PRODUCT_ID'] == $ELEMENT_ID && $arItems['QUANTITY'] != $COUNT) {
            $arItems['QUANTITY'] = $COUNT;
            CSaleBasket::Update($arItems['ID'], ['QUANTITY' => $COUNT]);
        }

		$arItems['QUANTITY'] = round($arItems['QUANTITY']);
	
		$totalPrice += $arItems['PRICE'] * $arItems['QUANTITY'];
		$totalCount += $arItems['QUANTITY'];

        $item = \Luxar\Basket\Item::get($arItems["PRODUCT_ID"]);
        if ($store_id != 3) {
            $item['AMOUNT'][$store_id]+= $item['AMOUNT'][3];
        }

        if (
            $arItems['QUANTITY'] > $item['AMOUNT'][$store_id]
        ) {
            $errors[] = 'Вы не можете купить '.$arItems['NAME'].' более '.$item['AMOUNT'][$store_id].' шт.';
        }

		$arResult['BASKET'][] = $arItems;
	}

    if (sizeof($errors) > 0)
    {
        echo json_encode(array(
            'status' => 'error',
            'msg' => implode("\n", $errors),
        ));
        die();
    }

	// ==========================================================================
	$arPayment = CSalePaySystem::GetByID(1);
	
	$additionalEmailFields = array(
		'FIO' => $USER_NAME,
		'EMAIL' => $USER_EMAIL,
		'PHONE' => $USER_PHONE,
		'DELIVERY_TYPE' => '',
		'DELIVERY_ADDRESS' => $BRANCH_ID,
		'DELIVERY_TIME' => '',
		'DESCRIPTION' => '',
		'PRICE' => '',
		'PAYMENT' => $arPayment['NAME']
	); // доп поля для письма
	
	$arOrderFields = array(
		'LID' => SITE_ID,
		'PERSON_TYPE_ID' => 3,
		'PAYED' => 'N',
		'STATUS_ID' => 'N',
		'PRICE' => round($totalPrice),
		'CURRENCY' => 'RUB',
		'PAY_SYSTEM_ID' => 1,
		'DELIVERY_ID' => 5,
		'USER_DESCRIPTION' => '',
		'CITY' => '',
		'LOCATION_VALUE' => $BRANCH_ID,
		'ADDITIONAL_INFO' => 'Заказ в 1 клик',
		'COMMENTS' => '',
	);

	$additionalEmailFields['DESCRIPTION'] = 'Быстрый заказ. ';
	$additionalEmailFields['PRICE'] = round($arResult['TOTAL_PRICE']) . ' руб';

	if($USER->IsAuthorized())
	{
		$arOrderFields['USER_ID'] = $USER->GetID();
	}
	else
	{
		// создание пользователя для заказа
		$user = new CUser;

		$arUserFields = array(
			'ACTIVE' => 'Y',
			'GROUP_ID' => array(),
			'PERSONAL_PHONE' => $USER_PHONE,
			'NAME' => $USER_NAME,
			'PASSWORD' => randString(7)
		);

		$_POST['field_EMAIL'] = trim($_POST['field_EMAIL']);
		
		if($USER_EMAIL){
			$arUserFields['LOGIN'] = $USER_EMAIL;
			$arUserFields['EMAIL'] = $USER_EMAIL;	
		}
		else{
			$arUserFields['LOGIN'] = 'customer'.microtime(true);
			$arUserFields['EMAIL'] = $arUserFields['LOGIN'].'@customers.interkom-l.ru';	
		}
		
		$arOrderFields['USER_ID'] = $user->Add($arUserFields);

		if(intval($arOrderFields['USER_ID']) > 0)
		{
			// вызов события о регистрации
			$arEmailFields = array_merge(
				array('USER_ID' => $arOrderFields['USER_ID']),
				$arUserFields
			);

			CEvent::Send('NEW_USER_INFO', SITE_ID, $arEmailFields);
		}
		
		$_SESSION['QUICK_ORDER_USER_ID'] = $arOrderFields['USER_ID'];

		// а также записываем данные в переменные сессии, чтобы они были доступны при следующем входе
		/*$_SESSION['QUICK_ORDER']['FIELDS']['NAME'] = $_POST['field_NAME'];
		$_SESSION['QUICK_ORDER']['FIELDS']['EMAIL'] = $_POST['field_EMAIL'];
		$_SESSION['QUICK_ORDER']['FIELDS']['PHONE'] = $_POST['field_PHONE'];
		$_SESSION['QUICK_ORDER']['FIELDS']['ADDRESS'] = $_POST['field_ADDRESS'];*/
	}

	$order_id = CSaleOrder::Add($arOrderFields);
	
	if(!$order_id)
	{
		echo json_encode(array(
			'status' => 'error',
			'msg' => 'Ошибка оформления заказа',
		));
		die();
	}
	
	// Делаем товары в корзине отложенными, чтобы они не добавились в заказ
	$arDelayed = array();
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
			"DELAY" => "N",
			//"PRODUCT_ID" => (int)$_REQUEST['id'],
		),
		false,
		false,
		array("ID", 'PRODUCT_ID')
	);
	while ($row = $dbBasketItems->GetNext())
	{
		if ($row['PRODUCT_ID'] == $ELEMENT_ID)
			continue;
		
		$arDelayed[] = $row['ID'];
		CSaleBasket::Update($row['ID'], array('DELAY' => 'Y'));
	}
	
	CSaleBasket::OrderBasket($order_id, CSaleBasket::GetBasketUserID() );
	
	// Делаем товары не отложенными
	foreach($arDelayed as $iID)
		CSaleBasket::Update($iID, array('DELAY' => 'N'));


	Loader::includeModule('sale');

	// заполнение свойств заказа

	$order = Sale\Order::load($order_id);
	$propertyCollection = $order->getPropertyCollection();

	$prop = $propertyCollection->getItemByOrderPropertyId(68);
	if ($prop)
		$prop->setValue($USER_NAME);

	$prop = $propertyCollection->getItemByOrderPropertyId(69);
	if ($prop)
		$prop->setValue($USER_EMAIL);

	$prop = $propertyCollection->getItemByOrderPropertyId(70);
	if ($prop)
		$prop->setValue($USER_PHONE);

	$prop = $propertyCollection->getItemByOrderPropertyId(89);
	if ($prop)
		$prop->setValue($BRANCH_ID);

	$prop = $propertyCollection->getItemByOrderPropertyId(84);
	if ($prop && $BRANCH_ID) {
		/*CModule::IncludeModule('iblock');

		$arItem = CIBlockElement::GetByID($BRANCH_ID) ->Fetch();*/
		$prop->setValue($BRANCH_ID);
	}



	$order->save();


	/*if(!empty($USER_NAME)) CSaleOrderPropsValue::Add(array(
		'ORDER_ID' => $order_id,
		'ORDER_PROPS_ID' => 68,
		'NAME' => 'Контактное лицо',
		'VALUE' => $USER_NAME
	));
	
	if(!empty($USER_EMAIL)) CSaleOrderPropsValue::Add(array(
		'ORDER_ID' => $order_id,
		'ORDER_PROPS_ID' => 69,
		'NAME' => 'E-Mail',
		'VALUE' => $USER_EMAIL
	));

	if(!empty($USER_PHONE)) CSaleOrderPropsValue::Add(array(
		'ORDER_ID' => $order_id,
		'ORDER_PROPS_ID' => 70,
		'NAME' => 'Телефон',
		'VALUE' => $USER_PHONE
	));

	if(!empty($BRANCH_ID)) CSaleOrderPropsValue::Add(array(
		'ORDER_ID' => $order_id,
		'ORDER_PROPS_ID' => 83,
		'NAME' => 'Пункт выдачи',
		'VALUE' => $BRANCH_ID
	));

	if(!empty($BRANCH_ID)) CSaleOrderPropsValue::Add(array(
		'ORDER_ID' => $order_id,
		'ORDER_PROPS_ID' => 84,
		'NAME' => 'Адрес доставки',
		'VALUE' => $BRANCH_ID
	));*/

	$arResult['ORDER'] = CSaleOrder::GetByID($order_id);
	
 	function RenderEmailProductList(&$arBasket)
    {
        $strOrderList = '';

        foreach($arBasket as &$arItem)
        {
            if($arItem['PRODUCT_ID'] > 0)
            {
                $resProduct = CIBlockElement::GetList(
                    array('SORT' => 'ASC'),
                    array(
                        'ID' => $arItem['PRODUCT_ID'],
                    ),
                    false,
                    false,
                    array('ID', 'IBLOCK_ID', 'PROPERTY_ID', 'PROPERTY_ENROUTE_STATUS', 'CATALOG_QUANTITY')
                );

                if($arProduct = $resProduct->GetNext(true,false))
                {
                    if($arProduct['CATALOG_QUANTITY'] > 0)
                    {
                        $arProduct['STOCK_CODE'] = 0;
                    }
                    else
                    {
                        if($arProduct['PROPERTY_ENROUTE_STATUS_VALUE'] == '1')
                        {
                            $arProduct['STOCK_CODE'] = 1;
                        }
                        else
                        {
                            $arProduct['STOCK_CODE'] = 2;
                        }
                    }

                    $arItem['PRODUCT'] = $arProduct;

                }
            }
        }

        $header_shown = false;
        foreach($arBasket as &$arItem)
        {
            if($arItem['PRODUCT']['STOCK_CODE'] != 0) continue;

            if(!$header_shown)
            {
                $header_shown = true;
                $strOrderList .= "Товар на складе готов к отгрузке:\r\n";
            }

            $strOrderList .= "{$arItem['NAME']} (код {$arItem['PRODUCT']['PROPERTY_ID_VALUE']}) - {$arItem['QUANTITY']} шт. - ".CurrencyFormat($arItem['PRICE'], $arItem['CURRENCY'])."\r\n";
        }
        if($header_shown) $strOrderList .= "\r\n";

        $header_shown = false;
        foreach($arBasket as &$arItem)
        {
            if($arItem['PRODUCT']['STOCK_CODE'] != 1) continue;

            if(!$header_shown)
            {
                $header_shown = true;
                $strOrderList .= "В течение ближайших дней (1-5дн) товар поступит на склад:\r\n";
            }

            $strOrderList .= "{$arItem['NAME']} (код {$arItem['PRODUCT']['PROPERTY_ID_VALUE']}) - {$arItem['QUANTITY']} шт. - ".CurrencyFormat($arItem['PRICE'], $arItem['CURRENCY'])."\r\n";
        }
        if($header_shown) $strOrderList .= "\r\n";

        $header_shown = false;
        foreach($arBasket as &$arItem)
        {
            if($arItem['PRODUCT']['STOCK_CODE'] != 2) continue;

            if(!$header_shown)
            {
                $header_shown = true;
                $strOrderList .= "В течение 10 дней товар поступит на склад:\r\n";
            }

            $strOrderList .= "{$arItem['NAME']} (код {$arItem['PRODUCT']['PROPERTY_ID_VALUE']}) - {$arItem['QUANTITY']} шт. - ".CurrencyFormat($arItem['PRICE'], $arItem['CURRENCY'])."\r\n";
        }
        if($header_shown) $strOrderList .= "\r\n";

        return $strOrderList;

    }
	
	function RegisterWaitingProducts(&$arBasket, $order_id, $email = '')
    {
        global $DB;

        $order_id = intval($order_id);

        foreach($arBasket as &$arItem)
        {
            if($arItem['PRODUCT_ID'] > 0)
            {
                $resProduct = CIBlockElement::GetList(
                    array('SORT' => 'ASC'),
                    array(
                        'ID' => $arItem['PRODUCT_ID'],
                    ),
                    false,
                    false,
                    array('ID', 'IBLOCK_ID', 'NAME', 'PROPERTY_ID', 'CATALOG_QUANTITY')
                );

                if($arProduct = $resProduct->GetNext(true,false))
                {
                    if($arProduct['CATALOG_QUANTITY'] == 0)
                    {
                        $kod = mb_substr($arProduct['PROPERTY_ID_VALUE'], 0, 100);
                        $name = mb_substr($arProduct['NAME'], 0, 500);
                        $email = mb_substr($email, 0, 200);

                        $DB->Query("insert into waiting_products (`order_id`, `product_id`, `time`, `product_kod`, `product_name`, `quantity`, `email`) values (
                        $order_id,
                        '".$DB->ForSql($arItem['PRODUCT_ID'])."',
                        now(),
                        '".$DB->ForSql($kod)."',
                        '".$DB->ForSql($name)."',
                        '".$DB->ForSql($arItem['QUANTITY'])."',
                        '".$DB->ForSql($email)."'
                        )");
                    }
                }
            }
        }

    }
	
	// отсылаем письмо клиенту и менеджеру
	$strOrderList = RenderEmailProductList($arResult['BASKET']);

	$arFields = Array(
		"ORDER_ID" => $arResult["ORDER"]["ID"],
		"ORDER_DATE" => $arResult["ORDER"]["DATE_INSERT_FORMAT"],
		"ORDER_USER" => ( (strlen($arUserResult["PAYER_NAME"]) > 0) ? $arUserResult["PAYER_NAME"] : $USER->GetFullName() ),
		"PRICE" => CurrencyFormat($arResult['ORDER']['PRICE'], $arResult['ORDER']['CURRENCY']),
		"BCC" => COption::GetOptionString("sale", "order_email", "order@".$SERVER_NAME),
		"EMAIL" => $USER_EMAIL,
		"ORDER_LIST" => $strOrderList,
		"SALE_EMAIL" => COption::GetOptionString("sale", "order_email", "order@".$SERVER_NAME),
		"DELIVERY_PRICE" => '',
		'UNIQUE_CODE' => $order_id,
		'SHOP_POINT' => '',
	);

	$arFields = array_merge($arFields, $additionalEmailFields);

	CEvent::Send("SALE_NEW_CLICKORDER", SITE_ID, $arFields, "N");

	// регистрируем записи в таблице waiting_products
	RegisterWaitingProducts($arResult['BASKET'], $order_id);

		
	echo json_encode(array(
		'status' => 'ok',
		'order_id' => $order_id,
	));
	die();
}
?>