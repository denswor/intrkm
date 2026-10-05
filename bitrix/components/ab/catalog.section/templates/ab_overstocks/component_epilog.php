<?php

$APPLICATION->SetPageProperty('page_h1', $arResult['NAME']);

$compare_ids = array();
foreach($_SESSION['CATALOG_COMPARE_LIST'][ $arParams['IBLOCK_ID'] ]['ITEMS'] as $item)
{
    $compare_ids[] = $item['ID'];
}

foreach( $arResult['ID_LIST'] as $id )
{
    // кнопки Купить
    if($q = IsProductInBusket($id))
    {
        $buyoneclick = '';

        if(InGroup(UG_OPT))
        {
        $basket = '<div class="sub_buy optovik"><input type="button" value="В Корзине" class="add2basket" rel="'.$id.'" data-count="1" data-hide-window="0" / ></div>';

            $basket_small = '<div class="basket1 basket1-big"><input type="button" value="В КОРЗИНЕ" class="add2basket short" rel="'.$id.'" data-count="1" data-hide-window="0"></div>';
            $buyoneclick_small = '';
        }
        else{
        $basket = '<div class="sub_buy"><input type="button" value="В Корзине" class="add2basket" rel="'.$id.'" data-count="1" data-hide-window="1" / ></div>';

            if(InGroup(UG_OPT)){

                $basket_small = '<div class="basket1 basket1-big"><input type="button" value="В КОРЗИНЕ" class="add2basket short" rel="'.$id.'" data-count="1" data-hide-window="0"></div>';
                $buyoneclick_small = '';
            }
            else {
                $basket_small = '<div class="basket1"><input type="button" value="" class="add2basketsmall" rel="'.$id.'" data-count="1" data-hide-window="1" / ></div>';
                $buyoneclick_small = '<div class="buyoneclick_small"><div class="sub_buy3red sub_buy"><input type="button" value="В корзине" class="add2basketquick" rel="'.$id.'" data-count="1"  data-hide-window="1" / ></div></div>';
            }
        }
    }
    else
    {
        $basket = '<div class="sub_buy3"><input type="button" value="КУПИТЬ" class="add2basket" rel="'.$id.'" data-count="1"  data-hide-window="1" / ></div>';
		
		$buyoneclick = '<div class="buyoneclick" style="position: absolute; bottom: 38px; right: 0px;"><div class="sub_buy3red"><input type="button" value="Купить в один клик" class="add2basketquick" rel="'.$id.'" data-count="1"  data-hide-window="1" / ></div></div>';

        if(InGroup(UG_OPT))
        {
            $basket = '<div class="sub_buy3"><input type="button" value="В КОРЗИНУ" class="add2basket short " rel="'.$id.'" data-count="1"  data-hide-window="0" / ></div>';
            $buyoneclick = '';
        }

        if(InGroup(UG_OPT)){

            $basket_small = '<div class="basket basket-big"><input type="button" value="В КОРЗИНУ" class="add2basket short" rel="'.$id.'" data-count="1" data-hide-window="0"></div>';
            $buyoneclick_small = '';
        }
        else {
            $basket_small = '<div class="basket"><input type="button" value="" class="add2basketsmall" rel="'.$id.'" data-count="1" / ></div>';
            $buyoneclick_small = '<div class="buyoneclick_small"><div class="sub_buy3red"><input type="button" value="Купить в один клик" class="add2basketquick" rel="'.$id.'" data-count="1"  data-hide-window="1" / ></div></div>';

        }
    }

    $arResult['CACHED_TPL'] = str_replace('#BUY_ONECLICK_'.$id.'#', $buyoneclick, $arResult['CACHED_TPL']);
    $arResult['CACHED_TPL'] = str_replace('#BUY_ONECLICK_SMALL_'.$id.'#', $buyoneclick_small, $arResult['CACHED_TPL']);
    $arResult['CACHED_TPL'] = str_replace('#BUY_'.$id.'#', $basket, $arResult['CACHED_TPL']);
    $arResult['CACHED_TPL'] = str_replace('#BUY_SMALL_'.$id.'#', $basket_small, $arResult['CACHED_TPL']);

    // сравнение
    $compare = '<input type="checkbox" class="compare_checkbox" id="compare_'.$id.'" rel="'.$id.'" '.( in_array($id, $compare_ids) ? 'checked' : '').' > <label for="compare_'.$id.'">Сравнить</label>';
    $arResult['CACHED_TPL'] = str_replace('#COMPARE_'.$id.'#', $compare, $arResult['CACHED_TPL']);
}

// есть ли в compare_list элементы из этого инфоблока
$compare_cnt = 0;
foreach($_SESSION['CATALOG_COMPARE_LIST'][ $arParams['IBLOCK_ID'] ]['ITEMS'] as $item)
{
    if($item['IBLOCK_SECTION_ID'] == $arResult['ID']) $compare_cnt++;
}

if($compare_cnt > 0)
{
    $compare_link = '<span class="compare_result"><a class="compare_link" href="/catalog/compare.php?ajax&section='.$arResult['ID'].'">Результаты сравнения ('.$compare_cnt.')</a></span>';
}
else
{
    $compare_link = '<span class="compare_result inactive">Результаты сравнения</span>';
}

//*********** Количество товаров в корзине, если таковые имеются **********//
$key = 0;
foreach($arResult['ID_LIST'] as $id){
    if($key%2 == 0){
        if($q = IsProductInBusket($id)){
            $arResult['CACHED_TPL'] = str_replace('#IN_BASKET_'.$id.'#', intval($GLOBALS['AB_BASKET_ITEMS'][$id]), $arResult['CACHED_TPL']);
        }else{
            $arResult['CACHED_TPL'] = str_replace('#IN_BASKET_'.$id.'#', 0, $arResult['CACHED_TPL']);
        }
    }
    $key++;
}

$arResult['CACHED_TPL'] = str_replace('#COMPARE_RESULT#', $compare_link, $arResult['CACHED_TPL']);

print $arResult['CACHED_TPL'];
