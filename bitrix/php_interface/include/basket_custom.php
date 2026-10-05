<?php

function ABAdd2BasketByProductID($PRODUCT_ID, $QUANTITY = 1, $arProductParams = array())
{
	global $APPLICATION;

	$PRODUCT_ID = IntVal($PRODUCT_ID);
	if ($PRODUCT_ID <= 0)
	{
		//$GLOBALS["APPLICATION"]->ThrowException("Empty product field", "EMPTY_PRODUCT_ID");
		$APPLICATION->ThrowException(GetMessage('CATALOG_ERR_EMPTY_PRODUCT_ID'), "EMPTY_PRODUCT_ID");
		return false;
	}

	$QUANTITY = DoubleVal($QUANTITY);
	if ($QUANTITY <= 0)
		$QUANTITY = 1;

	if (!CModule::IncludeModule("sale"))
	{
		//$GLOBALS["APPLICATION"]->ThrowException("Sale module is not installed", "NO_SALE_MODULE");
		$APPLICATION->ThrowException(GetMessage('CATALOG_ERR_NO_SALE_MODULE'), "NO_SALE_MODULE");
		return false;
	}

	if (CModule::IncludeModule("statistic") && IntVal($_SESSION["SESS_SEARCHER_ID"])>0)
	{
		//$GLOBALS["APPLICATION"]->ThrowException("Searcher can not buy anything", "SESS_SEARCHER");
		$APPLICATION->ThrowException(GetMessage('CATALOG_ERR_SESS_SEARCHER'), "SESS_SEARCHER");
		return false;
	}

	$arProduct = CCatalogProduct::GetByID($PRODUCT_ID);
	if ($arProduct === false)
	{
		//$GLOBALS["APPLICATION"]->ThrowException("Product is not found", "NO_PRODUCT");
		$APPLICATION->ThrowException(GetMessage('CATALOG_ERR_NO_PRODUCT'), "NO_PRODUCT");
		return false;
	}

	if ($arProduct["QUANTITY_TRACE"]=="Y" && DoubleVal($arProduct["QUANTITY"])<=0)
	{
		//$GLOBALS["APPLICATION"]->ThrowException("Product is run out", "PRODUCT_RUN_OUT");
		$APPLICATION->ThrowException(GetMessage('CATALOG_ERR_PRODUCT_RUN_OUT'), "PRODUCT_RUN_OUT");
		return false;
	}

	$CALLBACK_FUNC = "ABCatalogBasketCallback";
	$arCallbackPrice = CSaleBasket::ReReadPrice($CALLBACK_FUNC, "catalog", $PRODUCT_ID, $QUANTITY);
	//if (!is_array($arCallbackPrice) || count($arCallbackPrice) <= 0)
	if (!is_array($arCallbackPrice) || empty($arCallbackPrice))
	{
		//$GLOBALS["APPLICATION"]->ThrowException("Product price is not found", "NO_PRODUCT_PRICE");
		$APPLICATION->ThrowException(GetMessage('CATALOG_PRODUCT_PRICE_NOT_FOUND'), "NO_PRODUCT_PRICE");
		return false;
	}

//	$arIBlockElement = GetIBlockElement($PRODUCT_ID);
	$dbIBlockElement = CIBlockElement::GetList(array(), array(
					"ID" => $PRODUCT_ID,
					"ACTIVE_DATE" => "Y",
					"ACTIVE" => "Y",
					"CHECK_PERMISSIONS" => "Y",
				), false, false, array(
					"ID",
					"IBLOCK_ID",
					"XML_ID",
					"NAME",
					"DETAIL_PAGE_URL",
	));
	$arIBlockElement = $dbIBlockElement->GetNext();

	if ($arIBlockElement == false)
	{
		//$GLOBALS["APPLICATION"]->ThrowException("Infoblock element is not found", "NO_IBLOCK_ELEMENT");
		$APPLICATION->ThrowException(GetMessage('CATALOG_ERR_NO_IBLOCK_ELEMENT'), "NO_IBLOCK_ELEMENT");
		return false;
	}

	$arProps = array();

	$dbIBlock = CIBlock::GetList(
			array(),
			array("ID" => $arIBlockElement["IBLOCK_ID"])
		);
	if ($arIBlock = $dbIBlock->Fetch())
	{
		$arProps[] = array(
				"NAME" => "Catalog XML_ID",
				"CODE" => "CATALOG.XML_ID",
				"VALUE" => $arIBlock["XML_ID"]
			);
/*		$arCatalog = CCatalog::GetByID($arIBlock['ID']);
		if ((true == is_array($arCatalog)) && (0 < intval($arCatalog['PRODUCT_IBLOCK_ID'])) && (0 < intval($arCatalog['SKU_PROPERTY_ID'])))
		{
			$rsSKUProps = CIBlockElement::GetProperty($arIBlock['ID'],$arIBlockElement['ID'],array(),array('ID' => $arCatalog['SKU_PROPERTY_ID']));
			if ($arSKUProp = $rsSKUProps->Fetch())
			{
				if (0 < intval($arSKUProp['VALUE']))
				{
					$dbIBlockParent = CIBlockElement::GetList(
						array(),
						array(
							"IBLOCK_ID" => $arCatalog['PRODUCT_IBLOCK_ID'],
							"ID" => $arSKUProp['VALUE'],
							"ACTIVE_DATE" => "Y",
							"ACTIVE" => "Y",
							"CHECK_PERMISSIONS" => "Y",
						),
						false,
						false,
						array(
							'ID', 'IBLOCK_ID', 'DETAIL_PAGE_URL', 'NAME',
						)
					);
					if ($arParent = $dbIBlockParent->GetNext())
					{
						$arIBlockElement["DETAIL_PAGE_URL"] = $arParent['DETAIL_PAGE_URL'];
					}
				}
			}
		} */
	}

	$arProps[] = array(
			"NAME" => "Product XML_ID",
			"CODE" => "PRODUCT.XML_ID",
			"VALUE" => $arIBlockElement["XML_ID"]
		);

	$arPrice = CPrice::GetByID($arCallbackPrice["PRODUCT_PRICE_ID"]);

	$arFields = array(
			"PRODUCT_ID" => $PRODUCT_ID,
			"PRODUCT_PRICE_ID" => $arCallbackPrice["PRODUCT_PRICE_ID"],
			"PRICE" => $arCallbackPrice["PRICE"],
			"CURRENCY" => $arCallbackPrice["CURRENCY"],
			"WEIGHT" => $arProduct["WEIGHT"],
			"QUANTITY" => $QUANTITY,
			"LID" => SITE_ID,
			"DELAY" => "N",
			"CAN_BUY" => "Y",
			"NAME" => $arIBlockElement["~NAME"],
			"CALLBACK_FUNC" => $CALLBACK_FUNC,
			"MODULE" => "catalog",
			//"NOTES" => $arProduct["CATALOG_GROUP_NAME"],
			"NOTES" => $arPrice["CATALOG_GROUP_NAME"],
			"ORDER_CALLBACK_FUNC" => "CatalogBasketOrderCallback",
			"CANCEL_CALLBACK_FUNC" => "CatalogBasketCancelCallback",
			"PAY_CALLBACK_FUNC" => "CatalogPayOrderCallback",
			"DETAIL_PAGE_URL" => $arIBlockElement["DETAIL_PAGE_URL"],
			"CATALOG_XML_ID" => $arIBlock["XML_ID"],
			"PRODUCT_XML_ID" => $arIBlockElement["XML_ID"],
			"VAT_RATE" => $arCallbackPrice['VAT_RATE'],
		);

	if ($arProduct["QUANTITY_TRACE"]=="Y")
	{
		if (IntVal($arProduct["QUANTITY"])-$QUANTITY < 0)
			$arFields["QUANTITY"] = DoubleVal($arProduct["QUANTITY"]);
	}

	//if (is_array($arProductParams) && count($arProductParams) > 0)
	if (is_array($arProductParams) && !empty($arProductParams))
	{
/*		for ($i = 0; $i < count($arProductParams); $i++)
		{
			$arProps[] = array(
					"NAME" => $arProductParams[$i]["NAME"],
					"CODE" => $arProductParams[$i]["CODE"],
					"VALUE" => $arProductParams[$i]["VALUE"],
					"SORT" => $arProductParams[$i]["SORT"]
				);
		} */
		foreach ($arProductParams as &$arOneProductParams)
		{
			$arProps[] = array(
					"NAME" => $arOneProductParams["NAME"],
					"CODE" => $arOneProductParams["CODE"],
					"VALUE" => $arOneProductParams["VALUE"],
					"SORT" => $arOneProductParams["SORT"]
				);
		}
	}
	$arFields["PROPS"] = $arProps;

	$addres = CSaleBasket::Add($arFields);
	if ($addres)
	{
		if (CModule::IncludeModule("statistic"))
			CStatistic::Set_Event("sale2basket", "catalog", $arFields["DETAIL_PAGE_URL"]);
	}

	return $addres;
}

function ABCatalogBasketCallback($productID, $quantity = 0, $renewal = "N", $intUserID = 0, $strSiteID = false)
{
	global $USER;
	global $APPLICATION;

	global $CATALOG_ONETIME_COUPONS_BASKET;

	$productID = intval($productID);
	$quantity = doubleval($quantity);
	$renewal = (($renewal == "Y") ? "Y" : "N");
	$intUserID = intval($intUserID);
	if (0 > $intUserID)
		$intUserID = 0;

	$arResult = array();

	static $arUserCache = array();
	if (0 < $intUserID)
	{
		if (!array_key_exists($intUserID,$arUserCache))
		{
			$rsUsers = CUser::GetList(($by = 'ID'),($order = 'DESC'),array("ID_EQUAL_EXACT"=>$intUserID),array('FIELDS' => array('ID')));
			if ($arUser = $rsUsers->Fetch())
			{
				$arUserCache[$arUser['ID']] = CUser::GetUserGroup($arUser['ID']);
			}
			else
			{
				$intUserID = 0;
				return $arResult;
			}
		}
	}

	if (0 < $intUserID)
	{
		$dbIBlockElement = CIBlockElement::GetList(
			array(),
			array(
					"ID" => $productID,
					"ACTIVE" => "Y",
					"ACTIVE_DATE" => "Y",
					"CHECK_PERMISSIONS" => "N",
				)
			);
		if(!($arProduct = $dbIBlockElement->GetNext()))
			return $arResult;
		if ('E' == CIBlock::GetArrayByID($arProduct['IBLOCK_ID'], "RIGHTS_MODE"))
		{
			$arUserRights = CIBlockElementRights::GetUserOperations($productID,$intUserID);
			if (empty($arUserRights))
			{
				return $arResult;
			}
			elseif (!is_array($arUserRights) || !array_key_exists('element_read',$arUserRights))
			{
				return $arResult;
			}
		}
		else
		{
			if ('R' > CIBlock::GetPermission($arProduct['IBLOCK_ID'], $intUserID))
			{
				return $arResult;
			}
		}
	}
	else
	{
		$dbIBlockElement = CIBlockElement::GetList(
			array(),
			array(
					"ID" => $productID,
					"ACTIVE" => "Y",
					"ACTIVE_DATE" => "Y",
					"CHECK_PERMISSIONS" => "Y",
					"MIN_PERMISSION" => "R",
				)
			);
		if(!($arProduct = $dbIBlockElement->GetNext()))
			return $arResult;
	}

	$arCatalog = CCatalog::GetByID($arProduct["IBLOCK_ID"]);
	if ($arCatalog["SUBSCRIPTION"] == "Y")
	{
		$quantity = 1;
	}

	if ($arCatalogProduct = CCatalogProduct::GetByID($productID))
	{
		if ($arCatalogProduct["QUANTITY_TRACE"]=="Y" && doubleval($arCatalogProduct["QUANTITY"])<=0)
		{
			$APPLICATION->ThrowException(GetMessage("CATALOG_NO_QUANTITY_PRODUCT", Array("#NAME#" => $arProduct["NAME"])), "CATALOG_NO_QUANTITY_PRODUCT");
			return $arResult;
		}
	}

	if (0 < $intUserID)
	{
		$arCoupons = CCatalogDiscount::GetCouponsByManage($intUserID);
	}
	else
	{
		$arCoupons = CCatalogDiscount::GetCoupons();
	}

	if (is_array($arCoupons) && isset($CATALOG_ONETIME_COUPONS_BASKET) && is_array($CATALOG_ONETIME_COUPONS_BASKET))
	{
		foreach ($arCoupons as $key => $coupon)
		{
			if (array_key_exists($coupon, $CATALOG_ONETIME_COUPONS_BASKET))
			{
				if ($CATALOG_ONETIME_COUPONS_BASKET[$coupon] == $productID)
				{
					$arCoupons = array($productID);
					break;
				}
				else
				{
					unset($arCoupons[$key]);
				}
			}
		}
	}

	$arPrice = CCatalogProduct::GetOptimalPrice($productID, $quantity, (0 < $intUserID ? $arUserCache[$arUser['ID']] : $USER->GetUserGroupArray()), $renewal, array(), (0 < $intUserID ? $strSiteID : false), $arCoupons);

	if (empty($arPrice))
	{
		if ($nearestQuantity = CCatalogProduct::GetNearestQuantityPrice($productID, $quantity, (0 < $intUserID ? $arUserCache[$arUser['ID']] : $USER->GetUserGroupArray())))
		{
			$quantity = $nearestQuantity;
			$arPrice = CCatalogProduct::GetOptimalPrice($productID, $quantity, (0 < $intUserID ? $arUserCache[$arUser['ID']] : $USER->GetUserGroupArray()), $renewal, array(), (0 < $intUserID ? $strSiteID : false), $arCoupons);
		}
	}

	if (empty($arPrice))
	{
		return $arResult;
	}

	$currentPrice = $arPrice["PRICE"]["PRICE"];
	$currentDiscount = 0.0;

	if ($arPrice['PRICE']['VAT_INCLUDED'] == 'N')
	{
		if(doubleval($arPrice['PRICE']['VAT_RATE']) > 0)
		{
			$currentPrice *= (1 + $arPrice['PRICE']['VAT_RATE']);
			$arPrice['PRICE']['VAT_INCLUDED'] = 'Y';
		}
	}

	if (!empty($arPrice["DISCOUNT"]))
	{
		$currentDiscount_tmp = 0;
		if ($arPrice["DISCOUNT"]["VALUE_TYPE"]=="F")
		{
			if ($arPrice["DISCOUNT"]["CURRENCY"] == $arPrice["PRICE"]["CURRENCY"])
				$currentDiscount = $arPrice["DISCOUNT"]["VALUE"];
			else
				$currentDiscount = CCurrencyRates::ConvertCurrency($arPrice["DISCOUNT"]["VALUE"], $arPrice["DISCOUNT"]["CURRENCY"], $arPrice["PRICE"]["CURRENCY"]);
		}
		elseif ($arPrice["DISCOUNT"]["VALUE_TYPE"]=="S")
		{
			if ($arPrice["DISCOUNT"]["CURRENCY"] == $arPrice["PRICE"]["CURRENCY"])
				$currentDiscount = $arPrice["DISCOUNT"]["VALUE"];
			else
				$currentDiscount = CCurrencyRates::ConvertCurrency($arPrice["DISCOUNT"]["VALUE"], $arPrice["DISCOUNT"]["CURRENCY"], $arPrice["PRICE"]["CURRENCY"]);
		}
		else
		{
			$currentDiscount = $currentPrice * $arPrice["DISCOUNT"]["VALUE"] / 100.0;

			if (doubleval($arPrice["DISCOUNT"]["MAX_DISCOUNT"]) > 0)
			{
				if ($arPrice["DISCOUNT"]["CURRENCY"] == $arPrice["PRICE"]["CURRENCY"])
					$maxDiscount = $arPrice["DISCOUNT"]["MAX_DISCOUNT"];
				else
					$maxDiscount = CCurrencyRates::ConvertCurrency($arPrice["DISCOUNT"]["MAX_DISCOUNT"], $arPrice["DISCOUNT"]["CURRENCY"], $arPrice["PRICE"]["CURRENCY"]);
				$maxDiscount = roundEx($maxDiscount, CATALOG_VALUE_PRECISION);

				if ($currentDiscount > $maxDiscount)
					$currentDiscount = $maxDiscount;
			}
		}

		$currentDiscount = roundEx($currentDiscount, CATALOG_VALUE_PRECISION);

		if ($arPrice["DISCOUNT"]["VALUE_TYPE"] == "S")
		{
			$currentDiscount_tmp = $currentPrice - $currentDiscount;
			$currentPrice = $currentDiscount;
			$currentDiscount = $currentDiscount_tmp;
		}
		else
		{
			$currentPrice = $currentPrice - $currentDiscount;
		}

		if ($arPrice['DISCOUNT']['COUPON'])
		{
			$dbRes = CCatalogDiscountCoupon::GetList(array(), array('COUPON' => $arPrice['DISCOUNT']['COUPON'], 'ONE_TIME' => 'Y'), false, array('nTopCount' => 1), array('ID'));

			if ($arRes = $dbRes->Fetch())
			{
				$CATALOG_ONETIME_COUPONS_BASKET[$arPrice['DISCOUNT']['COUPON']] = $productID;
			}
		}
	}

	if (empty($arPrice["PRICE"]["CATALOG_GROUP_NAME"]))
	{
		if (!empty($arPrice["PRICE"]["CATALOG_GROUP_ID"]))
		{
			$rsCatGroups = CCatalogGroup::GetList(array(),array('ID' => $arPrice["PRICE"]["CATALOG_GROUP_ID"]),false,array('nTopCount' => 1),array('ID','NAME','NAME_LANG'));
			if ($arCatGroup = $rsCatGroups->Fetch())
			{
				$arPrice["PRICE"]["CATALOG_GROUP_NAME"] = (!empty($arCatGroup['NAME_LANG']) ? $arCatGroup['NAME_LANG'] : $arCatGroup['NAME']);
			}
		}
	}

	$arResult = array(
			"PRODUCT_PRICE_ID" => $arPrice["PRICE"]["ID"],
			"PRICE" => $currentPrice,
			"VAT_RATE" => $arPrice['PRICE']['VAT_RATE'],
			"CURRENCY" => $arPrice["PRICE"]["CURRENCY"],
			"QUANTITY" => $quantity,
			"DISCOUNT_PRICE" => $currentDiscount,
			"WEIGHT" => 0,
			"NAME" => $arProduct["~NAME"],
			"CAN_BUY" => "Y",
			"NOTES" => $arPrice["PRICE"]["CATALOG_GROUP_NAME"]
		);

	if ($arCatalogProduct)
	{
		$arResult["WEIGHT"] = intval($arCatalogProduct["WEIGHT"]);
		if ($arCatalogProduct["QUANTITY_TRACE"]=="Y")
		{
			if ((doubleval($arCatalogProduct["QUANTITY"]) - $quantity) < 0)
			{
				$arResult["QUANTITY"] = doubleval($arCatalogProduct["QUANTITY"]);
				$APPLICATION->ThrowException(GetMessage("CATALOG_QUANTITY_NOT_ENOGH", Array("#NAME#" => $arProduct["NAME"], "#CATALOG_QUANTITY#" => $arCatalogProduct["QUANTITY"], "#QUANTITY#" => $quantity)), "CATALOG_QUANTITY_NOT_ENOGH");
			}
		}
	}

	return $arResult;
}