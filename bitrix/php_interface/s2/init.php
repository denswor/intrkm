<?
\Bitrix\Main\Loader::includeModule('catalog');

class CCatalogProductProviderDiscount extends CCatalogProductProvider
{
    public static function GetProductData($arParams)
    {
        //Чтобы не переписывать всю логику наследуемся от родителя
        $arResult = parent::GetProductData($arParams);

        if ($arParams['SITE_ID'] == 's2') {

            \Bitrix\Main\Loader::includeModule('iblock');

            $arPrice = \Bitrix\Catalog\Model\Price::getList([
                'filter' => [
                    'PRODUCT_ID' => $arParams['PRODUCT_ID'],
                    'CATALOG_GROUP_ID' => 34,
                ]
            ])->fetch();

            if ($arPrice) {
                $arResult['PRICE'] = $arPrice['PRICE'];
                $arResult['BASE_PRICE'] = $arPrice['PRICE'];
                $arResult['PRODUCT_PRICE_ID'] = $arPrice['ID'];
            }
        }

        //Ниже описываем свою логику подменяем данные в  $arResult
        return $arResult;
    }
}

AddEventHandler('sale', 'OnSaleBasketItemRefreshData', 'BeforeBasketAddHandler');
function BeforeBasketAddHandler($BasketItem)
{
    $BasketItem->setField("PRODUCT_PROVIDER_CLASS", "CCatalogProductProviderDiscount");
}


AddEventHandler("main", "OnBeforeProlog", "LuxarAddGroupUser", 50);

function LuxarAddGroupUser()
{
    if (!is_array($_SESSION["SESS_AUTH"]["GROUPS"])) {
        $_SESSION["SESS_AUTH"]["GROUPS"] = [2];
    }
    if(!in_array(32, $_SESSION["SESS_AUTH"]["GROUPS"])){
        $_SESSION["SESS_AUTH"]["GROUPS"][] = 32;
    }
}

$GLOBALS['arGlobalSectionsFilter'] = [
    '>UF_DISCOUNT_COUNT' => 0,
];