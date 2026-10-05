<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

$GLOBALS[$arParams['PARAMS_NAME']] = array(
	'COUNT' => 12,
	'SORT' => array('SORT', 'ASC'),
	'TEMPLATE' => 'block',
);

$arData = array(
	'SORT' => array(
		'popularity' => array(
			'NAME' => 'По популярности',
			'VALUE' => array('SORT', 'ASC'),
		),
		'price_asc' => array(
			'NAME' => 'По возрастанию цены',
			'VALUE' => array('CATALOG_PRICE_3', 'ASC'),
		),
		'price_desc' => array(
			'NAME' => 'По убыванию цены',
			'VALUE' => array('CATALOG_PRICE_3', 'DESC'),
		),
		'name' => array(
			'NAME' => 'По названию',
			'VALUE' => array('NAME', 'ASC'),
		),
	),
	'COUNT' => array(
		12 => array(
			'NAME' => 12,
			'VALUE' => 12,
		),
		24 => array(
			'NAME' => 24,
			'VALUE' => 24,
		),
		48 => array(
			'NAME' => 48,
			'VALUE' => 48,
		),
	),
	'TEMPLATE' => array(
		'block' => array(
			'NAME' => 'Плитка',
			'VALUE' => 'block',
		),
		'line' => array(
			'NAME' => 'В строку',
			'VALUE' => 'line',
		),
	)
);
$arValues = array(
	'SORT' => 'popularity',
	'COUNT' => 12,
	'TEMPLATE' => 'block',
);

foreach ($arData as $Field => $d)
{
	if (!isset($_REQUEST[$Field]))
		$_REQUEST[$Field] = $APPLICATION->get_cookie($Field);
	
	if (!isset($_REQUEST[$Field]) || !isset($d[$_REQUEST[$Field]]))
		continue;
	
	$arValues[$Field] = $_REQUEST[$Field];
	$APPLICATION->set_cookie($Field, $_REQUEST[$Field]);
	
	$GLOBALS[$arParams['PARAMS_NAME']][$Field] = $d[$_REQUEST[$Field]]['VALUE'];
}

?>
<div class="catalog_element_navigate_container">
	<form method="get" id="catalog_element_form">
	<ul>
		<li>
			Вид: 
			<?
			foreach($arData['TEMPLATE'] as $k => $v):
			$url = '?'.DeleteParam(array("TEMPLATE"));
			$url.= '&TEMPLATE='.$k;
			?>
				<a href="<?=$url?>" title="<?=$v['NAME']?>" class="vid <?=$k?> <?=$k == $arValues['TEMPLATE']?' selected':''?>"><span></span></a>
			<? endforeach?>
		</li>
		<li>
			Сортировать: 
			<select name="SORT">
			<? foreach($arData['SORT'] as $k => $v):?>
				<option value="<?=$k?>"<?=$k == $arValues['SORT']?' selected':''?>><?=$v['NAME']?></option>
			<? endforeach?>
			</select>
		</li>
		
		<li class="compare">
			<?$APPLICATION->IncludeComponent(
				"bitrix:catalog.compare.list",
				"element_navigate",
				array(
					"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
					"IBLOCK_ID" => $arParams["IBLOCK_ID"],
					"NAME" => $arParams["COMPARE_NAME"],
					"DETAIL_URL" => $arParams["DETAIL_URL"],
					"COMPARE_URL" => $arParams["COMPARE_URL"],
					"ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
					"PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
				),
				$component,
				array("HIDE_ICONS" => "Y")
			);?>
		</li>
		
		<li class="count_elements">
			Товаров на странице: 
			<select name="COUNT">
				<? foreach($arData['COUNT'] as $k => $v):?>
				<option value="<?=$k?>"<?=$k == $arValues['COUNT']?' selected':''?>><?=$v['NAME']?></option>
				<? endforeach?>
			</select>
		</li>
	</ul>
	</form>
	<div class="clearfix"></div>	
</div>