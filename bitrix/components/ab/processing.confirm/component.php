<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

// если пользователь неавторизован, отправляем его на форму авторизации
if(!$USER->IsAuthorized())
{
    $this->IncludeComponentTemplate('auth');
    return;
}

// если пришли на форму раньше, чем заполнили доставку
if( !$_SESSION['DELIVERY']['OK'] )
{
    $this->IncludeComponentTemplate('go2delivery');
    return;
}

// если пришли на форму раньше, чем выбрали способ оплаты
if( !$_SESSION['PAYMENT']['OK'] )
{
    $this->IncludeComponentTemplate('go2payment');
    return;
}

CModule::IncludeModule('sale');
CModule::IncludeModule('iblock');
$templateName = '';

$additionalEmailFields = array(
    'FIO' => '',
    'EMAIL' => '',
    'PHONE' => '',
    'DELIVERY_TYPE' => '',
    'DELIVERY_ADDRESS' => '',
    'DELIVERY_TIME' => '',
    'DESCRIPTION' => '',
    'PRICE' => '',
); // доп поля для письма

$arUser = CUser::GetByID($USER->GetID())->Fetch();

$arUser['UF_CORP'] ? $person_type = 2 : $person_type = 1;

// ------------------------------------------------------------------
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

	$arResult['BASKET'][] = $arItems;
}

$arResult['TOTAL_PRICE'] = round($totalPrice);
$arResult['TOTAL_QUANTITY'] = $totalCount;
$arResult['TOTAL_WEIGHT'] = $totalWeight/1000;

// если товаров в корзине нет
if( $arResult['TOTAL_QUANTITY'] == 0 )
{
    $this->IncludeComponentTemplate('go2basket');
    return;
}

// ------------------------------------------------------------------

// свойства для показа

$arResult['DELIVERY_IS_FREE'] = false;

foreach($arParams['DELIVERY_SERVICES'] as $service)
{
    if($service['ID'] == $_SESSION['DELIVERY']['ID'])
    {
        if($service['TYPE'] == 'express')
        {
            if($arResult['TOTAL_PRICE'] > 500) $arResult['DELIVERY_IS_FREE'] = true;

            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Способ доставки','VALUE' => GetDeliveryName($_SESSION['DELIVERY']['ID']) );
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Город','VALUE' => $_SESSION['DELIVERY']['LOCATION_TO_STR']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Улица','VALUE' => $_SESSION['DELIVERY']['FIELDS']['STREET']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Строение','VALUE' => $_SESSION['DELIVERY']['FIELDS']['BUILDING']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Квартира','VALUE' => $_SESSION['DELIVERY']['FIELDS']['FLAT']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Этаж','VALUE' => $_SESSION['DELIVERY']['FIELDS']['LEVEL']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Подъезд','VALUE' => $_SESSION['DELIVERY']['FIELDS']['ENTRANCE']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Почтовый код','VALUE' => $_SESSION['DELIVERY']['FIELDS']['ZIP']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Дата доставки','VALUE' => $_SESSION['DELIVERY']['FIELDS']['DELIVERYDATE']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Удобное время доставки','VALUE' => $arParams['EXPRESS_DELIVERY_TIMES'][$_SESSION['DELIVERY']['FIELDS']['DELIVERYTIME']]);
        }
        else if($service['TYPE'] == 'self')
        {

            $arResult['DELIVERY_IS_FREE'] = true;

            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Способ доставки','VALUE' => GetDeliveryName($_SESSION['DELIVERY']['ID']) );

            $resCity = CIBlockElement::GetByID($_SESSION['DELIVERY']['SELF_CITY']);
            if($arCity = $resCity->Fetch())
            {
                $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Город','VALUE' => $arCity['NAME']);
            }

            $resShop = CIBlockElement::GetByID($_SESSION['DELIVERY']['SELF_SHOP']);
            if($arShop = $resShop->Fetch())
            {
                $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Магазин','VALUE' => $arShop['NAME']);
            }


        }
        else if($service['TYPE'] == 'transport')
        {
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Способ доставки','VALUE' => GetDeliveryName($_SESSION['DELIVERY']['ID']) );
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Компания','VALUE' => $_SESSION['DELIVERY']['HANDLERS'][$_SESSION['DELIVERY']['HANDLER']]['NAME']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Город','VALUE' => $_SESSION['DELIVERY']['LOCATION_TO_STR']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Улица','VALUE' => $_SESSION['DELIVERY']['FIELDS']['STREET']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Строение','VALUE' => $_SESSION['DELIVERY']['FIELDS']['BUILDING']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Квартира','VALUE' => $_SESSION['DELIVERY']['FIELDS']['FLAT']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Этаж','VALUE' => $_SESSION['DELIVERY']['FIELDS']['LEVEL']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Подъезд','VALUE' => $_SESSION['DELIVERY']['FIELDS']['ENTRANCE']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Почтовый код','VALUE' => $_SESSION['DELIVERY']['FIELDS']['ZIP']);
            $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Дата доставки','VALUE' => $_SESSION['DELIVERY']['FIELDS']['DELIVERYDATE']);


        }

        break;
    }
}

$arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Контактное лицо','VALUE' => $USER->GetFullName());

$arResult['PHONE_NEEDED'] = false;

if($person_type == 2)
{
    $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Контактный телефон','VALUE' => $arUser['UF_CORP_RESP_PHONE'] );
    $arResult['PHONE_NEEDED'] = empty($arUser['UF_CORP_RESP_PHONE']);
}
else
{
    $arResult['DISPLAY_FIELDS'][] = array('NAME' => 'Контактный телефон','VALUE' => $arUser['PERSONAL_PHONE'] );
    $arResult['PHONE_NEEDED'] = empty($arUser['PERSONAL_PHONE']);
}

$additionalEmailFields['PAYMENT'] = $arResult['PAYMENT_NAME'] = GetPaymentName($_SESSION['PAYMENT']['ID']);

// Обрабатываем безналичную оплату физ. и юр. лица
$arResult['PAYMENT_ADDITIONAL_INFO'] = '';
if ($_SESSION['PAYMENT']['ID'] == 6)
{
	$arResult['PAYMENT_ADDITIONAL_INFO'].= 'Название организации: <b>'.$arUser['UF_CORP_NAME'].'</b><br />';
	$arResult['PAYMENT_ADDITIONAL_INFO'].= 'ИНН: <b>'.$arUser['UF_CORP_INN'].'</b><br />';
	if (!empty($arUser['UF_CORP_KPP']))
		$arResult['PAYMENT_ADDITIONAL_INFO'].= 'КПП: <b>'.$arUser['UF_CORP_KPP'].'</b><br />';
	$arResult['PAYMENT_ADDITIONAL_INFO'].= 'Юридический адрес: <b>'.$arUser['UF_CORP_ADDRESS'].'</b><br />';
	$arResult['PAYMENT_ADDITIONAL_INFO'].= 'Фактический адрес: <b>'.$arUser['UF_CORP_POST_ADDRESS'].'</b><br />';
	$arResult['PAYMENT_ADDITIONAL_INFO'].= 'Контактный телефон: <b>'.$arUser['UF_CORP_RESP_PHONE'].'</b>';
}


// ------------------------------------------------------------------


if(($_POST['confirm'] > 0) || ($_SESSION['CONFIRM']['OK'] > 0))
{

    $arResult['ERRORS'] = array();

    // если пользователь должен был указать телефон
    if($arResult['PHONE_NEEDED'])
    {
        if(!empty($_POST['contact_phone']))
        {
            $arUser['UF_CORP_RESP_PHONE'] = $arUser['PERSONAL_PHONE'] = strip_tags($_POST['contact_phone']);
        }
        else
        {
            // ошибка
            $arResult['ERRORS'][] = "Укажите контактный телефон";
            $arResult['PHONE_ERROR'] = true;
        }
    }

    if(empty($arResult['ERRORS']))
    {
		if(CSite::InGroup(unserialize(OPT_GROUPS))) {
			$comment = '#101#';
		}
		else {
			$comment = '';
		}
		
        // создание заказа
        $arOrderFields = array(
            'LID' => SITE_ID,
            'PERSON_TYPE_ID' => $person_type,
            'PAYED' => 'N',
            'STATUS_ID' => 'N',
            'PRICE' => round($arResult['TOTAL_PRICE']),
            'CURRENCY' => 'RUB',
            'PAY_SYSTEM_ID' => $_SESSION['PAYMENT']['ID'],
            'DELIVERY_ID' => $_SESSION['DELIVERY']['ID'],
            'PRICE_DELIVERY' => doubleval($_SESSION['DELIVERY']['COST']),
            'USER_DESCRIPTION' => $_POST['field_NOTE'],
            'USER_ID' => $USER->GetID(),
            'COMMENTS' => $comment,
            'USER_DESCRIPTION' => $_SESSION['COMMENT_NOTE']
        );

        //изменить цену для заказа для оптовиков с учетом скидки
        if(InGroup(UG_OPT))
        {
            $discount = GetUserField("USER",CUSER::GetId(),"UF_DISCOUNT");
            if($discount)
            {
                $arOrderFields['PRICE'] = $arOrderFields['PRICE']-$arOrderFields['PRICE']*$discount/100;
            }
        }

        //$additionalEmailFields['DESCRIPTION'] = addslashes($_POST['field_NOTE']);
        $additionalEmailFields['PRICE'] = round($arResult['TOTAL_PRICE']) . ' руб';

        //Уникальный код
        $unique_code = $_POST['unique_code'];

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

        if($order_id = CSaleOrder::Add($arOrderFields) )
        {
            CSaleBasket::OrderBasket($order_id, CSaleBasket::GetBasketUserID() );

            if($person_type == 1)
            {
                // физлицо
                AddProperty2Order('FIO', $USER->GetFullName(), $order_id, $person_type);
                AddProperty2Order('EMAIL', $arUser['EMAIL'], $order_id, $person_type);
                AddProperty2Order('PHONE', $arUser['PERSONAL_PHONE'], $order_id, $person_type);
				
				if ($arOrderFields['PAY_SYSTEM_ID'] == 6)
				{
					AddProperty2Order('CORP_NAME', $arUser['UF_CORP_NAME'], $order_id, $person_type);
					AddProperty2Order('UR_ADDR', $arUser['UF_CORP_ADDRESS'], $order_id, $person_type);
					AddProperty2Order('FACT_ADDR', $arUser['UF_CORP_POST_ADDRESS'], $order_id, $person_type);
					AddProperty2Order('INN', $arUser['UF_CORP_INN'], $order_id, $person_type);
					AddProperty2Order('KPP', $arUser['UF_CORP_KPP'], $order_id, $person_type);
					AddProperty2Order('PHONE', $arUser['UF_CORP_RESP_PHONE'], $order_id, $person_type);
				}

                //Уникальный код
                AddProperty2Order('UNIQUE_CODE', $unique_code, $order_id, $person_type);

                if ($use_online_kons !== false)
                    AddProperty2Order('USE_ONLINE_KONS', $use_online_kons, $order_id, $person_type);

                $additionalEmailFields['FIO'] = $USER->GetFullName();
                $additionalEmailFields['EMAIL'] = $arUser['EMAIL'];
                $additionalEmailFields['PHONE'] = $arUser['PERSONAL_PHONE'];

            }
            elseif($person_type == 2)
            {
                // юрлицо
                AddProperty2Order('CORP_NAME', $arUser['UF_CORP_NAME'], $order_id, $person_type);
                AddProperty2Order('CORP_ADDRESS', $arUser['UF_CORP_ADDRESS'], $order_id, $person_type);
                AddProperty2Order('INN', $arUser['UF_CORP_INN'], $order_id, $person_type);
                AddProperty2Order('KPP', $arUser['UF_CORP_KPP'], $order_id, $person_type);
                AddProperty2Order('FIO', $USER->GetFullName(), $order_id, $person_type);
                AddProperty2Order('PHONE', $arUser['UF_CORP_RESP_PHONE'], $order_id, $person_type);

                //Уникальный код
                AddProperty2Order('UNIQUE_CODE_J', $unique_code, $order_id, $person_type);

                if ($use_online_kons !== false)
                    AddProperty2Order('USE_ONLINE_KONS_J', $use_online_kons, $order_id, $person_type);


                $additionalEmailFields['FIO'] = $arUser['UF_CORP_NAME'];
                $additionalEmailFields['EMAIL'] = $arUser['EMAIL'];
                $additionalEmailFields['PHONE'] = $arUser['UF_CORP_RESP_PHONE'];
            }

            if($arOrderFields['PAY_SYSTEM_ID'] == 6)
            {
                AddProperty2Order('NEED_CONFIRM', 'Y', $order_id, $person_type);
                // отправляем уведомление на емэйл мэнеджеру
                $arFields = array(
                    "EMAIL_TO" => COption::GetOptionString("sale", "order_email", "order@".$SERVER_NAME),
                    "ORDER_ID" => $order_id,
                );

                if(!InGroup(UG_OPT)) CEvent::Send("ORDER_NEED_CONFIRM", 's1', $arFields);
            }
            else {
                AddProperty2Order('NEED_CONFIRM', 'N', $order_id, $person_type);
            }

            // доставка

            AddProperty2Order('LOCATION', 161, $order_id, $person_type); // Челябинск

            foreach($arParams['DELIVERY_SERVICES'] as $service)
            {
                if($service['ID'] == $_SESSION['DELIVERY']['ID'])
                {
                    if($service['TYPE'] == 'express')
                    {
                        AddProperty2Order('CITY', $_SESSION['DELIVERY']['FIELDS']['DELIVERYDATE'], $order_id, $person_type);
                        AddProperty2Order('STREET', $_SESSION['DELIVERY']['FIELDS']['STREET'], $order_id, $person_type);
                        AddProperty2Order('BUILDING', $_SESSION['DELIVERY']['FIELDS']['BUILDING'], $order_id, $person_type);
                        AddProperty2Order('FLAT', $_SESSION['DELIVERY']['FIELDS']['FLAT'], $order_id, $person_type);
                        AddProperty2Order('LEVEL', $_SESSION['DELIVERY']['FIELDS']['LEVEL'], $order_id, $person_type);
                        AddProperty2Order('ENTRANCE', $_SESSION['DELIVERY']['FIELDS']['ENTRANCE'], $order_id, $person_type);
                        AddProperty2Order('ZIP', $_SESSION['DELIVERY']['FIELDS']['ZIP'], $order_id, $person_type);
                        AddProperty2Order('DELIVERYDATE', $_SESSION['DELIVERY']['FIELDS']['DELIVERYDATE'], $order_id, $person_type);
                        AddProperty2Order('DELIVERYTIME', $arParams['EXPRESS_DELIVERY_TIMES'][$_SESSION['DELIVERY']['FIELDS']['DELIVERYTIME']], $order_id, $person_type);

                        $additionalEmailFields['DELIVERY_TYPE'] = GetDeliveryName($_SESSION['DELIVERY']['ID']);

                        $additionalEmailFields['DELIVERY_ADDRESS'] = '';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['ZIP'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= $_SESSION['DELIVERY']['FIELDS']['ZIP'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['LOCATION_TO_STR'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'г. ' . $_SESSION['DELIVERY']['LOCATION_TO_STR'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['STREET'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'ул. ' . $_SESSION['DELIVERY']['FIELDS']['STREET'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['BUILDING'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'строение ' . $_SESSION['DELIVERY']['FIELDS']['BUILDING'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['FLAT'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'кв. ' . $_SESSION['DELIVERY']['FIELDS']['FLAT'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['LEVEL'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'этаж ' . $_SESSION['DELIVERY']['FIELDS']['LEVEL'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['ENTRANCE'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'подъезд ' . $_SESSION['DELIVERY']['FIELDS']['ENTRANCE'] . ', ';

                        $additionalEmailFields['DELIVERY_TIME'] = $arParams['EXPRESS_DELIVERY_TIMES'][$_SESSION['DELIVERY']['FIELDS']['DELIVERYTIME']];

                    }
                    else if($service['TYPE'] == 'self')
                    {

                        $additionalEmailFields['DELIVERY_ADDRESS'] = '';
                        $additionalEmailFields['DELIVERY_TYPE'] = GetDeliveryName($_SESSION['DELIVERY']['ID']);

                        $resCity = CIBlockElement::GetByID($_SESSION['DELIVERY']['SELF_CITY']);
                        if($arCity = $resCity->Fetch())
                        {
                            AddProperty2Order('CITY', $arCity['NAME'], $order_id, $person_type);
                            $additionalEmailFields['DELIVERY_ADDRESS'] .= 'г. ' . $arCity['NAME'].', ';
                        }

                        $resShop = CIBlockElement::GetByID($_SESSION['DELIVERY']['SELF_SHOP']);
                        if($arShop = $resShop->Fetch())
                        {
                            AddProperty2Order('ADDRESS', $arShop['NAME'], $order_id, $person_type);
                            $additionalEmailFields['DELIVERY_ADDRESS'] .=  $arShop['NAME'];
                        }

                    }
                    else if($service['TYPE'] == 'transport')
                    {
                        AddProperty2Order('CITY', $_SESSION['DELIVERY']['LOCATION_TO_STR'], $order_id, $person_type);
                        AddProperty2Order('DELIVERYSERVICE', $_SESSION['DELIVERY']['HANDLERS'][$_SESSION['DELIVERY']['HANDLER']]['NAME'], $order_id, $person_type);

                        AddProperty2Order('STREET', $_SESSION['DELIVERY']['FIELDS']['STREET'], $order_id, $person_type);
                        AddProperty2Order('BUILDING', $_SESSION['DELIVERY']['FIELDS']['BUILDING'], $order_id, $person_type);
                        AddProperty2Order('FLAT', $_SESSION['DELIVERY']['FIELDS']['FLAT'], $order_id, $person_type);
                        AddProperty2Order('LEVEL', $_SESSION['DELIVERY']['FIELDS']['LEVEL'], $order_id, $person_type);
                        AddProperty2Order('ENTRANCE', $_SESSION['DELIVERY']['FIELDS']['ENTRANCE'], $order_id, $person_type);
                        AddProperty2Order('ZIP', $_SESSION['DELIVERY']['FIELDS']['ZIP'], $order_id, $person_type);
                        AddProperty2Order('DELIVERYDATE', $_SESSION['DELIVERY']['FIELDS']['DELIVERYDATE'], $order_id, $person_type);

                        $additionalEmailFields['DELIVERY_TYPE'] = GetDeliveryName($_SESSION['DELIVERY']['ID']) . ', ' . $_SESSION['DELIVERY']['HANDLERS'][$_SESSION['DELIVERY']['HANDLER']]['NAME'];

                        $additionalEmailFields['DELIVERY_ADDRESS'] = '';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['ZIP'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= $_SESSION['DELIVERY']['FIELDS']['ZIP'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['LOCATION_TO_STR'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'г. ' . $_SESSION['DELIVERY']['LOCATION_TO_STR'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['STREET'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'ул. ' . $_SESSION['DELIVERY']['FIELDS']['STREET'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['BUILDING'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'строение ' . $_SESSION['DELIVERY']['FIELDS']['BUILDING'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['FLAT'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'кв. ' . $_SESSION['DELIVERY']['FIELDS']['FLAT'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['LEVEL'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'этаж ' . $_SESSION['DELIVERY']['FIELDS']['LEVEL'] . ', ';
                        if(!empty($_SESSION['DELIVERY']['FIELDS']['ENTRANCE'])) $additionalEmailFields['DELIVERY_ADDRESS'] .= 'подъезд ' . $_SESSION['DELIVERY']['FIELDS']['ENTRANCE'] . ', ';

                        $additionalEmailFields['DELIVERY_TIME'] = $_SESSION['DELIVERY']['FIELDS']['DELIVERYDATE'];

                    }

                    break;
                }
            }
            
			//error_log(print_r($arResult, true) . "\n", 3, $_SERVER['DOCUMENT_ROOT'] . '/post_log.txt');
            
            $arOrder = $arResult['ORDER'] = CSaleOrder::GetByID($order_id);

            // отсылаем письмо клиенту и менеджеру
            $strOrderList = product::RenderEmailProductList($arResult['BASKET']);

            $arFields = Array(
                "ORDER_ID" => $arResult["ORDER"]["ID"],
                "ORDER_DATE" => $arResult["ORDER"]["DATE_INSERT_FORMAT"],
                "ORDER_USER" => ( (strlen($arUserResult["PAYER_NAME"]) > 0) ? $arUserResult["PAYER_NAME"] : $USER->GetFullName() ),
                "PRICE" => CurrencyFormat($arResult['ORDER']['PRICE'], $arResult['ORDER']['CURRENCY']),
                "BCC" => COption::GetOptionString("sale", "order_email", "order@".$SERVER_NAME),
                "EMAIL" => $arUser['EMAIL'],
                "ORDER_LIST" => $strOrderList,
                "SALE_EMAIL" => COption::GetOptionString("sale", "order_email", "order@".$SERVER_NAME),
                "DELIVERY_PRICE" => $arResult["DELIVERY_PRICE"],
                'UNIQUE_CODE' => $_POST['unique_code'],
                'COMMENT_NOTE' => $_SESSION['COMMENT_NOTE']
            );

            $arFields = array_merge($arFields, $additionalEmailFields);            

            $event = new CEvent;
            if(!InGroup(UG_OPT)) $event->Send("SALE_NEW_ORDER", SITE_ID, $arFields, "N");
            
            

            //письмо с заказом для оптовых клиентов
            if(InGroup(UG_OPT) || CSite::InGroup(unserialize(OPT_GROUPS)))
            {
                //AddMessage2Log('BASKET: '.print_r($arResult['BASKET'],1));

                $arParams = array();

                $arBasket = array();
                foreach($arResult['BASKET'] as $arItem)
                {
                    $arBasket[] = array(
                        "PRODUCT_ID"=>$arItem["PRODUCT_ID"],
                        "NAME"=>$arItem["NAME"],
                        "QUANTITY"=>$arItem["QUANTITY"],
                        "PRICE"=>$arItem["PRICE"],
                        "PROPERTY_ID_VALUE"=>$arItem["PRODUCT"]["PROPERTY_ID_VALUE"]
                    );
                }

                $arParams["BASKET"] = $arBasket;
                $arParams["ORDER_ID"] = $arResult["ORDER"]["ID"];
                $arParams["ORDER_USER"] = ( (strlen($arUserResult["PAYER_NAME"]) > 0) ? $arUserResult["PAYER_NAME"] : $USER->GetFullName() );
                $arParams["SALE_EMAIL"] = COption::GetOptionString("sale", "order_email", "order@".$SERVER_NAME);
                $arParams["ORDER_DATE"] = $arResult["ORDER"]["DATE_INSERT_FORMAT"];

                Opt::SendNewOrder($arParams);
            }

            // регистрируем записи в таблице waiting_products
            product::RegisterWaitingProducts($arResult['BASKET'], $order_id, $arUser['EMAIL']);

            // сохраняем в профиль пользователя информацию о телефоне
            if($arResult['PHONE_NEEDED'])
            {
                $arUserFieldsToSave = array(
                    'PERSONAL_PHONE' => $arUser['PERSONAL_PHONE'],
                    'UF_CORP_RESP_PHONE' => $arUser['PERSONAL_PHONE']
                );

                $USER->Update($USER->GetID(), $arUserFieldsToSave);
            }


            //информация для платежной системы

            $arResult["ORDER_ID"] = $arResult['ORDER']['ID'];

            if (IntVal($_SESSION['PAYMENT']['ID']) > 0)
            {
                $dbPaySysAction = CSalePaySystemAction::GetList(
                        array(),
                        array(
                                "PAY_SYSTEM_ID" => $_SESSION['PAYMENT']['ID'],
                                "PERSON_TYPE_ID" => $person_type
                            ),
                        false,
                        false,
                        array("NAME", "ACTION_FILE", "NEW_WINDOW", "PARAMS", "ENCODING")
                    );
                if ($arPaySysAction = $dbPaySysAction->Fetch())
                {
                    $arPaySysAction["NAME"] = htmlspecialcharsEx($arPaySysAction["NAME"]);
                    if (strlen($arPaySysAction["ACTION_FILE"]) > 0)
                    {
                        if ($arPaySysAction["NEW_WINDOW"] != "Y")
                        {
                            CSalePaySystemAction::InitParamArrays($arOrder, $arOrder["ID"], $arPaySysAction["PARAMS"]);

                            $pathToAction = $_SERVER["DOCUMENT_ROOT"].$arPaySysAction["ACTION_FILE"];

                            $pathToAction = str_replace("\\", "/", $pathToAction);
                            while (substr($pathToAction, strlen($pathToAction) - 1, 1) == "/")
                                $pathToAction = substr($pathToAction, 0, strlen($pathToAction) - 1);

                            if (file_exists($pathToAction))
                            {
                                if (is_dir($pathToAction) && file_exists($pathToAction."/payment.php"))
                                    $pathToAction .= "/payment.php";

                                $arPaySysAction["PATH_TO_ACTION"] = $pathToAction;
                            }

                            if(strlen($arPaySysAction["ENCODING"]) > 0)
                            {
                                define("BX_SALE_ENCODING", $arPaySysAction["ENCODING"]);
                                AddEventHandler("main", "OnEndBufferContent", "ChangeEncoding");
                                function ChangeEncoding($content)
                                {
                                    global $APPLICATION;
                                    header("Content-Type: text/html; charset=".BX_SALE_ENCODING);
                                    $content = $APPLICATION->ConvertCharset($content, SITE_CHARSET, BX_SALE_ENCODING);
                                    $content = str_replace("charset=".SITE_CHARSET, "charset=".BX_SALE_ENCODING, $content);
                                }
                            }
                        }
                    }
                    $arResult["PAY_SYSTEM"] = $arPaySysAction;
                }
            }
            $arResult["ORDER"] = $arOrder;

            unset($_SESSION['DELIVERY']);
            unset($_SESSION['PAYMENT']);

            //Personal manager
            if($manager_id = GetUserField("USER", CUSER::GetId(),"UF_MANAGER"))
            {
                $rs = CIBlockElement::GetList(
                    false,
                    array(
                        "ID" => $manager_id,
                        "IBLOCK_CODE"=>'manager'
                    ),
                    false,
                    false,
                    array(
                        "ID",
                        "NAME",
                        "PROPERTY_PHONE",
                        "PROPERTY_PHONE_SIDEBAR",
                        "PROPERTY_EMAIL",
                        "PROPERTY_PHOTO",
                        "PROPERTY_ICQ",
                        "PROPERTY_SKYPE",
                        "PROPERTY_CELL_PHONE",
                        "PROPERTY_ADDIT_EMAIL")
                );
                if($ar = $rs -> Fetch())
                {
                    $arResult["MANAGER"] = $ar;
                }
            }


            $templateName = 'finish';
        }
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

function GetDeliveryName($id)
{
    $ar = CSaleDelivery::GetByID($id);
    return $ar['NAME'];
}

function GetPaymentName($id)
{
    $ar = CSalePaySystem::GetByID($id);
    return $ar['NAME'];
}



$this->IncludeComponentTemplate($templateName);
