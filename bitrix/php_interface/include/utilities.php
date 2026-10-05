<?
function WriteMyLog($text, $struct = "", $only_for_cur_user = true, $for_user_id = 1)
{
	if ($only_for_cur_user && (CUser::GetID() != $for_user_id))
	{
		return;
	}

    //Если есть структурированная переменная, выводим её
    if (!empty($struct))
    {
        $text .= print_r($struct, true);
    }

    $fp = fopen($_SERVER["DOCUMENT_ROOT"] . "/upload/mylog.txt", 'a+');
    fwrite($fp, "#".date("H:i:s d.m.Y").": " . $text . PHP_EOL);
    fclose($fp);
    unset($fp);
}

function IfCouponExistAndActive($coupon)
{
    global $APPLICATION;

    if (!CModule::IncludeModule("catalog"))
    {
        $APPLICATION->ThrowException("Failed to include module 'sale'");
    }

    $arFilter = array(
        "ACTIVE" => "Y",
        "COUPON" => $coupon
    );

    $dbProductDiscounts = CCatalogDiscountCoupon::GetList(array(), $arFilter, false, false, array());

    if ($arProductDiscounts = $dbProductDiscounts->Fetch())
    {
        return true;
    }

    return false;
}

function IfCouponDiscountsExist($coupon)
{
    global $APPLICATION;
    global $DB;

    if (!CModule::IncludeModule("catalog"))
    {
        $APPLICATION->ThrowException("Failed to include module 'sale'");
    }

    $now_date = $DB->FormatDate(date("Y-m-d H:i:s"), "YYYY-MM-DD HH:MI:SS", CSite::GetDateFormat("FULL"));

    $arFilter = array(
        "ACTIVE" => "Y",
        "!>ACTIVE_FROM" => $now_date,
        "!<ACTIVE_TO" => $now_date,
        "COUPON" => $coupon
    );

    $dbProductDiscounts = CCatalogDiscount::GetList(array(), $arFilter, false, false, array());

    if ($arProductDiscounts = $dbProductDiscounts->Fetch())
    {
        return true;
    }

    return false;
}

function SetBPPricesToProduct($product_id, $price)
{
    //Установливаем базовую цену
    if (!CPrice::SetBasePrice($product_id, $price, "RUB"))
    {
        return false;
    }

    $arFields = array(
        "ID" => $product_id,
        "PURCHASING_PRICE" => $price,
        "PURCHASING_CURRENCY" => "RUB"
    );

    //Установливаем закупочную цену
    if (!CCatalogProduct::Add($arFields))
    {
        return false;
    }

    return true;
}

function GetIBlockID($product_id)
{
    $arFilter = array("ID" => $product_id);
    $arSelect = array("IBLOCK_ID");

    $dbResult = CIBlockElement::GetList(array(), $arFilter, false, false, $arSelect);

    if($arResult = $dbResult->Fetch())
    {
        return $arResult["IBLOCK_ID"];
    }
    else return false;
}

if (!CModule::IncludeModule("catalog")) return;
if (!CModule::IncludeModule("sale")) return;
if (!CModule::IncludeModule("iblock")) return;