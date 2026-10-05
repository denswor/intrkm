<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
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

CPageOption::SetOptionString("main", "nav_page_in_session", "N");

if(!isset($arParams["CACHE_TIME"]))
	$arParams["CACHE_TIME"] = 36000000;

$arParams["IBLOCK_TYPE"] = trim($arParams["IBLOCK_TYPE"]);
if(strlen($arParams["IBLOCK_TYPE"])<=0)
	$arParams["IBLOCK_TYPE"] = "news";
$arParams["IBLOCK_ID"] = trim($arParams["IBLOCK_ID"]);

$arParams["CHECK_DATES"] = $arParams["CHECK_DATES"]!="N";

$arParams["COUNT"] = intval($arParams["COUNT"]);
if($arParams["COUNT"]<=0)
	$arParams["COUNT"] = 10;

$arParams["CACHE_FILTER"] = $arParams["CACHE_FILTER"]=="Y";
if(!$arParams["CACHE_FILTER"] && count($arrFilter)>0)
	$arParams["CACHE_TIME"] = 0;

if(strlen($arParams["FILTER_NAME"])<=0 || !preg_match("/^[A-Za-z_][A-Za-z01-9_]*$/", $arParams["FILTER_NAME"]))
{
	$arrFilter = array();
}
else
{
	$arrFilter = $GLOBALS[$arParams["FILTER_NAME"]];
	if(!is_array($arrFilter))
		$arrFilter = array();
}

$arrFilter["ACTIVE"] = "Y";


if($this->StartResultCache(false, array($arrFilter)))
{
	if(!CModule::IncludeModule("iblock"))
	{
		$this->AbortResultCache();
		ShowError(GetMessage("IBLOCK_MODULE_NOT_INSTALLED"));
		return;
	}
	if(is_numeric($arParams["IBLOCK_ID"]))
	{
		$rsIBlock = CIBlock::GetList(array(), array(
			"ACTIVE" => "Y",
			"ID" => $arParams["IBLOCK_ID"],
		));
	}
	else
	{
		$rsIBlock = CIBlock::GetList(array(), array(
			"ACTIVE" => "Y",
			"CODE" => $arParams["IBLOCK_ID"],
			"SITE_ID" => SITE_ID,
		));
	}
	if($arResult = $rsIBlock->GetNext())
	{
		$err_mess = "";
		$arResult["ALPHABET"] = array();
		/*global $DB;
		$strSql = "
			SELECT
				distinct left(be.name, 1) AS letter
			FROM b_iblock as bi

			INNER JOIN b_iblock_element AS be 
			ON be.iblock_id=bi.id

			LEFT JOIN b_iblock_section AS bs 
			ON be.iblock_section_id=bs.id

			LEFT JOIN b_catalog_product AS bp 
			ON be.id=bp.id

			LEFT JOIN b_catalog_price AS bc 
			ON be.id=bc.product_id

			WHERE 
				bc.catalog_group_id = 6
			AND
				bc.price > 0
			AND
				bp.quantity>0 
			AND 
				bs.global_active='Y' 
			AND 
				bi.ID=".$arResult["ID"]." 
			AND 
				be.active='Y'


			ORDER BY be.name ASC
		";
		$res = $DB->Query($strSql, false, $err_mess);
		while ($arLetter=$res->Fetch()) :
			$arResult["ALPHABET"][] = $arLetter["letter"];
		endwhile;*/
		$arrFilter["!=NAME"] = "\\";

		$count = 0;
		$res = CIBlockElement::GetList(Array("NAME"=>"ASC", "SORT"=>"ASC"), $arrFilter, Array("ID", "NAME"));
		while($ar_fields = $res->GetNext())
		{
			$count++;
			$str = floor($count/$arParams["COUNT"]);
			if($count%$arParams["COUNT"]>0)
			{
				$str++;
			}

			$letter = substr(strtoupper($ar_fields["NAME"]), 0, 1);
			//$letter = substr($ar_fields["NAME"], 0, 1);

			if(!$arResult["ALPHABET"][$letter])
			{
				$arResult["ALPHABET"][$letter]["ROWS"] = $count- floor($count/$arParams["COUNT"])*$arParams["COUNT"];
				$arResult["ALPHABET"][$letter]["START_PAGE"] = $str;
				$arResult["ALPHABET"][$letter]["END_PAGE"] = $str;
				//$arResult["ALPHABET"][$letter]["NAME"] = $ar_fields["NAME"];
				$arResult["ALPHABET"][$letter]["PRODUCT_ID"] = $ar_fields["ID"];
			}
			else
			{
				$arResult["ALPHABET"][$letter]["END_PAGE"] = $str;
			}
		}

		foreach ($arResult["ALPHABET"] as $key => $arLetterInfo) {
			if(isset($_REQUEST["PAGEN_1"]))
			{
				if(($_REQUEST["PAGEN_1"]>=$arLetterInfo["START_PAGE"])&&($_REQUEST["PAGEN_1"]<=$arLetterInfo["END_PAGE"]))
				{
					$arResult["ALPHABET"][$key]["SELECTED"] = "Y";
				}
			}
			else
			{
				if((1>=$arLetterInfo["START_PAGE"])&&(1<=$arLetterInfo["END_PAGE"]))
				{
					$arResult["ALPHABET"][$key]["SELECTED"] = "Y";
				}
			}
		}
		
		$this->SetResultCacheKeys(array(
			"ALPHABET",
		));
		$this->IncludeComponentTemplate();
	}
	else
	{
		$this->AbortResultCache();
		ShowError(GetMessage("T_NEWS_NEWS_NA"));
		@define("ERROR_404", "Y");
		if($arParams["SET_STATUS_404"]==="Y")
			CHTTP::SetStatus("404 Not Found");
	}
	
}

if($arResult["ID"])
{
	return $arResult["ELEMENTS"];
}


?>