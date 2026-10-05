<?
//define('UG_OPT', 7);
use Bitrix\Main\EventManager,
    Bitrix\Main\Diag\Debug,
    Bitrix\Main\Context;

class ucenka {

	private static $cart = [];
	private static $cookieName = 'utsenka';

	public static function getData() {
		$data = \Bitrix\Main\Application::getInstance()->getContext()->getRequest()->getCookie(self::$cookieName);

		if (!empty($data)) {
			self::$cart = unserialize($data);
		}
		else {
			self::$cart = [];
		}

		return self::$cart;
	}

	private static function writeData() {
		$application = \Bitrix\Main\Application::getInstance();
		$context = $application->getContext();

		$cookie = new \Bitrix\Main\Web\Cookie(self::$cookieName, serialize(self::$cart), time() + 3600 * 24 * 12 * 365);
		$cookie->setDomain('.'.$_SERVER['HTTP_HOST']);
		$cookie->setSecure(true);
		$context->getResponse()->addCookie($cookie);
		$context->getResponse()->writeHeaders("");
	}

	public static function getCart() {
		return self::getData();
	}

	public static function getCartData() {

		$cart = self::getCart();

		$data = [
			'count' => 0,
			'sum' => 0,
		];

		foreach ($cart as $id => $count) {
			$data['count']+= $count;

			$prc = CPrice::GetList(
				array(),
				array(
					'PRODUCT_ID' => $id,
					'CATALOG_GROUP_ID' => 3,
				)
			)->Fetch();
			$arPrice = CCatalogProduct::GetOptimalPrice(
				$id,
				1, array(2), 'N',
				array($prc),
				SITE_ID
			);

			$data['sum']+= $arPrice['DISCOUNT_PRICE'] * $count;
		}

		return $data;
	}

	public static function add($id) {

		self::getData();

		if (!isset(self::$cart[$id])) {
			self::$cart[$id]++;
		}
		else {
			self::$cart[$id] = 1;
		}

		self::writeData();

		return true;
	}

	public static function delete($id) {

		self::getData();

		if (isset(self::$cart[$id])) {
			unset(self::$cart[$id]);
		}

		self::writeData();

		return true;
	}

	public static function update($data) {

		self::getData();
		self::$cart = [];

		foreach ($data as $k => $v) {
			self::$cart[$k] = $v;
		}

		self::writeData();

		return true;
	}

	public static function clear() {
		self::$cart = [];
		self::writeData();
	}
}


AddEventHandler("iblock", "OnAfterIBlockElementUpdate", "updateProductPromo");


function updateProductPromo($arFields) {

    if ($arFields['ID'] == 458352) {
        $logFilePath = $_SERVER["DOCUMENT_ROOT"].'/log_csv.txt'; // Путь к файлу лога
        file_put_contents($logFilePath, "Обработка начата: " . date("Y-m-d H:i:s") . "\n");

        // Сначала очищаем свойство PROPERTY_ELEMENT_CODE
        CIBlockElement::SetPropertyValuesEx($arFields['ID'], $arFields['IBLOCK_ID'], ['ELEMENT_CODE' => '']);

        $arElement = CIBlockElement::GetList([], ['ID' => $arFields['ID']], false, false, ['ID', 'PROPERTY_FILE'])->Fetch();

        $allProductCodes = []; // Массив для хранения всех кодов продуктов

        if ($arElement && $arElement['PROPERTY_FILE_VALUE']) {
            $fileId = $arElement['PROPERTY_FILE_VALUE'];
            $filePath = CFile::GetPath($fileId);

            if (file_exists($_SERVER["DOCUMENT_ROOT"].$filePath)) {
                if (($handle = fopen($_SERVER["DOCUMENT_ROOT"].$filePath, "r")) !== FALSE) {
                    while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
                        $productCode = trim($data[0]);
                        if (empty($productCode)) continue;

                        // Добавляем код продукта в массив
                        $allProductCodes[] = $productCode;

                        file_put_contents($logFilePath, "Обрабатывается строка для кода: $productCode\n", FILE_APPEND);

                        // Измененный запрос с использованием PROPERTY_ID
                        $elements = CIBlockElement::GetList([], ["IBLOCK_ID" => 33, "PROPERTY_ID" => $productCode], false, false, ['ID']);
                        if ($element = $elements->Fetch()) {
                            CIBlockElement::SetPropertyValuesEx($element['ID'], 33, ['PROMO' => 228004]);
                            file_put_contents($logFilePath, "Успешное обновление свойства PROMO для продукта с кодом: $productCode\n", FILE_APPEND);
                        } else {
                            file_put_contents($logFilePath, "Продукт с кодом $productCode не найден.\n", FILE_APPEND);
                        }
                    }
                    fclose($handle);

                    // Сохраняем все коды продуктов в свойство PROPERTY_ELEMENT_CODE
                    $productCodesString = implode(',', $allProductCodes); // Преобразовываем массив кодов в строку
                    CIBlockElement::SetPropertyValuesEx($arFields['ID'], $arFields['IBLOCK_ID'], ['ELEMENT_CODE' => $productCodesString]);

                } else {
                    file_put_contents($logFilePath, "Ошибка при открытии файла: $filePath\n", FILE_APPEND);
                }
            } else {
                file_put_contents($logFilePath, "Файл не найден: $filePath\n", FILE_APPEND);
            }
        }
      
        file_put_contents($logFilePath, "Обработка завершена.\n", FILE_APPEND);
    }
}
AddEventHandler('main', 'OnAdminTabControlBegin', 'CustomAdminScripts');

function CustomAdminScripts() {
    global $APPLICATION;

    // Проверка, что мы находимся на странице редактирования элемента инфоблока
    if ($APPLICATION->GetCurPage() == '/bitrix/admin/iblock_element_edit.php') {

        // Добавление скрипта
        $APPLICATION->AddHeadScript('/bitrix/templates/intercom2016/js/hide_file_property.js');
    }
}


AddEventHandler("iblock", "OnAfterIBlockElementUpdate", "updateProductSaleGroup");

function updateProductSaleGroup($arFields) {
    if ($arFields['ID'] == 458354) { // Проверка ID элемента
        $logFilePath = $_SERVER["DOCUMENT_ROOT"].'/log_csv_sale.txt';
        file_put_contents($logFilePath, "Обработка начата: " . date("Y-m-d H:i:s") . "\n");

        // Сначала очищаем свойство ELEMENT_CODE
        CIBlockElement::SetPropertyValuesEx($arFields['ID'], $arFields['IBLOCK_ID'], ['ELEMENT_CODE' => '']);

        $arElementProperties = CIBlockElement::GetProperty($arFields['IBLOCK_ID'], $arFields['ID'], ["sort" => "asc"], ["CODE" => "FILE_SALE"]);
        $allProductCodes = []; // Массив для хранения всех кодов продуктов

        if ($arProp = $arElementProperties->Fetch()) {
            if (!empty($arProp['VALUE'])) {
                $filePath = CFile::GetPath($arProp['VALUE']);
                if (file_exists($_SERVER["DOCUMENT_ROOT"].$filePath)) {
                    // Функция processFile изменена, чтобы принимать массив всех кодов продуктов
                    $allProductCodes = processFile($_SERVER["DOCUMENT_ROOT"].$filePath, $logFilePath, $arFields['ID'], $arFields['IBLOCK_ID']);

                    // Сохраняем все коды продуктов в свойство PROPERTY_ELEMENT_CODE
                    if (!empty($allProductCodes)) {
                        $productCodesString = implode(',', $allProductCodes); // Преобразовываем массив кодов в строку
                        CIBlockElement::SetPropertyValuesEx($arFields['ID'], $arFields['IBLOCK_ID'], ['ELEMENT_CODE' => $productCodesString]);
                        file_put_contents($logFilePath, "Свойство ELEMENT_CODE обновлено.\n", FILE_APPEND);
                    }
                } else {
                    file_put_contents($logFilePath, "Файл не найден: $filePath\n", FILE_APPEND);
                }
            }
        }

        file_put_contents($logFilePath, "Обработка завершена.\n", FILE_APPEND);
    }
}

function processFile($filePath, $logFilePath, $elementID, $iblockID) {
    $file = new SplFileObject($filePath);
    $file->setFlags(SplFileObject::READ_CSV);
    $file->setCsvControl(';');
    $allPropertyIDs = []; // Массив для хранения всех обработанных PROPERTY_ID

    while (!$file->eof()) {
        $line = $file->fgetcsv();
        if ($line === false || count($line) < 2) continue; // Пропустить пустые строки

        $propertyId = trim($line[0]); // PROPERTY_ID из первого столбца
        if (empty($propertyId) || in_array($propertyId, $allPropertyIDs)) continue; // Пропустить уже обработанные PROPERTY_ID или пустые строки

        $allPropertyIDs[] = $propertyId; // Добавление PROPERTY_ID в массив для последующего сохранения

        $saleGroupValue = trim(end($line)); // SALE_GROUP из последнего столбца
        $saleGroupId = getSaleGroupPropertyValueId($saleGroupValue);
        if (!$saleGroupId) {
            file_put_contents($logFilePath, "ID значения свойства SALE_GROUP не найдено для значения $saleGroupValue.\n", FILE_APPEND);
            continue;
        }

        // Обновление свойства SALE_GROUP для элементов с данным PROPERTY_ID
        $elements = CIBlockElement::GetList([], ["IBLOCK_ID" => $iblockID, "PROPERTY_ID" => $propertyId], false, false, ['ID']);
        while ($element = $elements->Fetch()) {
            CIBlockElement::SetPropertyValuesEx($element['ID'], $iblockID, ["SALE_GROUP" => $saleGroupId]);
            file_put_contents($logFilePath, "Успешное обновление свойства SALE_GROUP для продукта с PROPERTY_ID: $propertyId\n", FILE_APPEND);
        }
    }

    // Сохраняем все PROPERTY_ID в свойство ELEMENT_CODE
    if (!empty($allPropertyIDs)) {
        $propertyIDsString = implode(',', $allPropertyIDs); // Преобразовываем массив PROPERTY_ID в строку
        CIBlockElement::SetPropertyValuesEx($elementID, $iblockID, ['ELEMENT_CODE' => $propertyIDsString]);
    }
}


function getSaleGroupPropertyValueId($saleGroupValue) {
    $saleGroupValuesMapping = [
        "5" => 227999,
        "10" => 228000,
        "15" => 228001,
        "20" => 228002,
        "25" => 228003,
    ];

    return $saleGroupValuesMapping[$saleGroupValue] ?? false;
}


function updateProductPromoProperty($productCode, $logFilePath) {
    $elements = CIBlockElement::GetList([], ["IBLOCK_ID" => 33, "CODE" => $productCode], false, false, ['ID', 'IBLOCK_ID']);
    while ($element = $elements->Fetch()) {
        CIBlockElement::SetPropertyValuesEx($element['ID'], $element['IBLOCK_ID'], ['PROMO' => 228004]);

        // Логирование успешного обновления
        file_put_contents($logFilePath, "Успешное обновление свойства PROMO для продукта с кодом: $productCode\n", FILE_APPEND);
    }

    // Если нет элементов для обновления, логируем это
    if ($elements->SelectedRowsCount() == 0) {
        file_put_contents($logFilePath, "Продукт с кодом $productCode не найден для обновления.\n", FILE_APPEND);
    }
}


AddEventHandler("iblock", "OnAfterIBlockElementAdd", 'setSale');
AddEventHandler("iblock", "OnAfterIBlockElementUpdate", 'setSale');

function setSale($arFields) {

	if ($arFields['IBLOCK_ID'] == 33) {
		$arItem = CIBlockElement::GetList(
			[],
			['ID' => $arFields['ID']],
			false, false,
			['ID', 'IBLOCK_ID', 'PROPERTY_IS_DISCOUNT', 'PROPERTY_SALE']
		)->Fetch();
		if (!empty($arItem['PROPERTY_IS_DISCOUNT_VALUE']) && empty($arItem['PROPERTY_SALE_VALUE'])) {
			CIBlockElement::SetPropertyValuesEx($arItem['ID'], $arItem['IBLOCK_ID'], ['SALE' => 226298]);
			CIBlockElement::UpdateSearch($arFields['ID']);
		}
		else if (empty($arItem['PROPERTY_IS_DISCOUNT_VALUE']) && !empty($arItem['PROPERTY_SALE_VALUE'])) {
			CIBlockElement::SetPropertyValuesEx($arItem['ID'], $arItem['IBLOCK_ID'], ['SALE' => false]);
			CIBlockElement::UpdateSearch($arFields['ID']);
		}
	}


}


function getPromoList() {


    $result = [];


    $iblockId = 105;

    $promoIterator = CIBlockElement::GetList(
        ['PROPERTY_PRICE' => 'ASC,nulls'],
        ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'],
        false,
        false,
        [
            'ID', 'IBLOCK_ID', 'NAME', 'CODE', "DETAIL_PAGE_URL",
            'PROPERTY_ELEMENT_CODE', 'PROPERTY_BANNER', 'PROPERTY_BANNER_CART', 'PROPERTY_SRC',
            'PROPERTY_PRICE'
        ]
    );

    while ($promo = $promoIterator->GetNext()) {
        $promo['ELEMENT_CODES'] = explode(',', $promo['PROPERTY_ELEMENT_CODE_VALUE']);
        $promo['BANNER'] = CFile::GetPath($promo['PROPERTY_BANNER_VALUE']);
        $promo['BANNER_CART'] = CFile::GetPath($promo['PROPERTY_BANNER_CART_VALUE']);
        $promo['PRICE'] = $promo['PROPERTY_PRICE_VALUE'];
        $promo['SRC'] =  $promo['PROPERTY_SRC_VALUE'];

        foreach ($promo['ELEMENT_CODES'] as &$CODE) {
            $CODE = trim($CODE);
        }

        unset($promo['PROPERTY_ELEMENT_CODE_VALUE']);
        unset($promo['PROPERTY_BANNER_VALUE']);
        unset($promo['PROPERTY_BANNER_CART_VALUE']);

        $result[] = $promo;
    }



    return $result;
}





function doSetSale() {
	\Bitrix\Main\Loader::includeModule('iblock');
	$res = CIBlockElement::GetList(
		[],
		['IBLOCK_ID' => 33, '!PROPERTY_IS_DISCOUNT' => false],
		false, false,
		['ID', 'IBLOCK_ID']
	);
	while($arItem = $res->Fetch()) {
		//CIBlockElement::SetPropertyValuesEx($arItem['ID'], $arItem['IBLOCK_ID'], ['SALE' => 226298]);
		CIBlockElement::UpdateSearch($arItem['ID'], true);


		echo $arItem['ID']."\n";
	}

}


$eventManager = EventManager::getInstance();
$eventManager->addEventHandler('main', 'OnBeforeUserAdd', ['LuxarUserEx', 'OnBeforeUserAddHandler']);
$eventManager->addEventHandler('main', 'OnBeforeUserRegister', ['LuxarUserEx', 'OnBeforeUserRegisterHandler']);
$eventManager->addEventHandler('main', 'OnBeforeUserUpdate', ['LuxarUserEx', 'OnBeforeUserUpdateHandler']);


class LuxarUserEx
{

    public static function OnBeforeUserAddHandler( &$arFields )
    {
        \Bitrix\Main\Diag\Debug::writeToFile( $arFields, 'OnBeforeUserAddHandler', 'log.txt');

        return self::OnBeforeUserUpdateHandler( $arFields );

    }

    public static function OnBeforeUserRegisterHandler( &$arFields )
    {
        //\Bitrix\Main\Diag\Debug::writeToFile( $arFields, 'OnBeforeUserRegisterHandler', 'log.txt');
        return self::OnBeforeUserUpdateHandler( $arFields );

    }

    public static function OnBeforeUserUpdateHandler( &$arFields )
    {

        //\Bitrix\Main\Diag\Debug::writeToFile( $arFields, 'OnBeforeUserUpdateHandler', 'log.txt');

        if((SITE_ID == 'lm' || SITE_ID == 's2') && !\Bitrix\Main\Context::getCurrent()->getRequest()->isAdminSection() )
        {

            $arFields['LOGIN'] = $arFields['EMAIL'];

            \Bitrix\Main\Diag\Debug::writeToFile( $arFields, 'OnBeforeUserUpdateHandler notAdminSection', 'log.txt');

            return $arFields;

        }
    }

}

AddEventHandler("main", "OnBeforeUserRegister", "ITC_OnBeforeUserRegisterHandler");

function ITC_OnBeforeUserRegisterHandler(&$arFields) {
	if(isset($_POST['person_type'])) {
		if($_POST['person_type'] == 4) {
			if($arFields['UF_EQUAL_CORP']) {
				$arFields['PERSONAL_STATE'] = $arFields['UF_CORP_REGION'];
				$arFields['PERSONAL_CITY'] = $arFields['UF_CORP_CITY'];
				$arFields['PERSONAL_ZIP'] = $arFields['UF_CORP_ZIP'];
				$arFields['PERSONAL_STREET'] = $arFields['UF_CORP_STREET'];
			}
			$arFields['UF_CORP'] = 1;
			if(empty($arFields['UF_CORP_REGION'])) {
				$GLOBALS['APPLICATION']->ThrowException('Не заполнено поле "Регион"!'); 
			}
			if(empty($arFields['UF_CORP_CITY'])) {
				$GLOBALS['APPLICATION']->ThrowException('Не заполнено поле "Город"!'); 
			}
			if(empty($arFields['PERSONAL_STREET'])) {
				$GLOBALS['APPLICATION']->ThrowException('Не заполнено поле "Улица"!'); 
			}
			if(empty($arFields['UF_BUILDING'])) {
				$GLOBALS['APPLICATION']->ThrowException('Не заполнено поле "Дом/Корпус"!'); 
			}
			if(empty($arFields['UF_FLAT'])) {
				$GLOBALS['APPLICATION']->ThrowException('Не заполнено поле "Квартира/Офис"!'); 
			}
		} else {
			$arFields['UF_CORP'] = 0;
		}
	}


}

AddEventHandler("main", "OnAfterUserRegister", "ITC_OnAfterUserRegisterHandler");

function ITC_OnAfterUserRegisterHandler($arFields) {
	if(isset($_POST['person_type'])) {
		if($_POST['person_type'] == 4) {
			if($arFields['UF_EQUAL_CORP']) {
				$arFields['PERSONAL_STATE'] = $arFields['UF_CORP_REGION'];
				$arFields['PERSONAL_CITY'] = $arFields['UF_CORP_CITY'];
				$arFields['PERSONAL_ZIP'] = $arFields['UF_CORP_ZIP'];
				$arFields['PERSONAL_STREET'] = $arFields['UF_CORP_STREET'];
			}

			$profileFields = [
				"NAME" => $arFields['UF_CORP_NAME'],
				"USER_ID" => $arFields['USER_ID'],
				"PERSON_TYPE_ID" => 4,
			];

			$USER_PROPS_ID = CSaleOrderUserProps::Add($profileFields);
			if($USER_PROPS_ID){
				$ur_address = $arFields['UF_CORP_ZIP'] . ' ' . $arFields['UF_CORP_REGION'] . ', ' . $arFields['UF_CORP_CITY'] . ', ' . $arFields['UF_CORP_STREET'] . ' ' . $arFields['UF_BUILDING'] . ', ' . $arFields['UF_FLAT'];
				if($arFields['UF_EQUAL_CORP']) {
					$fact_address = $ur_address;
				} else {
					$fact_address = $arFields['PERSONAL_ZIP'] . ' ' . $arFields['PERSONAL_STATE'] . ', ' . $arFields['PERSONAL_CITY'] . ', ' . $arFields['PERSONAL_STREET'];
				}

				$arProps = [
					["USER_PROPS_ID" => $USER_PROPS_ID, "ORDER_PROPS_ID" => 96, "VALUE" => $fact_address],
					["USER_PROPS_ID" => $USER_PROPS_ID, "ORDER_PROPS_ID" => 97, "VALUE" => $ur_address],
					["USER_PROPS_ID" => $USER_PROPS_ID, "ORDER_PROPS_ID" => 92, "VALUE" => $arFields['PERSONAL_PHONE']],
					["USER_PROPS_ID" => $USER_PROPS_ID, "ORDER_PROPS_ID" => 95, "VALUE" => $arFields['UF_CORP_KPP']],
					["USER_PROPS_ID" => $USER_PROPS_ID, "ORDER_PROPS_ID" => 91, "VALUE" => $arFields['EMAIL']],
					["USER_PROPS_ID" => $USER_PROPS_ID, "ORDER_PROPS_ID" => 98, "VALUE" => $fact_address],
					["USER_PROPS_ID" => $USER_PROPS_ID, "ORDER_PROPS_ID" => 94, "VALUE" => $arFields['UF_CORP_INN']],
					["USER_PROPS_ID" => $USER_PROPS_ID, "ORDER_PROPS_ID" => 90, "VALUE" => $arFields['LAST_NAME'] . ' ' . $arFields['NAME'] . ' ' . $arFields['SECOND_NAME']],
					["USER_PROPS_ID" => $USER_PROPS_ID, "ORDER_PROPS_ID" => 93, "VALUE" => $arFields['UF_CORP_NAME']],
				];

				foreach ($arProps as $prop) CSaleOrderUserPropsValue::Add($prop);

			}
		} else {
			$arFields['UF_CORP'] = 0;
		}
	}
}


$eventManager->addEventHandler('catalog', 'Bitrix\Catalog\Model\Price::OnBeforeDelete', ['LuxarPriceEx', 'OnBeforeDelete']);
$eventManager->addEventHandler('catalog', 'Bitrix\Catalog\Model\Price::OnBeforeUpdate', ['LuxarPriceEx', 'OnBeforeUpdated7']);
$eventManager->addEventHandler('catalog', 'OnBeforePriceDelete', ['LuxarPriceEx', 'OnBeforePriceDelete']);

class LuxarPriceEx {

    // Отмена удаления цены DISCOUNT
    public static function OnBeforeDelete(\Bitrix\Main\Event $event)
    {
        $arParams = $event->getParameters();

        if (@$_REQUEST['mode']=='import' && $arParams['fields']['CATALOG_GROUP_ID'] == 34) {

            $event->addResult(
                new \Bitrix\Main\Entity\EventResult(
                    Bitrix\Main\EventResult::ERROR
                )
            );
            $result = new \Bitrix\Main\Entity\EventResult(
                \Bitrix\Main\EventResult::ERROR,
                new \Bitrix\Sale\ResultError('Не надо удалять цену, плиз', 'ANY_ERROR_CODE'),
                'sale'
            );

            return $result;
        }
    }

    public static function OnBeforeUpdated7(\Bitrix\Main\Event $event)
    {
        $arParams = $event->getParameters();


        if (@$_REQUEST['mode']=='import' && $arParams['fields']['CATALOG_GROUP_ID'] == 34) {
            Bitrix\Main\Loader::includeModule('sale');


            $event->addResult(
                new \Bitrix\Main\Entity\EventResult(
                    Bitrix\Main\EventResult::ERROR
                )
            );

            return new \Bitrix\Main\Entity\EventResult(

                \Bitrix\Main\EventResult::ERROR,

                \Bitrix\Sale\ResultError::create(new \Bitrix\Main\Error("Нельзя выполнить отгрузку", "MY_ERROR_CODE"))

            );
        }

        //if (@$_REQUEST['mode']=='import') {



       // }
    }

    public static function OnBeforePriceDelete($ID)
    {
        if (@$_REQUEST['mode']=='import' )
        {
            $arPrice = CPrice::GetByID($ID);
            if ($arPrice["CATALOG_GROUP_ID"] == 34){
                return false;
            }
        }
    }

}


function CorrectMinPrice(&$result) {

    /*global $USER;
    if (!$USER->IsAdmin())
        return true;*/

    /*	$cache = new CPHPCache();
        $cache_time = 36000;
        $cache_id = 'region_price_list';
        $cache_path = '/';
        if ($cache_time > 0 && $cache->InitCache($cache_time, $cache_id, $cache_path))
        {
            $data = $cache->GetVars();
        }
        if (!is_array($data))
        {
            CModule::IncludeModule("iblock");

            $data = array();
            $res = CIBlockElement::GetList(
                array('SORT' => 'ASC'),
                array(
                    'IBLOCK_ID' => 2,
                    'ACTIVE' => 'Y'
                ), false, false,
                array(
                    'ID', 'NAME', 'CODE', 'PROPERTY_PHONE'
                )
            );
            while($row = $res->GetNext()) {
                $data[$row['CODE']] = array(
                    'ID' => $row['ID'],
                    'NAME' => $row['NAME'],
                    'CODE' => $row['CODE'],
                    'PHONE' => html_entity_decode($row['PROPERTY_PHONE_VALUE']),
                );
            }

            if ($cache_time > 0)
            {
                $cache->StartDataCache($cache_time, $cache_id, $cache_path);
                $cache->EndDataCache($data);
            }
        }*/



    /*CModule::IncludeModule('iblock');
    $arPrice = array();
    $resPrice = CIBlockElement::GetProperty(
        2,
        $PRODUCT_ID,
        array(),
        array(
            'CODE' => 'REGION_PRICE',
            'EMPTY' => 'N',
        )
    );
    while($row = $resPrice->Fetch()) {
        $arPrice[$row['VALUE']] = $row['DESCRIPTION'];
    }

    if (!empty($arPrice[CITY])) {

        $result['DISCOUNT_VALUE_NOVAT'] = $arPrice[CITY];
        $result['DISCOUNT_VALUE_VAT'] = $arPrice[CITY];
        $result['ROUND_VALUE_VAT'] = $arPrice[CITY];
        $result['ROUND_VALUE_NOVAT'] = $arPrice[CITY];
        $result['UNROUND_DISCOUNT_VALUE'] = $arPrice[CITY];
        $result['DISCOUNT_VALUE'] = $arPrice[CITY];
        $result['DISCOUNT_DIFF'] = $result['VALUE'] - $arPrice[CITY];

        $result['PRINT_DISCOUNT_VALUE_NOVAT'] = number_format($arPrice[CITY], 0, '', ' ').' Р';
        $result['PRINT_DISCOUNT_VALUE_VAT'] = $result['PRINT_DISCOUNT_VALUE_NOVAT'];
        $result['PRINT_DISCOUNT_VALUE'] = $result['PRINT_DISCOUNT_VALUE_NOVAT'];

        $result['PRINT_DISCOUNT_DIFF'] = number_format($result['DISCOUNT_DIFF'], 0, '', ' ').' Р';

        $result['DISCOUNT_DIFF_PERCENT'] = ceil(($result['VALUE'] - $arPrice[CITY])*100/$result['VALUE']);
    }*/

    $result['DISCOUNT_VALUE'] = $result['PRICE'];
    $result['PRINT_DISCOUNT_VALUE'] = $result['PRINT_PRICE'];
    $result['PRINT_VALUE'] = $result['PRINT_BASE_PRICE'];
    $result['VALUE'] = $result['PRICE'];

    //$result['PRINT_PRICE'] = $result['PRINT_DISCOUNT_VALUE'];
    $result['DISCOUNT_DIFF_PERCENT'] = $result['PERCENT'];
}