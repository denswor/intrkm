<?php

AddEventHandler("catalog", "OnProductUpdate", array("product", "CheckProductAvailability"));

class product
{
    public static function LoadProductInfoForBasket(&$arItem)
    {
        $res = CIBlockElement::GetList(
            array('SORT' => 'ASC'),
            array(
                'ID' => $arItem['PRODUCT_ID']
            ),
            false,
            false,
            array('ID', 'IBLOCK_ID', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'CATALOG_QUANTITY', 'PROPERTY_CML2_ARTICLE', 'PROPERTY_ID', 'PROPERTY_ENROUTE_STATUS')
        );

        while($arRes = $res->GetNext(true,false))
        {
            if($arRes['PREVIEW_PICTURE'] > 0)
            {
                $arItem['PICTURE'] = ABResizeImageGet($arRes['PREVIEW_PICTURE'], array('width' => 60));
            }
            elseif($arRes['DETAIL_PICTURE'])
            {
                $arItem['PICTURE'] = ABResizeImageGet($arRes['DETAIL_PICTURE'], array('width' => 60));
            }
            else
            {
                $arItem['PICTURE'] = GetDefaultPicture();
            }

            if(!empty($arRes['PROPERTY_CML2_ARTICLE_VALUE']))
            {
                $arItem['ARTICLE'] = "Артикул: ".$arRes['PROPERTY_CML2_ARTICLE_VALUE']."<br>";
                $arItem['ARTICLE_CLEAR'] = $arRes['PROPERTY_CML2_ARTICLE_VALUE'];
            }

            if(!empty($arRes['PROPERTY_ID_VALUE']))
            {
                $arItem['KOD'] = "Код: ".$arRes['PROPERTY_ID_VALUE']."<br>";
                $arItem['KOD_CLEAR'] = $arRes['PROPERTY_ID_VALUE'];
            }

            if($arRes['CATALOG_QUANTITY'] > 0)
            {
                $arItem['STOCK_CODE'] = 0;
                $arItem['STOCK'] = 'Товар на складе готов к отгрузке.';
            }
            else
            {
                if($arRes['PROPERTY_ENROUTE_STATUS_VALUE'] == '1')
                {
                    $arItem['STOCK_CODE'] = 1;
                    $arItem['STOCK'] = 'В течение ближайших дней (1-5дн) товар поступит на склад.';
                }
                else
                {
                    $arItem['STOCK_CODE'] = 2;
                        $arItem['STOCK'] = 'В течение 10 дней товар поступит на склад.';
                }
            }
        }
    }

    public static function RenderBasketItemsByStockCode(&$items, $stock_code)
    {
        foreach($items as &$arItem)
        {
            if($arItem['STOCK_CODE'] != $stock_code) continue;

            ?>
            <tr>
                <td class="name">
                    <div class="item">
                        <img class="preview" src="<?=$arItem['PICTURE']['SRC']?>" width="<?=$arItem['PICTURE']['WIDTH']?>" height="<?=$arItem['PICTURE']['HEIGHT']?>" alt="<?=$arItem['NAME']?>">
                        <a href="<?=$arItem['DETAIL_PAGE_URL']?>" target="_blank"><?=$arItem['NAME']?></a>
                        <div class="detail"><?=$arItem['ARTICLE']?><?=$arItem['KOD']?><?=$arItem['STOCK']?></div>
                    </div>
                </td>
                <td class="count"><?=$arItem['QUANTITY']?></td>
                <td class="price_"><?=number_format(round($arItem['PRICE']), 0, '.', ' ')?> р.</td>
            </tr>
            <?
        }
    }

    public static function RenderEmailProductList(&$arBasket)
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

    public static function RegisterWaitingProducts(&$arBasket, $order_id, $email)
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

    public static function CheckProductAvailability($ID, $arFields)
    {
        global $DB;
        $quantity = $arFields['QUANTITY'];

        if($quantity > 0)
        {
            $resWaitingOrders = $DB->Query("select * from waiting_products where product_id = '".$DB->ForSql($ID)."' and done=0 ");
            $DB->Query("update waiting_products set done = 1 where product_id = '".$DB->ForSql($ID)."' and done=0 ");

            while($arWaitingOrder = $resWaitingOrders->Fetch())
            {
                if(!empty($arWaitingOrder['email']))
                {

                    $emailFields = array(
                        'PRODUCT' => $arWaitingOrder['product_name'],
                        'ORDER_ID' => $arWaitingOrder['order_id'],
                        'EMAIL' => $arWaitingOrder['email']
                    );

                    $event = new CEvent;
                    $event->Send("AB_PRODUCT_AVAILABLE", 's1', $emailFields, "N");
                }
            }
        }
    }
}