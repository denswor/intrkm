<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
CModule::IncludeModule('catalog');
CModule::IncludeModule("sale");
CModule::IncludeModule("iblock");
/** @var CBitrixComponent $this */
/** @var array $arParams */
/** @var array $arResult */
/** @var string $componentPath */
/** @var string $componentName */
/** @var string $componentTemplate */
/** @global CDatabase $DB */
global $DB;
/** @global CUser $USER */
global $USER;
/** @global CMain $APPLICATION */
global $APPLICATION;
/** @global CIntranetToolbar $INTRANET_TOOLBAR */
global $INTRANET_TOOLBAR;

//получаем данные пользователя
$rsUser = CUser::GetList(($by="ID"), ($order="desc"), array("ID"=>$USER->GetID()),array("SELECT"=>array("UF_*")));
if ($arUser = $rsUser->Fetch()) 
{
	$arResult["USER"] = $arUser;
}

if(!$arParams["IBLOCK_ID"])
{
	$arParams["IBLOCK_ID"] = 33;
}
//выбираем рекомендуемые товары
$arSectIDS = array();
$arResult["RECOMMEND"] = array();
$arFilter = Array(
	"IBLOCK_ID"=>$arParams["IBLOCK_ID"], 
	"ACTIVE"=>"Y",
	"!PROPERTY_SHOW_RECOMMEND"=>false
	);
$res = CIBlockElement::GetList(Array("SORT"=>"ASC"), $arFilter, false, array("nTopCount" => 20), Array("IBLOCK_SECTION_ID", "NAME", "ID"));
while($ar_fields = $res->GetNext())
{
	$arSectIDS[] = $ar_fields["IBLOCK_SECTION_ID"];
	$arResult["RECOMMEND"][] = $ar_fields;
}

$arSectIDS = array_unique($arSectIDS);
//получаем названия разделов
$arFilter = array(
	"IBLOCK_ID" => $arParams["IBLOCK_ID"], 
	"ID" => $arSectIDS
	);
$rsSections = CIBlockSection::GetList(array('LEFT_MARGIN' => 'ASC'), $arFilter);
while ($arSection = $rsSections->Fetch())
{
	$arResult["SECTIONS"][$arSection["ID"]] = $arSection["NAME"];
}
//получаем плановые платежи
$arResult["BILLS"] = array();
$arFilter = Array(
	"IBLOCK_CODE"=>"plan_pay", 
	"ACTIVE"=>"Y",
	"PROPERTY_USER" => $USER->GetID(),
	);
$res = CIBlockElement::GetList(Array("SORT"=>"ASC"), $arFilter, Array("NAME", "ID", "ACTIVE_FROM", "PROPERTY_SUM", "PROPERTY_USER"));
while($ar_fields = $res->GetNext())
{
	$arResult["BILLS"][] = $ar_fields;
}

/* dnk start */
$arResult["IS_SHOW_ORDER_BLOCK"] = true;
if ($arParams["MAKE_ORDER"]!="Y")
{
	$dbBasketItems = array();
	$arFilterIDS = array();	
	$dbBasketItems = CSaleBasket::GetList(
		array(
			"NAME" => "ASC",
			"ID" => "ASC"
		),	
		array(
			"FUSER_ID" => CSaleBasket::GetBasketUserID(),
			"LID" => SITE_ID,
			"ORDER_ID" => "NULL"
		),
		false,
		false,
		array("ID", "PRODUCT_ID")
		);
	$arResult["IS_SHOW_ORDER_BLOCK"] = false;
	if ($arItems = $dbBasketItems->Fetch())
	{
		$arResult["IS_SHOW_ORDER_BLOCK"] = true;
	}
}
/* dnk end */

if($arParams["MAKE_ORDER"]=="Y")//оформляем заказ
{

	$arResult["PARAMS"] = $arParams["VALUES"];

	$dbBasketItems = array();
	$arFilterIDS = array();	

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

	$total_sum = 0;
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

		$total_sum += $arItems['PRICE'] * $arItems['QUANTITY'];
		$totalCount += $arItems['QUANTITY'];
		$totalWeight += $arItems['QUANTITY'] * $arItems['WEIGHT'];

		$arResult['BASKET'][] = $arItems;
	}
	$arFields = array(
		"LID" => SITE_ID,
		"PERSON_TYPE_ID" => 1,
		"PAYED" => "N",
		"CANCELED" => "N",
		"STATUS_ID" => "N",
		"USER_ID" => IntVal($USER->GetID()),
		"USER_DESCRIPTION" => "",
		"PRICE" => $total_sum,
		"CURRENCY" => "RUB",
		"USER_DESCRIPTION" => $arResult["PARAMS"]["ORDER_COMMENT"],
	);

	$ORDER_ID = CSaleOrder::Add($arFields);
	$ORDER_ID = IntVal($ORDER_ID);
	
	CSaleBasket::OrderBasket($ORDER_ID, $_SESSION["SALE_USER_ID"], SITE_ID);

	foreach ($arResult["PARAMS"] as $key => $param) {
		$arCodes[] = $key;
	}

	$dbProps = CSaleOrderProps::GetList(array(), array('CODE' => $arCodes));
	while ($arProp = $dbProps->Fetch()) {
		CSaleOrderPropsValue::Add(array(
		   'NAME' => $arProp['NAME'],
		   'CODE' => $arProp['CODE'],
		   'ORDER_PROPS_ID' => $arProp['ID'],
		   'ORDER_ID' => $ORDER_ID,
		   'VALUE' => $arResult["PARAMS"][$arProp['CODE']],
		));
	}

	$arResult["ORDER_ID"] = $ORDER_ID;

	//добавляем информацию в инфоблок
	$el = new CIBlockElement;

	$PROP = array();
	$arResult["RECOMMEND"] = array();
	$PROP["USER_ID"] = $USER->GetID();
	$PROP["ORDER_ID"] = $ORDER_ID;

	foreach ($arResult["PARAMS"] as $key => $value) {
		if(strpos($key, "assortiment_")!==false)
		{
			$arKey = explode("_", $key);
			if($arKey[1]=="name")
			{
				$arResult["RECOMMEND"][$arKey[2]]["NAME"] = $value;
			}
			if($arKey[1]=="model")
			{
				$arResult["RECOMMEND"][$arKey[2]]["MODEL"] = $value;
			}
		}
		if(strpos($key, "PROD_")!==false)
		{
			if(strpos($value, "PROD_NEED_")!==false)
			{
				$PROP["ASSORTIMENT_NEED"][] = str_replace("PROD_NEED_", "", $value);
			}
			if(strpos($value, "PROD_NOT_")!==false)
			{
				$PROP["ASSORTIMENT_NOT"][] = str_replace("PROD_NOT_", "", $value);
			}
		}
	}

	if(!empty($arResult["RECOMMEND"])):
		foreach ($arResult["RECOMMEND"] as $key => $arVal) {
			$PROP["RECOMMEND"]["n".($key-1)] = Array(
					"VALUE" => $arVal["NAME"],
					"DESCRIPTION" => $arVal["MODEL"]
				);
		}
	endif;

	$ibObj = CIBlock::GetList(	
		Array(), 	
		Array(
			'SITE_ID'=>SITE_ID, 		
			'ACTIVE'=>'Y', 		
			"CODE"=>'szd_orders_recommends'	
			), 
			false
		);
	$arResult["ADD_INFO_ID"] = "";
	if($ibOrderRecommends = $ibObj->Fetch())
	{	
		$arLoadProductArray = Array(
			"IBLOCK_SECTION_ID" => false,
			"IBLOCK_ID"      => $ibOrderRecommends["ID"],
			"PROPERTY_VALUES"=> $PROP,
			"NAME"           => "Заказ №".$ORDER_ID,
			"ACTIVE"         => "Y",
			);
		$arResult["ADD_INFO_ID"] = $el->Add($arLoadProductArray);
	}

	$arParams = array();

	$arBasket = array();
	$arResult['ORDER'] = CSaleOrder::GetByID($ORDER_ID);
	
	$arIBItemsID = array();
	$arIBItemsID[] = 0;
	foreach($arResult['BASKET'] as $key=>$arItem)
	{
		$arIBItemsID[] = $arItem["PRODUCT_ID"];
		
		$arBasket[] = array(
			"PRODUCT_ID"=>$arItem["PRODUCT_ID"],
			"NAME"=>$arItem["NAME"],
			"QUANTITY"=>$arItem["QUANTITY"],
			"PRICE"=>$arItem["PRICE"],
		);
	}
	
	// делаем дополнительный запрос для получения кодов товаров
	$objIBItems = CIBlockElement::GetList(
		array("ID" => "ASC"), 
		array("ID" => $arIBItemsID),
		false,
		false,
		array("IBLOCK_ID", "ID", "PROPERTY_ID")
		);
	$arIBItemsID = array();
	while($arIBItem = $objIBItems->GetNext()) 
	{
		$arIBItemsID[$arIBItem["ID"]] = $arIBItem["PROPERTY_ID_VALUE"];
	};
	

	foreach($arBasket as &$arBasketItem)
	{
		$arBasketItem["PROPERTY_ID_VALUE"] = $arIBItemsID[$arBasketItem["PRODUCT_ID"]];
	}
	unset($arBasketItem);
		
	$arParams["BASKET"] = $arBasket;
	$arParams["ORDER_ID"] = $ORDER_ID;
	$arParams["ORDER_USER"] = $USER->GetFullName();
	$arParams["SALE_EMAIL"] = COption::GetOptionString("sale", "order_email", "order@".$SERVER_NAME);
	$arParams["ORDER_DATE"] = $arResult["ORDER"]["DATE_INSERT_FORMAT"];

	/* calc block */
	$managerComment = "";
	$managerComment .= "Текущий долг: ".$arResult["PARAMS"]["USER_BALANCE"]."\r\n";
	$managerComment .= "Установленый размер кредита: ".$arResult["PARAMS"]["USER_CREDIT"]."\r\n";
	
	$futurePayComment = "";
	if (is_array($arResult["PARAMS"]["USER_FUTURE_PAY_DATE"]))
	{
		foreach($arResult["PARAMS"]["USER_FUTURE_PAY_DATE"] as $key=>$payDate)
		{
			if ($data = trim($payDate))
			{
				$futurePayComment .= "\t".$data." - ".$arResult["PARAMS"]["USER_FUTURE_PAY_SUM"][$key]."\r\n";
			}
		}
	}
	if ($futurePayComment)
	{
		$managerComment .= "Обещаный платеж: \r\n";
		$managerComment .= $futurePayComment;
	}
	$managerComment .= "Сумма заказа: ".$arResult["PARAMS"]["TOTAL_PRICE"]."\r\n";
	$managerComment .= "---"."\r\n";
	$managerComment .= $arResult["PARAMS"]["USER_ORDER_CALC_RESULT"]."\r\n";

	$arParams["MANAGER_COMMENT"] = $managerComment;
	CSaleOrder::CommentsOrder($ORDER_ID, $managerComment);
	
	Opt::SendNewOrder($arParams);
}

$this->IncludeComponentTemplate();
?>