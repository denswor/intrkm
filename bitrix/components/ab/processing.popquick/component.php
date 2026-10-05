<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

CModule::IncludeModule('catalog');
CModule::IncludeModule('sale');

$templateName = '';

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
		"PRODUCT_ID" => (int)$_REQUEST['id'],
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

    $arItems['QUANTITY'] = round($arItems['QUANTITY']);

    $totalPrice += $arItems['PRICE'] * $arItems['QUANTITY'];
    $totalCount += $arItems['QUANTITY'];

    $arResult['BASKET'][] = $arItems;
}


$arResult['TOTAL_PRICE'] = round($totalPrice);
$arResult['TOTAL_QUANTITY'] = $totalCount;

// ==========================================================================
$arPayment = CSalePaySystem::GetByID(1);

$additionalEmailFields = array(
    'FIO' => '',
    'EMAIL' => '',
    'PHONE' => '',
    'DELIVERY_TYPE' => '',
    'DELIVERY_ADDRESS' => '',
    'DELIVERY_TIME' => '',
    'DESCRIPTION' => '',
    'PRICE' => '',
    'PAYMENT' => $arPayment['NAME']
); // доп поля для письма

if($_POST['action'] == 'order' )
{
    // пришел запрос от пользука

    if(CSite::InGroup(unserialize(OPT_GROUPS))) {
        $comment = '#101#';
    }
    else {
        $comment = '';
    }

    if(!empty($_POST['field_PHONE']))
    {
        $arOrderFields = array(
            'LID' => SITE_ID,
            'PERSON_TYPE_ID' => 1,
            'PAYED' => 'N',
            'STATUS_ID' => 'N',
            'PRICE' => round($arResult['TOTAL_PRICE']),
            'CURRENCY' => 'RUB',
            'PAY_SYSTEM_ID' => 1,
            'DELIVERY_ID' => 2,
            'USER_DESCRIPTION' => $_POST['field_NOTE'],
            'CITY' => $_POST['field_ADDRESS_SEL'],
            'LOCATION_VALUE' => $_POST['field_CITY'],
            'ADDITIONAL_INFO' => 'Быстрый заказ',
            'COMMENTS' => $comment
        );

        $additionalEmailFields['FIO'] =  $_POST['field_NAME'];
        $additionalEmailFields['PHONE'] =  $_POST['field_PHONE'];
        $additionalEmailFields['DELIVERY_ADDRESS'] =  $_POST['field_ADDRESS_SEL'];
        $additionalEmailFields['DESCRIPTION'] = 'Быстрый заказ. ' . $_POST['field_NOTE'];
        $additionalEmailFields['PRICE'] = round($arResult['TOTAL_PRICE']) . ' руб';

        if( $USER->IsAuthorized() )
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
                'PERSONAL_PHONE' => $_POST['field_PHONE'],
                'NAME' => $_POST['field_NAME'],
                'PASSWORD' => GetRandomWord(7)
            );

            $_POST['field_EMAIL'] = trim($_POST['field_EMAIL']);
            if( (!empty($_POST['field_EMAIL'])) && (false !== filter_var($_POST['field_EMAIL'], FILTER_VALIDATE_EMAIL)))
            {
                // проверка на существование такого емейла в базе
                $resUser = CUser::GetList( ($by = 'id'), ($order = 'asc'), array( '=EMAIL' => $_POST['field_EMAIL'] ) );
                if($resUser->SelectedRowsCount() > 0)
                {
                    $arResult['FIELDS']['EMAIL']['ERROR'] = "Пользователь с таким e-mail уже зарегистрирован в базе. Вы можете либо сделать заказ, авторизовавшись под своим логином и паролем, либо не указывать сейчас e-mail";
                    SetFields($arResult, $templateName);
                    $this->IncludeComponentTemplate();
                    return;
                }

                // логин будет и емейлом
                $arUserFields['LOGIN'] = $_POST['field_EMAIL'];
                $arUserFields['EMAIL'] = $_POST['field_EMAIL'];

                $sendRegistrationEmail = true;
            }
            else
            {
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

            // а также записываем данные в переменные сессии, чтобы они были доступны при следующем входе
            $_SESSION['QUICK_ORDER']['FIELDS']['NAME'] = $_POST['field_NAME'];
            $_SESSION['QUICK_ORDER']['FIELDS']['EMAIL'] = $_POST['field_EMAIL'];
            $_SESSION['QUICK_ORDER']['FIELDS']['PHONE'] = $_POST['field_PHONE'];
            $_SESSION['QUICK_ORDER']['FIELDS']['ADDRESS'] = $_POST['field_ADDRESS'];
        }

        $additionalEmailFields['FIO'] = $_POST['field_NAME'];
        $additionalEmailFields['EMAIL'] = $_POST['field_EMAIL'];
        $additionalEmailFields['PHONE'] = $_POST['field_PHONE'];
        $additionalEmailFields['DELIVERY_ADDRESS'] = $_POST['field_ADDRESS'];

        if($order_id = CSaleOrder::Add($arOrderFields) )
        {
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
				if ($row['PRODUCT_ID'] == (int)$_REQUEST['id'])
					continue;
				
				$arDelayed[] = $row['ID'];
				CSaleBasket::Update($row['ID'], array('DELAY' => 'Y'));
			}
			
            CSaleBasket::OrderBasket($order_id, CSaleBasket::GetBasketUserID() );
			
			// Делаем товары не отложенными
			foreach($arDelayed as $iID)
			{
				CSaleBasket::Update($iID, array('DELAY' => 'N'));
			}
			
//------------------
            /*
            $db_vals = CSaleOrderPropsValue::GetList(
                array("SORT" => "ASC" ) ,
                array(
                    "ORDER_ID" => $order_id,
                    "ORDER_PROPS_ID" => 7
                )
            );
            if ($parVals = $db_vals->Fetch())
            {
                CSaleOrderPropsValue::Update($parVals['ID'], array("VALUE"=> '183 -- '.$_POST['field_ADDRESS'] ) );

// $arVals['ID'], это номер свойства для конкретного заказа, т.е. для каждого заказа свое.
            }
            */
//------------------

            // заполнение свойств заказа
            if(!empty($_POST['field_NAME'])) CSaleOrderPropsValue::Add(array(
                'ORDER_ID' => $order_id,
                'ORDER_PROPS_ID' => 1,
                'NAME' => 'Контактное лицо',
                'VALUE' => $_POST['field_NAME']
            ));

            if(!empty($_POST['field_EMAIL'])) CSaleOrderPropsValue::Add(array(
                'ORDER_ID' => $order_id,
                'ORDER_PROPS_ID' => 2,
                'NAME' => 'E-Mail',
                'VALUE' => $_POST['field_EMAIL']
            ));

            if(!empty($_POST['field_PHONE'])) CSaleOrderPropsValue::Add(array(
                'ORDER_ID' => $order_id,
                'ORDER_PROPS_ID' => 3,
                'NAME' => 'Телефон',
                'VALUE' => $_POST['field_PHONE']
            ));

            if(!empty($_POST['field_ADDRESS'])) CSaleOrderPropsValue::Add(array(
                'ORDER_ID' => $order_id,
                'ORDER_PROPS_ID' => 7,
                'NAME' => 'Адрес доставки',
                'VALUE' => $_POST['field_ADDRESS']
            ));

            if(!empty($_POST['field_ADDRESS_SEL'])) CSaleOrderPropsValue::Add(array(
                'ORDER_ID' => $order_id,
                'ORDER_PROPS_ID' => 7,
                'NAME' => 'Адрес доставки',
                'VALUE' => $_POST['field_ADDRESS_SEL']
            ));

            $_POST['field_USER_CITY'] = ( !empty($_POST['field_USER_CITY']) ) ? $_POST['field_USER_CITY'] : $_POST['field_HEAD_CITY'];

            if(!empty($_POST['field_USER_CITY'])) CSaleOrderPropsValue::Add(array(
                'ORDER_ID' => $order_id,
                'ORDER_PROPS_ID' => 7,
                'NAME' => 'Адрес доставки',
                'VALUE' => $_POST['field_USER_CITY']
            ));

            $shop_point = 'не указан';
            if( !empty($_POST['field_ADDRESS']) ) {
                $shop_point = $_POST['field_ADDRESS'];
            } elseif( !empty($_POST['field_ADDRESS_SEL']) ) {
                $shop_point = $_POST['field_ADDRESS_SEL'];
            } elseif( !empty($_POST['field_USER_CITY']) ) {
                $shop_point = $_POST['field_USER_CITY'];
            }

            AddProperty2Order('LOCATION', 161, $order_id, 1); // Челябинск

            //Уникальный код
            $unique_code = $_POST['unique_code'];
            AddProperty2Order('UNIQUE_CODE', $unique_code, $order_id, 1);

            //Использование online-консультанта
            if (isset($_POST['use_online_kons']) && ($_POST['use_online_kons'] == 'yes' || $_POST['use_online_kons'] == 'no'))
            {
                if ($_POST['use_online_kons'] == 'yes')
                    $use_online_kons = "Y";
                else if ($_POST['use_online_kons'] == 'no')
                    $use_online_kons = "N";
            }
            else
                $use_online_kons = false;

            if ($use_online_kons !== false)
                AddProperty2Order('USE_ONLINE_KONS', $use_online_kons, $order_id, 1);

            $arResult['ORDER'] = CSaleOrder::GetByID($order_id);

            // отсылаем письмо клиенту и менеджеру
            $strOrderList = product::RenderEmailProductList($arResult['BASKET']);

            $arFields = Array(
                "ORDER_ID" => $arResult["ORDER"]["ID"],
                "ORDER_DATE" => $arResult["ORDER"]["DATE_INSERT_FORMAT"],
                "ORDER_USER" => ( (strlen($arUserResult["PAYER_NAME"]) > 0) ? $arUserResult["PAYER_NAME"] : $USER->GetFullName() ),
                "PRICE" => CurrencyFormat($arResult['ORDER']['PRICE'], $arResult['ORDER']['CURRENCY']),
                "BCC" => COption::GetOptionString("sale", "order_email", "order@".$SERVER_NAME),
                "EMAIL" => $_POST['field_EMAIL'],
                "ORDER_LIST" => $strOrderList,
                "SALE_EMAIL" => COption::GetOptionString("sale", "order_email", "order@".$SERVER_NAME),
                "DELIVERY_PRICE" => $arResult["DELIVERY_PRICE"],
                'UNIQUE_CODE' => $_POST['unique_code'],
                'SHOP_POINT' => $shop_point,
            );

            $arFields = array_merge($arFields, $additionalEmailFields);

            $event = new CEvent;
            // $event->Send("SALE_NEW_ORDER", SITE_ID, $arFields, "N");
            $event->Send("SALE_NEW_CLICKORDER", SITE_ID, $arFields, "N");

            // регистрируем записи в таблице waiting_products
            product::RegisterWaitingProducts($arResult['BASKET'], $order_id, $_POST['field_EMAIL']);

            $templateName = 'success';
        }
        else
        {
            $templateName = 'error';
        }

    }
    else
    {
        $arResult['FIELDS']['PHONE']['ERROR'] = "Не указан контактный телефон. Введите телефонный номер и нажмите на нопку «Оформить заказ»";
        SetFields($arResult, $templateName);
    }

}
else
{
    SetFields($arResult, $templateName);
}

function SetFields(&$arResult, &$templateName)
{
    $arResult['FIELDS']['NAME']['VALUE'] = GetField('NAME', 'NAME');
    $arResult['FIELDS']['PHONE']['VALUE'] = GetField('PHONE', 'PERSONAL_PHONE');
    $arResult['FIELDS']['EMAIL']['VALUE'] = GetField('EMAIL', 'EMAIL');
    $arResult['FIELDS']['ADDRESS']['VALUE'] = GetField('ADDRESS');
    $arResult['FIELDS']['NOTE']['VALUE'] = GetField('NOTE');

    if(empty($arResult['BASKET']))
    {
        $templateName = 'basketempty';
    }
}

function GetField($field, $user_field = '')
{
    global $USER;

    $value = '';

    if(!empty($_POST['field_'.$field]))
    {
        return htmlspecialchars($_POST['field_'.$field]);
    }

    if(!empty($user_field) && $USER->IsAuthorized())
    {
        $resUser = $USER->GetById($USER->GetID());
        $arUser = $resUser->Fetch();

        //print "<pre>".print_r($arUser,1)."</pre>";
        //print $user_field;

        if(!empty($arUser[$user_field])) return htmlspecialchars($arUser[$user_field]);
    }

    if(!empty($_SESSION['QUICK_ORDER']['FIELDS'][$field]))
    {
        return htmlspecialchars($_SESSION['QUICK_ORDER']['FIELDS'][$field]);
    }
}

function AddProperty2Order($code, $value, $order_id, $person_type)
{
    if(empty($value)) return;
    if($arProp = GetOrderPropertyInfo($code, $person_type))
    {
        CSaleOrderPropsValue::Add(array(
            'ORDER_ID' => $order_id,
            'ORDER_PROPS_ID' => $arProp['ID'],
            'NAME' => $arProp['NAME'],
            'VALUE' => $value,
            'CODE' => $code
        ));
    }
}

function GetOrderPropertyInfo($code, $person_type)
{
    $resOrderProps = CSaleOrderProps::GetList(
        array('SORT' => 'ASC'),
        array('PERSON_TYPE_ID' => $person_type, 'CODE' => $code)
    );

    if($orOrderProp = $resOrderProps->Fetch())
    {
        return $orOrderProp;
    }

    return false;
}


$this->IncludeComponentTemplate($templateName);
