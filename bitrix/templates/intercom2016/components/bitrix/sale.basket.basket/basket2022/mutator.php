<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc,
    Bitrix\Sale\PriceMaths,
    Bitrix\Main\Application,
    Bitrix\Main\Web\Cookie;
use Luxar\Basket\Item;

/**
 *
 * This file modifies result for every request (including AJAX).
 * Use it to edit output result for "{{ mustache }}" templates.
 *
 * @var array $result
 */

$mobileColumns = isset($this->arParams['COLUMNS_LIST_MOBILE'])
	? $this->arParams['COLUMNS_LIST_MOBILE']
	: $this->arParams['COLUMNS_LIST'];
$mobileColumns = array_fill_keys($mobileColumns, true);

$result['BASKET_ITEM_RENDER_DATA'] = array();

$fullSumm = 0;
$discountSumm = 0;

\Bitrix\Main\Loader::includeModule('luxar.basket');

$CURRENT_SHOP = Application::getInstance()->getContext()->getRequest()->getCookie("CURRENT_SHOP");
$DELIVERY = Application::getInstance()->getContext()->getRequest()->getCookie("DELIVERY");
if (!$DELIVERY) {
    $DELIVERY = 5;
}

$GLOBALS['OTSUTSTVUET_TEXT'] = 'Отсутствует <span>в выбранном магазине</span>';

if ($DELIVERY == 8) {
    $CURRENT_SHOP = Item::$MAIN_STORE;
    $GLOBALS['OTSUTSTVUET_TEXT'] = 'Доставка товара<span>не возможна</span>';
}

$canOrder = true;


$hasPromo = false;
$arPromo = false;
$popupedPromo = [];
if (isset($_SESSION['popupedPromo'])) {
    $popupedPromo = $_SESSION['popupedPromo'];
}

$promoList = getPromoList();

foreach ($this->basketItems as $row)
{
    $arElement = CIBlockElement::GetList(
        [],
        ['ID' => $row['PRODUCT_ID']],
        false, false,
        ['ID', 'NAME', 'PROPERTY_OLD_PRICE', 'QUANTITY', 'PROPERTY_ID']
    )->Fetch();

    if (!empty($arElement['PROPERTY_OLD_PRICE_VALUE']) && $arElement['PROPERTY_OLD_PRICE_VALUE'] > $row['PRICE']) {

        $row['FULL_PRICE'] = $arElement['PROPERTY_OLD_PRICE_VALUE'];
        $row['FULL_PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($row['FULL_PRICE'], 'RUB');

        $row['SUM_FULL_PRICE'] = $row['FULL_PRICE'] * $row['QUANTITY'];
        $row['SUM_FULL_PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($row['SUM_FULL_PRICE'], 'RUB');

        $row['DISCOUNT_PRICE'] = $arElement['PROPERTY_OLD_PRICE_VALUE'] - $row['PRICE'];
        $row['DISCOUNT_PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($row['DISCOUNT_PRICE'], 'RUB');

        $row['SUM_DISCOUNT_PRICE'] = $row['DISCOUNT_PRICE'] * $row['QUANTITY'];
        $row['SUM_DISCOUNT_PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($row['SUM_DISCOUNT_PRICE'], 'RUB');

        $fullSumm+=  $row['SUM_FULL_PRICE'];
        $discountSumm+= $row['SUM_DISCOUNT_PRICE'];
    }
    else {
        $fullSumm+= $row['PRICE'] * $row['QUANTITY'];
    }

    $row['SUM_FULL_PRICE_FORMATED'] = str_replace('руб', '<span>руб</span>', $row['SUM_FULL_PRICE_FORMATED']);
    $row['FULL_PRICE_FORMATED'] = str_replace('руб', '<span>руб</span>', $row['FULL_PRICE_FORMATED']);
    $row['PRICE_FORMATED'] = str_replace('руб', '<span>руб</span>', $row['PRICE_FORMATED']);
    $row['DISCOUNT_PRICE_FORMATED'] = str_replace('руб', '<span>руб</span>', $row['DISCOUNT_PRICE_FORMATED']);
    $row['SUM'] = str_replace('руб', '<span>руб</span>', $row['SUM']);

    $bItem = Item::get($row['PRODUCT_ID']);
    $privezem = 0;


    if ($DELIVERY == 5) {
        if (!empty($CURRENT_SHOP)) {
            $amount = $bItem['AMOUNT'][$CURRENT_SHOP];
            $max = $bItem['AMOUNT'][$CURRENT_SHOP];
            $in_nal = $amount > 0 && $amount >= $row['QUANTITY'];

            if ($bItem['AMOUNT'][Item::$MAIN_STORE] > 0) {
                $max+= $bItem['AMOUNT'][Item::$MAIN_STORE];
                $privezem = $bItem['AMOUNT'][Item::$MAIN_STORE];
            }

            if (!$in_nal && !$privezem && $row['DELAY'] != 'Y') {
                $canOrder = false;
            }
        }
        else {
            $amount = $bItem['MAX'];
            $max = $bItem['MAX'];

            if ($bItem['AMOUNT'][3] > 0)
                $max+= $bItem['AMOUNT'][3];

            $in_nal = $bItem['MAX'] > 0;
        }
    }
    elseif ($DELIVERY == 8) {

        // Включая все склады
        /*$amount = $arElement['QUANTITY'];
        $max = $arElement['QUANTITY'];*/

        // Только WMS
        $amount = $bItem['AMOUNT'][3];
        $max = $amount;

        $in_nal = $amount >= $row['QUANTITY'];

        if (!$in_nal && !$privezem && $row['DELAY'] != 'Y') {
            $canOrder = false;
        }
    }


    $row['AVAILABLE_QUANTITY'] = $max;

	$rowData = array(
		'ID' => $row['ID'],
        'KOD' => trim($arElement['PROPERTY_ID_VALUE']),
		'PRODUCT_ID' => $row['PRODUCT_ID'],
		'NAME' => isset($row['~NAME']) ? $row['~NAME'] : $row['NAME'],
		'QUANTITY' => $row['QUANTITY'],
		'PROPS' => $row['PROPS'],
		'PROPS_ALL' => $row['PROPS_ALL'],
		'HASH' => $row['HASH'],
		'SORT' => $row['SORT'],
		'DETAIL_PAGE_URL' => $row['DETAIL_PAGE_URL'],
		'CURRENCY' => $row['CURRENCY'],
		'DISCOUNT_PRICE_PERCENT' => $row['DISCOUNT_PRICE_PERCENT'],
		'DISCOUNT_PRICE_PERCENT_FORMATED' => $row['DISCOUNT_PRICE_PERCENT_FORMATED'],
		'SHOW_DISCOUNT_PRICE' => (float)$row['DISCOUNT_PRICE'] > 0,
		'PRICE' => $row['PRICE'],
		'PRICE_FORMATED' => $row['PRICE_FORMATED'],
		'FULL_PRICE' => $row['FULL_PRICE'],
		'FULL_PRICE_FORMATED' => $row['FULL_PRICE_FORMATED'],
		'DISCOUNT_PRICE' => $row['DISCOUNT_PRICE'],
		'DISCOUNT_PRICE_FORMATED' => $row['DISCOUNT_PRICE_FORMATED'],
		'SUM_PRICE' => $row['SUM_VALUE'],
		'SUM_PRICE_FORMATED' => $row['SUM'],
		'SUM_FULL_PRICE' => $row['SUM_FULL_PRICE'],
		'SUM_FULL_PRICE_FORMATED' => $row['SUM_FULL_PRICE_FORMATED'],
		'SUM_DISCOUNT_PRICE' => $row['SUM_DISCOUNT_PRICE'],
		'SUM_DISCOUNT_PRICE_FORMATED' => $row['SUM_DISCOUNT_PRICE_FORMATED'],
		'MEASURE_RATIO' => isset($row['MEASURE_RATIO']) ? $row['MEASURE_RATIO'] : 1,
		'MEASURE_TEXT' => $row['MEASURE_TEXT'],
		'AVAILABLE_QUANTITY' => $row['AVAILABLE_QUANTITY'],
		'CHECK_MAX_QUANTITY' => $row['CHECK_MAX_QUANTITY'],
		'MODULE' => $row['MODULE'],
		'PRODUCT_PROVIDER_CLASS' => $row['PRODUCT_PROVIDER_CLASS'],
		'NOT_AVAILABLE' => $row['NOT_AVAILABLE'] === true,
		'DELAYED' => $row['DELAY'] === 'Y',
		'SKU_BLOCK_LIST' => array(),
		'COLUMN_LIST' => array(),
		'SHOW_LABEL' => false,
		'LABEL_VALUES' => array(),
		'BRAND' => isset($row[$this->arParams['BRAND_PROPERTY'].'_VALUE'])
			? $row[$this->arParams['BRAND_PROPERTY'].'_VALUE']
			: '',

        'ITEM_IN_NAL' => $in_nal,
        'ITEM_AMOUNT' => $amount,

        'ITEM_IS_PRIVEZEM' => $privezem > 0,
        'ITEM_PRIVEZEM' => $privezem,
        'MAX' => $max,
        'HIDDEN_PLUS' => $row['QUANTITY'] >= $max,
        'HIDDEN_MINUS' => $row['QUANTITY'] == 1,
	);


	// show price including ratio
	if ($rowData['MEASURE_RATIO'] != 1)
	{
		$price = PriceMaths::roundPrecision($rowData['PRICE'] * $rowData['MEASURE_RATIO']);
		if ($price != $rowData['PRICE'])
		{
			$rowData['PRICE'] = $price;
			$rowData['PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($price, $rowData['CURRENCY'], true);
		}

		$fullPrice = PriceMaths::roundPrecision($rowData['FULL_PRICE'] * $rowData['MEASURE_RATIO']);
		if ($fullPrice != $rowData['FULL_PRICE'])
		{
			$rowData['FULL_PRICE'] = $fullPrice;
			$rowData['FULL_PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($fullPrice, $rowData['CURRENCY'], true);
		}

		$discountPrice = PriceMaths::roundPrecision($rowData['DISCOUNT_PRICE'] * $rowData['MEASURE_RATIO']);
		if ($discountPrice != $rowData['DISCOUNT_PRICE'])
		{
			$rowData['DISCOUNT_PRICE'] = $discountPrice;
			$rowData['DISCOUNT_PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($discountPrice, $rowData['CURRENCY'], true);
		}
	}

	$rowData['SHOW_PRICE_FOR'] = (float)$rowData['QUANTITY'] !== (float)$rowData['MEASURE_RATIO'];

	$hideDetailPicture = false;

	if (!empty($row['PREVIEW_PICTURE_SRC']))
	{
		$rowData['IMAGE_URL'] = $row['PREVIEW_PICTURE_SRC'];
	}
	elseif (!empty($row['DETAIL_PICTURE_SRC']))
	{
		$hideDetailPicture = true;
		$rowData['IMAGE_URL'] = $row['DETAIL_PICTURE_SRC'];
	}

	if (!empty($row['SKU_DATA']))
	{
		$propMap = array();

		foreach($row['PROPS'] as $prop)
		{
			$propMap[$prop['CODE']] = !empty($prop['~VALUE']) ? $prop['~VALUE'] : $prop['VALUE'];
		}

		$notSelectable = true;

		foreach ($row['SKU_DATA'] as $skuBlock)
		{
			$skuBlockData = array(
				'ID' => $skuBlock['ID'],
				'CODE' => $skuBlock['CODE'],
				'NAME' => $skuBlock['NAME']
			);

			$isSkuSelected = false;
			$isImageProperty = false;

			if (count($skuBlock['VALUES']) > 1)
			{
				$notSelectable = false;
			}

			foreach ($skuBlock['VALUES'] as $skuItem)
			{
				if ($skuBlock['TYPE'] === 'S' && $skuBlock['USER_TYPE'] === 'directory')
				{
					$valueId = $skuItem['XML_ID'];
				}
				elseif ($skuBlock['TYPE'] === 'E')
				{
					$valueId = $skuItem['ID'];
				}
				else
				{
					$valueId = $skuItem['NAME'];
				}

				$skuValue = array(
					'ID' => $skuItem['ID'],
					'NAME' => $skuItem['NAME'],
					'SORT' => $skuItem['SORT'],
					'PICT' => !empty($skuItem['PICT']) ? $skuItem['PICT']['SRC'] : false,
					'XML_ID' => !empty($skuItem['XML_ID']) ? $skuItem['XML_ID'] : false,
					'VALUE_ID' => $valueId,
					'PROP_ID' => $skuBlock['ID'],
					'PROP_CODE' => $skuBlock['CODE']
				);

				if (
					!empty($propMap[$skuBlockData['CODE']])
					&& ($propMap[$skuBlockData['CODE']] == $skuItem['NAME'] || $propMap[$skuBlockData['CODE']] == $skuItem['XML_ID'])
				)
				{
					$skuValue['SELECTED'] = true;
					$isSkuSelected = true;
				}

				$skuBlockData['SKU_VALUES_LIST'][] = $skuValue;
				$isImageProperty = $isImageProperty || !empty($skuItem['PICT']);
			}

			if (!$isSkuSelected && !empty($skuBlockData['SKU_VALUES_LIST'][0]))
			{
				$skuBlockData['SKU_VALUES_LIST'][0]['SELECTED'] = true;
			}

			$skuBlockData['IS_IMAGE'] = $isImageProperty;

			$rowData['SKU_BLOCK_LIST'][] = $skuBlockData;
		}
	}

	if ($row['NOT_AVAILABLE'])
	{
		foreach ($rowData['SKU_BLOCK_LIST'] as $blockKey => $skuBlock)
		{
			if (!empty($skuBlock['SKU_VALUES_LIST']))
			{
				if ($notSelectable)
				{
					foreach ($skuBlock['SKU_VALUES_LIST'] as $valueKey => $skuValue)
					{
						$rowData['SKU_BLOCK_LIST'][$blockKey]['SKU_VALUES_LIST'][0]['NOT_AVAILABLE_OFFER'] = true;
					}
				}
				elseif (!isset($rowData['SKU_BLOCK_LIST'][$blockKey + 1]))
				{
					foreach ($skuBlock['SKU_VALUES_LIST'] as $valueKey => $skuValue)
					{
						if ($skuValue['SELECTED'])
						{
							$rowData['SKU_BLOCK_LIST'][$blockKey]['SKU_VALUES_LIST'][$valueKey]['NOT_AVAILABLE_OFFER'] = true;
						}
					}
				}
			}
		}
	}

	if (!empty($result['GRID']['HEADERS']) && is_array($result['GRID']['HEADERS']))
	{
		$skipHeaders = [
			'NAME' => true,
			'QUANTITY' => true,
			'PRICE' => true,
			'PREVIEW_PICTURE' => true,
			'SUM' => true,
			'PROPS' => true,
			'DELETE' => true,
			'DELAY' => true,
		];

		foreach ($result['GRID']['HEADERS'] as &$value)
		{
			if (
				empty($value['id'])
				|| isset($skipHeaders[$value['id']])
				|| ($hideDetailPicture && $value['id'] === 'DETAIL_PICTURE'))
			{
				continue;
			}

			if ($value['id'] === 'DETAIL_PICTURE')
			{
				$value['name'] = Loc::getMessage('SBB_DETAIL_PICTURE_NAME');

				if (!empty($row['DETAIL_PICTURE_SRC']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => array(
							array(
								'IMAGE_SRC' => $row['DETAIL_PICTURE_SRC'],
								'IMAGE_SRC_2X' => $row['DETAIL_PICTURE_SRC_2X'],
								'IMAGE_SRC_ORIGINAL' => $row['DETAIL_PICTURE_SRC_ORIGINAL'],
								'INDEX' => 0
							)
						),
						'IS_IMAGE' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif ($value['id'] === 'PREVIEW_TEXT')
			{
				$value['name'] = Loc::getMessage('SBB_PREVIEW_TEXT_NAME');

				if ($row['PREVIEW_TEXT_TYPE'] === 'text' && !empty($row['PREVIEW_TEXT']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => $row['PREVIEW_TEXT'],
						'IS_TEXT' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif ($value['id'] === 'TYPE')
			{
				$value['name'] = Loc::getMessage('SBB_PRICE_TYPE_NAME');

				if (!empty($row['NOTES']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => isset($row['~NOTES']) ? $row['~NOTES'] : $row['NOTES'],
						'IS_TEXT' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif ($value['id'] === 'DISCOUNT')
			{
				$value['name'] = Loc::getMessage('SBB_DISCOUNT_NAME');

				if ($row['DISCOUNT_PRICE_PERCENT'] > 0 && !empty($row['DISCOUNT_PRICE_PERCENT_FORMATED']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => $row['DISCOUNT_PRICE_PERCENT_FORMATED'],
						'IS_TEXT' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif ($value['id'] === 'WEIGHT')
			{
				$value['name'] = Loc::getMessage('SBB_WEIGHT_NAME');

				if (!empty($row['WEIGHT_FORMATED']))
				{
					$rowData['COLUMN_LIST'][] = array(
						'CODE' => $value['id'],
						'NAME' => $value['name'],
						'VALUE' => $row['WEIGHT_FORMATED'],
						'IS_TEXT' => true,
						'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
					);
				}
			}
			elseif (!empty($row[$value['id'].'_SRC']))
			{
				$i = 0;

				foreach ($row[$value['id'].'_SRC'] as &$image)
				{
					$image['INDEX'] = $i++;
				}

				$rowData['COLUMN_LIST'][] = array(
					'CODE' => $value['id'],
					'NAME' => $value['name'],
					'VALUE' => $row[$value['id'].'_SRC'],
					'IS_IMAGE' => true,
					'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
				);
			}
			elseif (!empty($row[$value['id'].'_DISPLAY']))
			{
				$rowData['COLUMN_LIST'][] = array(
					'CODE' => $value['id'],
					'NAME' => $value['name'],
					'VALUE' => $row[$value['id'].'_DISPLAY'],
					'IS_TEXT' => true,
					'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
				);
			}
			elseif (!empty($row[$value['id'].'_LINK']))
			{
				$linkValues = array();

				foreach ($row[$value['id'].'_LINK'] as $index => $link)
				{
					$linkValues[] = array(
						'LINK' => $link,
						'IS_LAST' => !isset($row[$value['id'].'_LINK'][$index + 1])
					);
				}

				$rowData['COLUMN_LIST'][] = array(
					'CODE' => $value['id'],
					'NAME' => $value['name'],
					'VALUE' => $linkValues,
					'IS_LINK' => true,
					'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
				);
			}
			elseif (!empty($row[$value['id']]))
			{
				$rawValue = isset($row['~'.$value['id']]) ? $row['~'.$value['id']] : $row[$value['id']];
				$isHtml = !empty($row[$value['id'].'_HTML']);

				$rowData['COLUMN_LIST'][] = array(
					'CODE' => $value['id'],
					'NAME' => $value['name'],
					'VALUE' => $rawValue,
					'IS_TEXT' => !$isHtml,
					'IS_HTML' => $isHtml,
					'HIDE_MOBILE' => !isset($mobileColumns[$value['id']])
				);
			}
		}

		unset($value);
	}

	if (!empty($row['LABEL_ARRAY_VALUE']))
	{
		$labels = array();

		foreach ($row['LABEL_ARRAY_VALUE'] as $code => $value)
		{
			$labels[] = array(
				'NAME' => $value,
				'HIDE_MOBILE' => !isset($this->arParams['LABEL_PROP_MOBILE'][$code])
			);
		}

		$rowData['SHOW_LABEL'] = true;
		$rowData['LABEL_VALUES'] = $labels;
	}

	$result['BASKET_ITEM_RENDER_DATA'][] = $rowData;
}


foreach ($promoList as $promo) {
    if ($promo['PRICE'] <= $fullSumm) {

        foreach ($result['BASKET_ITEM_RENDER_DATA'] as $row) {

            if ( $promo['ELEMENT_CODES']) {
                $hasPromo = true;
                $arPromo = $promo;

                if (in_array($promo['ID'], $popupedPromo)) {
                    $hasPromo = false;
                }
                else {
                    $popupedPromo[] = $promo['ID'];
                    $_SESSION['popupedPromo'] = $popupedPromo;
                }


            }
        }
    }
}

$newBasket = [];
$sort = 0;
foreach ($result['BASKET_ITEM_RENDER_DATA'] as $row) {
    if ($row['DELAYED'] != 'Y' && $row['ITEM_IN_NAL']) {
        $row['SORT'] = $sort+= 10;
        $newBasket[] = $row;
    }
}
foreach ($result['BASKET_ITEM_RENDER_DATA'] as $row) {
    if ($row['DELAYED'] != 'Y' && !$row['ITEM_IN_NAL']) {
        $row['SORT'] = $sort+= 10;
        $newBasket[] = $row;
    }
}
foreach ($result['BASKET_ITEM_RENDER_DATA'] as $row) {
    if ($row['DELAYED'] == 'Y') {
        $row['SORT'] = $sort+= 10;
        $newBasket[] = $row;
    }
}
$result['BASKET_ITEM_RENDER_DATA'] = $newBasket;

/*usort($result['BASKET_ITEM_RENDER_DATA'], function ($a, $b) {

    if ((int)$a['ITEM_IN_NAL'] == (int)$b['ITEM_IN_NAL']) {
        return 0;
    }
    return ((int)$a['ITEM_IN_NAL'] < (int)$b['ITEM_IN_NAL']) ?  1 : -1;
});*/

//$result['PRICE_WITHOUT_DISCOUNT'] = CCurrencyLang::CurrencyFormat($fullSumm, 'RUB');
//$result['DISCOUNT_PRICE_FORMATED'] = CCurrencyLang::CurrencyFormat($discountSumm, 'RUB');
//$result['DISCOUNT_PRICE_ALL'] = $discountSumm;

$totalData = array(
	'DISABLE_CHECKOUT' => (int)$result['ORDERABLE_BASKET_ITEMS_COUNT'] === 0 || !$canOrder,
	'PRICE' => $result['allSum'],
	'PRICE_FORMATED' => str_replace('руб', '<span>руб</span>', $result['allSum_FORMATED']),
	'PRICE_WITHOUT_DISCOUNT_FORMATED' => str_replace('руб', '<span>руб</span>', $result['PRICE_WITHOUT_DISCOUNT']),
	'CURRENCY' => $result['CURRENCY'],
    'DISCOUNT_PRICE_FORMATED' => str_replace('руб', '<span>руб</span>', $result['DISCOUNT_PRICE_FORMATED']),
    'SHOW_OLD_PRICE' => false,

    'WITH_CONFIRM' => $DELIVERY == 5?true:false,

    'HAS_PROMO' => $hasPromo,
    'AR_PROMO_IMG' => $arPromo['BANNER_CART'],
    'AR_PROMO_SRC' => $arPromo['DETAIL_PAGE_URL'],
);


if ($result['DISCOUNT_PRICE_ALL'] > 0)
{
	$totalData['DISCOUNT_PRICE_FORMATED'] = str_replace('руб', '<span>руб</span>', $result['DISCOUNT_PRICE_FORMATED']);
    $totalData['SHOW_OLD_PRICE'] = true;
}


if ($result['allWeight'] > 0)
{
	$totalData['WEIGHT_FORMATED'] = $result['allWeight_FORMATED'];
}

if ($this->priceVatShowValue === 'Y')
{
	$totalData['SHOW_VAT'] = true;
	$totalData['VAT_SUM_FORMATED'] = $result['allVATSum_FORMATED'];
	$totalData['SUM_WITHOUT_VAT_FORMATED'] = $result['allSum_wVAT_FORMATED'];
}

if ($this->hideCoupon !== 'Y' && !empty($result['COUPON_LIST']))
{
	$totalData['COUPON_LIST'] = $result['COUPON_LIST'];
	
	foreach ($totalData['COUPON_LIST'] as &$coupon)
	{
		if ($coupon['JS_STATUS'] === 'ENTERED')
		{
			$coupon['CLASS'] = 'danger';
		}
		elseif ($coupon['JS_STATUS'] === 'APPLYED')
		{
			$coupon['CLASS'] = 'muted';
		}
		else
		{
			$coupon['CLASS'] = 'danger';
		}
	}
}

if ($CURRENT_SHOP) {

    $row = CIBlockElement::GetList(
        [],
        [
            'IBLOCK_ID' => 8,
            'ACTIVE' => 'Y',
            '=PROPERTY_STORE_ID' => $CURRENT_SHOP,
        ], false, false,
        [
            'ID', 'NAME', 'PREVIEW_PICTURE', 'PROPERTY_ADDRESS',
            'PROPERTY_PHONE', 'PROPERTY_WORKING_HOURS',
            'PROPERTY_LOCATION'
        ]
    )->Fetch();
    if ($row){
        $row['PREVIEW_PICTURE'] = CFile::GetFileArray($row['PREVIEW_PICTURE']);

        $totalData['SHOP_NAME'] = $row['NAME'];
        $totalData['SHOP_PICTURE'] = $row['PREVIEW_PICTURE']['SRC'];
        $totalData['SHOP_PHONE'] = $row['PROPERTY_PHONE_VALUE'];
        $totalData['SHOP_ADDRESS'] = $row['PROPERTY_ADDRESS_VALUE'];
        $totalData['SHOP_TIME'] = $row['PROPERTY_WORKING_HOURS_VALUE'];
    }
}

$result['TOTAL_RENDER_DATA'] = $totalData;

$result['NEED_RELOAD_DELIVERY'] = false;
if ($DELIVERY == 8 && $totalData['PRICE'] < 3000) {
    $result['NEED_RELOAD_DELIVERY'] = true;
}
