<?

/*Version 0.3 2011-04-25*/
AddEventHandler("iblock", "OnAfterIBlockElementUpdate", "BXIBlockAfterSave");
AddEventHandler("iblock", "OnAfterIBlockElementAdd", "BXIBlockAfterSave");
AddEventHandler("catalog", "OnPriceAdd", "BXIBlockAfterSave");
AddEventHandler("catalog", "OnPriceUpdate", "BXIBlockAfterSave");

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/geoip.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/functions.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/ab_cml.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/const.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/car.class.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/CIBlockElementAB.class.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/codeCreator.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/edost.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/basket_custom.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/product.class.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/opt.class.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/utilities.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/php_interface/include/on_order_email.php');

AddEventHandler("main", "OnAfterUserLogin", "OnAfterUserLogin");
function OnAfterUserLogin($arFields)
{
	if($arFields['USER_ID']>0)
    {
		if (InGroup(UG_OPT))
		{
			LocalRedirect("/opt/");
		}
	}
}

AddEventHandler("main", "OnBeforeUserLogout", "OnBeforeUserLogout");
function OnBeforeUserLogout($arFields)
{
	$_SESSION["SZD_BEFORE_LOGOUT_IS_OPT_USER"] = InGroup(UG_OPT);
}

AddEventHandler("main", "OnAfterUserLogout", "OnAfterUserLogout");
function OnAfterUserLogout($arFields)
{
	global $APPLICATION;
	$dir = $APPLICATION->GetCurPage(false);
	if($dir !== "/")
    {
		if ($_SESSION["SZD_BEFORE_LOGOUT_IS_OPT_USER"])
		{
			LocalRedirect("/");
		}
	}
	unset($_SESSION["SZD_BEFORE_LOGOUT_IS_OPT_USER"]);
}


AddEventHandler("sale", "OnOrderAdd", "OnOrderAddHandler");

function OnOrderAddHandler($ID, $arFields)
{

}

AddEventHandler("main", "OnBeforeProlog", "OnBeforePrologHandler2");
function OnBeforePrologHandler2()
{
    global $USER;
    // обрабатываем данные из формы
    if($_GET['select_city'] == "Y")
    {
        $city = intval($_POST['city']);

        if($city>0)
        {
            /*$city_name = trim($_POST['city_name']);
            // определяем ID города по имени
            CModule::IncludeModule('sale');
            $rsCity = CSaleLocation::GetList(
                false,
                array("LANGUAGE_ID" => "ru", "CITY_NAME" => $city_name)
            );

            if($arCity = $rsCity->GetNext())
            {*/
                if(intval($city) > 0)
                {
                    // определяем ближайший магазин
                    $shop_id = UserGeo::GetClosestShop($city);
                    $_SESSION['USER_CITY_ID'] = $city;

                    $user = new CUser;
                    $user->Update($USER->GetID(), array("UF_MY_CITY" => $city));

                    if(intval($shop_id) > 0)
                    {
                        $_SESSION['USER_SHOP_ID'] = $shop_id;
                        $GLOBALS['USER_SHOP_ID'] = $shop_id;
                        $user->Update($USER->GetID(), array("UF_MY_SHOP" => $shop_id));
                    }
                }
            //}
        }
    }

	if ($_SERVER["SERVER_NAME"] == "interkom-l.ru")
	{
		global $APPLICATION;
		$dir = $APPLICATION->GetCurPage(false);
		if($dir == "/")
		{
			if (InGroup(UG_OPT))
			{
				LocalRedirect("/opt/");
			}
		}
	}
}

function BXIBlockAfterSave($arg1, $arg2 = false)
{
$ELEMENT_ID = false;
	$IBLOCK_ID = false;
	$OFFERS_IBLOCK_ID = false;
	$OFFERS_PROPERTY_ID = false;

	//Check for catalog event
	if(is_array($arg2) && $arg2["PRODUCT_ID"] > 0)
	{
		//Get iblock element
		$rsPriceElement = CIBlockElement::GetList(
			array(),
			array(
				"ID" => $arg2["PRODUCT_ID"],
			),
			false,
			false,
			array("ID", "IBLOCK_ID")
		);
		if($arPriceElement = $rsPriceElement->Fetch())
		{
			$arCatalog = CCatalog::GetByID($arPriceElement["IBLOCK_ID"]);
			if(is_array($arCatalog))
			{
				//Check if it is offers iblock
				if($arCatalog["OFFERS"] == "Y")
				{
					//Find product element
					$rsElement = CIBlockElement::GetProperty(
						$arPriceElement["IBLOCK_ID"],
						$arPriceElement["ID"],
						"sort",
						"asc",
						array("ID" => $arCatalog["SKU_PROPERTY_ID"])
					);
					$arElement = $rsElement->Fetch();
					if($arElement && $arElement["VALUE"] > 0)
					{
						$ELEMENT_ID = $arElement["VALUE"];
						$IBLOCK_ID = $arCatalog["PRODUCT_IBLOCK_ID"];
						$OFFERS_IBLOCK_ID = $arCatalog["IBLOCK_ID"];
						$OFFERS_PROPERTY_ID = $arCatalog["SKU_PROPERTY_ID"];
					}
				}
				//or iblock wich has offers
				elseif($arCatalog["OFFERS_IBLOCK_ID"] > 0)
				{
					$ELEMENT_ID = $arPriceElement["ID"];
					$IBLOCK_ID = $arPriceElement["IBLOCK_ID"];
					$OFFERS_IBLOCK_ID = $arCatalog["OFFERS_IBLOCK_ID"];
					$OFFERS_PROPERTY_ID = $arCatalog["OFFERS_PROPERTY_ID"];
				}
				//or it's regular catalog
				else
				{
					$ELEMENT_ID = $arPriceElement["ID"];
					$IBLOCK_ID = $arPriceElement["IBLOCK_ID"];
					$OFFERS_IBLOCK_ID = false;
					$OFFERS_PROPERTY_ID = false;
				}
			}
		}
	}
	//Check for iblock event
	elseif(is_array($arg1) && $arg1["ID"] > 0 && $arg1["IBLOCK_ID"] > 0)
	{
		//Check if iblock has offers
		$arOffers = CIBlockPriceTools::GetOffersIBlock($arg1["IBLOCK_ID"]);
		if(is_array($arOffers))
		{
			$ELEMENT_ID = $arg1["ID"];
			$IBLOCK_ID = $arg1["IBLOCK_ID"];
			$OFFERS_IBLOCK_ID = $arOffers["OFFERS_IBLOCK_ID"];
			$OFFERS_PROPERTY_ID = $arOffers["OFFERS_PROPERTY_ID"];
		}
	}

	if($ELEMENT_ID)
	{
		static $arPropCache = array();
		if(!array_key_exists($IBLOCK_ID, $arPropCache))
		{
			//Check for MINIMAL_PRICE property
			$rsProperty = CIBlockProperty::GetByID("MINIMUM_PRICE", $IBLOCK_ID);
			$arProperty = $rsProperty->Fetch();
			if($arProperty)
				$arPropCache[$IBLOCK_ID] = $arProperty["ID"];
			else
				$arPropCache[$IBLOCK_ID] = false;
		}

		if($arPropCache[$IBLOCK_ID])
		{
			//Compose elements filter
			$arProductID = array($ELEMENT_ID);
			if($OFFERS_IBLOCK_ID)
			{
				$rsOffers = CIBlockElement::GetList(
					array(),
					array(
						"IBLOCK_ID" => $OFFERS_IBLOCK_ID,
						"PROPERTY_".$OFFERS_PROPERTY_ID => $ELEMENT_ID,
					),
					false,
					false,
					array("ID")
				);
				while($arOffer = $rsOffers->Fetch())
					$arProductID[] = $arOffer["ID"];
			}

			$minPrice = false;
			$maxPrice = false;
			//Get prices
			$rsPrices = CPrice::GetList(
				array(),
				array(
					"BASE" => "Y",
					"PRODUCT_ID" => $arProductID,
				)
			);
			while($arPrice = $rsPrices->Fetch())
			{
				$PRICE = $arPrice["PRICE"];

				if($minPrice === false || $minPrice > $PRICE)
					$minPrice = $PRICE;

				if($maxPrice === false || $maxPrice < $PRICE)
					$maxPrice = $PRICE;
			}

			//Save found minimal price into property
			if($minPrice !== false)
			{
				CIBlockElement::SetPropertyValuesEx(
					$ELEMENT_ID,
					$IBLOCK_ID,
					array(
						"MINIMUM_PRICE" => $minPrice,
						"MAXIMUM_PRICE" => $maxPrice,
					)
				);
			}
		}
	}
}

AddEventHandler("iblock", "OnBeforeIBlockElementAdd", "BXIBlockBeforeAdd");
AddEventHandler("iblock", "OnBeforeIBlockElementUpdate", "BXIBlockBeforeUpdate");
function BXIBlockBeforeAdd(&$arFields)
{
    if ($arFields["IBLOCK_ID"] == 43 && !empty($arFields['PROPERTY_VALUES'][414]['n0']['VALUE']))
    {
        $arFields["PREVIEW_PICTURE"] = CFile::MakeFileArray(wgetFile("http://i.ytimg.com/vi/".$arFields['PROPERTY_VALUES'][414]['n0']['VALUE']."/2.jpg", $arFields['PROPERTY_VALUES'][414]['n0']['VALUE'].".jpg"));
        //AddMessage2Log(print_r($arFields, 1));
    }

    // обрабатываем добавление элементов в ИБ Каталог, раздел Отстой
    if($arFields["IBLOCK_ID"] == 33)
    {
        AddMessage2Log(print_r($arFields, 1));
        // получаем ID родительской категории
        $parent_section_id = GetParentSectionID($arFields["IBLOCK_SECTION"][0]);
        AddMessage2Log(print_r($parent_section_id, 1));
        if($parent_section_id['XML_ID'] == '0d46fd2d-0303-11e2-a28d-0015174c8080')
        {
            //AddMessage2Log($arFields['NAME'].' - попытка добавления элемента в раздел Отстой');
            $arFields['ACTIVE'] = "N";
        }
    }
}

function BXIBlockBeforeUpdate(&$arFields)
{
    foreach($arFields['PROPERTY_VALUES'][414] as $val)
        $code = $val['VALUE'];

    if ($arFields["IBLOCK_ID"] == 43 && !empty($code))
        $arFields["PREVIEW_PICTURE"] = CFile::MakeFileArray(wgetFile("http://i.ytimg.com/vi/".$code."/2.jpg", $code.".jpg"));
    //AddMessage2Log(print_r($arFields, 1));

    if(!intval($arFields["IBLOCK_ID"]) > 0 && !empty($arFields["ID"]))
    {
        $rsEl  = CIBlockElement::GetByID($arFields["ID"]);
        if($arEl = $rsEl->GetNext())
        {
            $arFields["IBLOCK_ID"] = $arEl['IBLOCK_ID'];
            $arFields["IBLOCK_SECTION"][0] = $arEl['IBLOCK_SECTION_ID'];
        }
    }

    // обрабатываем добавление элементов в ИБ Каталог, раздел Отстой
    if($arFields["IBLOCK_ID"] == 33)
    {
        // получаем ID родительской категории
        $parent_section_id = GetParentSectionID($arFields["IBLOCK_SECTION"][0]);
        AddMessage2Log(print_r($parent_section_id, 1));
        if($parent_section_id['XML_ID'] == '0d46fd2d-0303-11e2-a28d-0015174c8080')
        {
            $arFields['ACTIVE'] = "N";
           // AddMessage2Log($arFields['NAME'].' - попытка редактирования элемента в разделе Отстой');
        }
    }
}

AddEventHandler("iblock", "OnBeforeIBlockSectionUpdate", "OnBeforeIBlockSectionUpdateHandler");

function OnBeforeIBlockSectionUpdateHandler(&$arFields)
{
    AddMessage2Log(print_r($arFields, 1));
    if(empty($arFields['XML_ID']) && $arFields['ID'] > 0)
    {
        $rsSection = CIBLockSection::GetByID($arFields['ID']);
        if($arSection = $rsSection->GetNext())
        {
            $arFields['XML_ID'] = $arSection['XNL_ID'];
        }
    }

    if($arFields['XML_ID'] == '0d46fd2d-0303-11e2-a28d-0015174c8080')
        $arFields['ACTIVE'] = 'N';
}


AddEventHandler("main", "OnEpilog", "OnEpilogHandler");
function OnEpilogHandler()
{
    if(defined('ERROR_404') && ERROR_404 == 'Y')
    {
        //LocalRedirect('/');
    }
}

function GetUrlByProductID($product_id)
{
    $product_id = intval($product_id);
    if($product_id > 0)
    {
        $rsEl = CIBlockElement::GetByID($product_id);
        if($arEl = $rsEl->GetNext())
        {
            if($arEl['IBLOCK_SECTION_ID'])
            $rsSection = CIBlockSection::GetByID($arEl['IBLOCK_SECTION_ID']);
            $arSection = $rsSection->GetNext();

            if(!empty($arSection['CODE']))
            {
                return "/catalog/".$arSection['CODE']."/".$arEl['CODE']."/";
            }
        }

    }
}
