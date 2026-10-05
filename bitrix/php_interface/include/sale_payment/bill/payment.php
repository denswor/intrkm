<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();?><?
$ORDER_ID = IntVal($GLOBALS["SALE_INPUT_PARAMS"]["ORDER"]["ID"]);

function num2str($num) {
	$nul='ноль';
	$ten=array(
		array('','один','два','три','четыре','пять','шесть','семь', 'восемь','девять'),
		array('','одна','две','три','четыре','пять','шесть','семь', 'восемь','девять'),
	);
	$a20=array('десять','одиннадцать','двенадцать','тринадцать','четырнадцать' ,'пятнадцать','шестнадцать','семнадцать','восемнадцать','девятнадцать');
	$tens=array(2=>'двадцать','тридцать','сорок','пятьдесят','шестьдесят','семьдесят' ,'восемьдесят','девяносто');
	$hundred=array('','сто','двести','триста','четыреста','пятьсот','шестьсот', 'семьсот','восемьсот','девятьсот');
	$unit=array( // Units
		array('копейка' ,'копейки' ,'копеек',	 1),
		array('рубль'   ,'рубля'   ,'рублей'    ,0),
		array('тысяча'  ,'тысячи'  ,'тысяч'     ,1),
		array('миллион' ,'миллиона','миллионов' ,0),
		array('миллиард','милиарда','миллиардов',0),
	);
	//
	list($rub,$kop) = explode('.',sprintf("%015.2f", floatval($num)));
	$out = array();
	if (intval($rub)>0) {
		foreach(str_split($rub,3) as $uk=>$v) { // by 3 symbols
			if (!intval($v)) continue;
			$uk = sizeof($unit)-$uk-1; // unit key
			$gender = $unit[$uk][3];
			list($i1,$i2,$i3) = array_map('intval',str_split($v,1));
			// mega-logic
			$out[] = $hundred[$i1]; # 1xx-9xx
			if ($i2>1) $out[]= $tens[$i2].' '.$ten[$gender][$i3]; # 20-99
			else $out[]= $i2>0 ? $a20[$i3] : $ten[$gender][$i3]; # 10-19 | 1-9
			// units without rub & kop
			if ($uk>1) $out[]= morph($v,$unit[$uk][0],$unit[$uk][1],$unit[$uk][2]);
		} //foreach
	}
	else $out[] = $nul;
	$out[] = morph(intval($rub), $unit[1][0],$unit[1][1],$unit[1][2]); // rub
	$out[] = $kop.' '.morph($kop,$unit[0][0],$unit[0][1],$unit[0][2]); // kop
	return trim(preg_replace('/ {2,}/', ' ', join(' ',$out)));
}

/**
 * Склоняем словоформу
 * @ author runcore
 */
function morph($n, $f1, $f2, $f5) {
	$n = abs(intval($n)) % 100;
	if ($n>10 && $n<20) return $f5;
	$n = $n % 10;
	if ($n>1 && $n<5) return $f2;
	if ($n==1) return $f1;
	return $f5;
}
if (!function_exists('mb_ucfirst') && extension_loaded('mbstring'))
{
	/**
	 * mb_ucfirst - преобразует первый символ в верхний регистр
	 * @param string $str - строка
	 * @param string $encoding - кодировка, по-умолчанию UTF-8
	 * @return string
	 */
	function mb_ucfirst($str, $encoding='UTF-8')
	{
		$str = mb_ereg_replace('^[\ ]+', '', $str);
		$str = mb_strtoupper(mb_substr($str, 0, 1, $encoding), $encoding).
			   mb_substr($str, 1, mb_strlen($str), $encoding);
		return $str;
	}
}
if (!is_array($arOrder))
	$arOrder = CSaleOrder::GetByID($ORDER_ID);

$rsUser = CUser::GetByID($arOrder['USER_ID']);
$arUser = $rsUser->Fetch();

$month_list = array(
	1  => 'января',
	2  => 'февраля',
	3  => 'марта',
	4  => 'апреля',
	5  => 'мая', 
	6  => 'июня',
	7  => 'июля',
	8  => 'августа',
	9  => 'сентября',
	10 => 'октября',
	11 => 'ноября',
	12 => 'декабря'
);

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
	<title>Счет</title>
	<meta http-equiv="Content-Type" content="text/html; charset=<?=LANG_CHARSET?>">
	<style>
        :root {
            --height: 20px;
            --width: 35px;
        }
        * {
            font-family: 'Arial';
            font-size: 9pt;
        }
        .row {
            display: flex;
            flex-direction: row;
        }
        .td.border {
            border: 1px solid #333;
            padding: 2px;
            font-size:9pt;
        }
        .td[data-row='1'] {
            height: calc(var(--height) * 1);
        }
        .td[data-row='2'] {
            height: calc(var(--height) * 2);
        }
        .td[data-row='3'] {
            height: calc(var(--height) * 3);
        }
        .td[data-row='4'] {
            height: calc(var(--height) * 4);
        }
        .td[data-row='5'] {
            height: calc(var(--height) * 5);
        }
        .td[data-row='6'] {
            height: calc(var(--height) * 6);
        }
        .td[data-row='7'] {
            height: calc(var(--height) * 7);
        }
        .td[data-row='8'] {
            height: calc(var(--height) * 8);
        }
        .td[data-row='9'] {
            height: calc(var(--height) * 9);
        }
        .td[data-row='10'] {
            height: calc(var(--height) * 10);
        }

        .td[data-col='1'] {
            width: calc(var(--width) * 1);
        }
        .td[data-col='2'] {
            width: calc(var(--width) * 2);
        }
        .td[data-col='3'] {
            width: calc(var(--width) * 3);
        }
        .td[data-col='4'] {
            width: calc(var(--width) * 4);
        }
        .td[data-col='5'] {
            width: calc(var(--width) * 5);
        }
        .td[data-col='6'] {
            width: calc(var(--width) * 6);
        }
        .td[data-col='7'] {
            width: calc(var(--width) * 7);
        }
        .td[data-col='8'] {
            width: calc(var(--width) * 8);
        }
        .td[data-col='9'] {
            width: calc(var(--width) * 9);
        }
        .td[data-col='10'] {
            width: calc(var(--width) * 10);
        }
        .td[data-col='11'] {
            width: calc(var(--width) * 11);
        }
        .td[data-col='12'] {
            width: calc(var(--width) * 12);
        }
        .td[data-col='13'] {
            width: calc(var(--width) * 13);
        }
        .td[data-col='14'] {
            width: calc(var(--width) * 14);
        }
        .td[data-col='15'] {
            width: calc(var(--width) * 15);
        }
        .td[data-col='16'] {
            width: calc(var(--width) * 16);
        }
        .td[data-col='17'] {
            width: calc(var(--width) * 17);
        }
        .td[data-col='18'] {
            width: calc(var(--width) * 18);
        }
        .td[data-col='19'] {
            width: calc(var(--width) * 19);
        }
        .td[data-col='20'] {
            width: calc(var(--width) * 20);
        }
        .gap {
            height: 15px;
            display: block;
        }
        .td.title-pay {
            width: 688px;
            border-bottom: 3px solid #333;
            border-top: 0;
            border-left: 0;
            border-right: 0;
            display: flex;
            align-items: flex-end;
            font-size: 14pt;
            font-weight: 600;
        }
        .td.head {
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .column {
            width: 689px;
        }
        .print {
            width: 689px;
            margin-top: 3rem;
			margin-bottom: 5rem;
        }
    </style>
</head>
<body>
<?php
CModule::IncludeModule('iblock');
$dbBasket = CSaleBasket::GetList(
		array("NAME" => "ASC"),
		array("ORDER_ID" => $ORDER_ID)
);
$arOrder = CSaleOrder::GetByID($ORDER_ID);
$time = strtotime($arOrder['DATE_INSERT_FORMAT']);
$db_order = CSaleOrder::GetList(
	array("DATE_UPDATE" => "DESC"),
	array("ID" => $ORDER_ID)
);
$db_vals = CSaleOrderPropsValue::GetList(array(), array("ORDER_ID" => $ORDER_ID));
$arProps = [];
while ($arVals = $db_vals->Fetch()) {
	$arProps[$arVals['CODE']] = $arVals;
}

?>
	<div class="print">
        <div class="row">
            <div class="columns">
                <div class="td border" data-row="2" data-col="10" style="border-bottom-color: transparent;">ФИЛИАЛ ПАО "БАНК УРАЛСИБ" В Г. ЕКАТЕРИНБУРГ <br/>г. Екатеринбург</div>
                <div class="td border" data-row="1" data-col="10" style="border-top-color: transparent;">Банк получателя</div>
                <div class="row">
                    <div class="td border" data-row="1" data-col="1" style="border-right-color: transparent;">ИНН</div>
                    <div class="td border" data-row="1" data-col="4" style="border-left-color: transparent;">744707424119</div>
                    <div class="td border" data-row="1" data-col="1" style="border-right-color: transparent;">КПП</div>
                    <div class="td border" data-row="1" data-col="3" style="width: 122px; border-left-color: transparent;"></div>
                </div>
                <div class="td border" data-row="2" data-col="10" style="border-bottom-color: transparent;">ИП Малыш Роман Александрович</div>
                <div class="td border" data-row="1" data-col="10" style="height: 15px; border-top-color: transparent;">Получатель</div>
            </div>
            <div class="columns">
                <div class="td border" data-row="1" data-col="2">БИК</div>
                <div class="td border" data-row="2" data-col="2">Сч. №</div>
                <div class="td border" data-row="4" data-col="2" style="height: 87px;">Сч. №</div>
            </div>
            <div class="columns">
                <div class="td border" data-row="1" data-col="4">046577446</div>
                <div class="td border" data-row="2" data-col="4">30101810165770000446</div>
                <div class="td border" data-row="4" data-col="4" style="height: 87px;">40802810824130000261</div>
            </div>
            <div class="columns">
                <div class="td border" data-row="5" data-col="3" style="padding-top: 1rem; height: 109px;"><img src="/bank/qr.png" /></div>
                <div class="td border" data-row="2" data-col="3" style="text-align: center; height:34px;">Отсканируйте для оплаты</div>
            </div>
        </div>
        <div class="gap"></div>
        <div class="gap"></div>
        <div class="td title-pay" data-col="16" data-row="2">
            Счет на оплату № <?= $arOrder['ID'] ?> от <?= date('d', $time) ?> <?= $month_list[date('n', $time)] ?> <?= date('Y', $time) ?> г.
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="3" data-row="1">Поставщик<br>(Исполнитель)</div>
            <div class="td" data-col="17" data-row="1" style="font-weight: 600;">ИП Малыш Роман Александрович, ИНН 744707424119</div>
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="3" data-row="1">Покупатель<br>(Заказчик):</div>
            <div class="td" data-col="17" data-row="1" style="font-weight: 600;"><?= $arProps['CORP_NAME']['VALUE'] ?>, ИНН <?= $arProps['INN']['VALUE'] ?>, <?= $arProps['UR_ADDR']['VALUE'] ?>, тел.: <?= $arProps['PHONE']['VALUE'] ?></div>
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="3" data-row="1">Основание:</div>
            <div class="td" data-col="13" data-row="1"></div>
        </div>
        <div class="column">
			<div class="row">
                <div class="td border head" data-col="1" data-row="1">№</div>
                <div class="td border head" data-col="3" data-row="1">Артикул</div>
                <div class="td border head" data-col="6" data-row="1">Товары (работы, услуги)</div>
                <div class="td border head" data-col="2" data-row="1">Кол-во</div>
                <div class="td border head" data-col="1" data-row="1" style="width: 40px;">Ед.</div>
                <div class="td border head" data-col="3" data-row="1">Цена</div>
                <div class="td border head" data-col="3" data-row="1">Сумма</div>
            </div>
			<? $i = 1; ?>
			<? while ($arBasket = $dbBasket->Fetch()): ?>
			<?php $cml_article = CIBlockElement::GetProperty(33, $arBasket['PRODUCT_ID'], array("sort" => "asc"), Array("CODE"=>"CML2_ARTICLE"))->Fetch(); ?>
			<div class="row">
                <div class="td border" data-col="1" style="text-align: center;"><?= $i ?></div>
                <div class="td border" data-col="3"><?= $cml_article['VALUE'] ?></div>
                <div class="td border" data-col="6"><?= $arBasket['NAME'] ?></div>
                <div class="td border" data-col="2" style="text-align: right;"><?= $arBasket['QUANTITY'] ?></div>
                <div class="td border" data-col="1" style="width: 40px;"><?= $arBasket['MEASURE_NAME'] ?></div>
                <div class="td border" data-col="3" style="text-align: right;"><?= number_format($arBasket['PRICE'], 2, '.', ' ') ?></div>
                <div class="td border" data-col="3" style="text-align: right;"><?= number_format($arBasket['PRICE'] * $arBasket['QUANTITY'], 2, '.', ' ') ?></div>
            </div>
			<? $i++; ?>
			<? endwhile; ?>
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="18" data-row="1" style="text-align: right; font-weight: 600;">Итого:</div>
            <div class="td" data-col="2" data-row="1" style="text-align: right; font-weight: 600;"><?= number_format($arOrder['PRICE'], 2, '.', ' ') ?></div>
        </div>
        <div class="row">
            <div class="td" data-col="18" data-row="1" style="text-align: right; font-weight: 600;">Без налога (НДС):</div>
            <div class="td" data-col="2" data-row="1" style="text-align: right; font-weight: 600;">-</div>
        </div>
        <div class="row">
            <div class="td" data-col="18" data-row="1" style="text-align: right; font-weight: 600;">Всего к оплате:</div>
            <div class="td" data-col="2" data-row="1" style="text-align: right; font-weight: 600;"><?= number_format($arOrder['PRICE'], 2, '.', ' ') ?></div>
        </div>
        <div class="row">
            <div class="td" data-col="20" data-row="1">Всего наименований 6, на сумму <?= number_format($arOrder['PRICE'], 2, '.', ' ') ?> руб.</div>
        </div>
        <div class="row">
            <div class="td" data-col="20" data-row="1" style="font-weight: 600;"><?= mb_ucfirst(num2str($arOrder['PRICE'])); ?></div>
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="20" data-row="1" style="border-bottom: 3px solid #333;">Оплатить не позднее <?= date('d.m.Y', $time + 345600) ?></div>
        </div>
        <div class="gap"></div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="3" data-row="1">Предприниматель</div>
            <div class="td" data-col="17" data-row="1" style="border-bottom: 1px solid #333; text-align: right; border-bottom: 1px solid #333;">Малыш Р. А.</div>
        </div>
    </div>
</body>
</html>