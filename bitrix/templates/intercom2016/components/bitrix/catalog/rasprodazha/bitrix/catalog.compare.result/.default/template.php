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

$isAjax = ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["ajax_action"]) && $_POST["ajax_action"] == "Y");
?>
<div class="bx_compare content_container" id="bx_catalog_compare_block"><?
if ($isAjax)
	$APPLICATION->RestartBuffer();
?>
<div class="compare_header">
	<div class="left_block">
		<div class="title">Список параметров товаров</div>
		
		<a class="btn<?=($arResult["DIFFERENT"]?' btn-white':''); ?>" href="<?=$arResult['COMPARE_URL_TEMPLATE'].'&DIFFERENT=N'; ?>" rel="nofollow"><?=GetMessage("CATALOG_ALL_CHARACTERISTICS")?></a><br>
		<a class="btn<?=(!$arResult["DIFFERENT"]?' btn-white':''); ?>" href="<?=$arResult['COMPARE_URL_TEMPLATE'].'&DIFFERENT=Y'; ?>" rel="nofollow"><?=GetMessage("CATALOG_ONLY_DIFFERENT")?></a>
	</div>
	<div class="right_block">
		<div class="compare_header_scroller">
			<table class="data-table">
				<tr>
<?
foreach($arResult["ITEMS"] as &$arElement):

	?>
	<td valign="top">
		<div class="compare_element_container">
			<a onclick="CatalogCompareObj.MakeAjaxAction('<?=CUtil::JSEscape($arElement['~DELETE_URL'])?>'); return false;" href="#" class="element_delete"></a>
			<div class="element_title">
				<a href="<?=$arElement["DETAIL_PAGE_URL"]?>" title="<?=$arElement['NAME']?>"><?=TruncateText($arElement['NAME'], 50)?></a>
			</div>
			<div class="element_image">
			<?
			$img = '/bitrix/templates/intercom2016/components/bitrix/catalog/catalog/bitrix/catalog.element/.default/images/no_photo.png';
			$el = CIBlockElement::GetList(
				array(),
				array('ID' => $arElement['ID']),
				false,false,
				array('ID', 'PREVIEW_PICTURE', 'DETAIL_PICTURE')
			)->Fetch();
			if (!empty($el['PREVIEW_PICTURE']))
			{
				$i = CFile::GetFileArray($el['PREVIEW_PICTURE']);
				$img = $i['SRC'];
			}
			elseif (!empty($el['DETAIL_PICTURE']))
			{
				$i = CFile::GetFileArray($el['DETAIL_PICTURE']);
				$img = $i['SRC'];
			}
			?>
				<a href="<?=$arElement["DETAIL_PAGE_URL"]?>"><img src="<?=$img?>" height="80" alt=""></a>
			</div>
			<div class="element_price">
				<?
				if (isset($arElement['MIN_PRICE']) && is_array($arElement['MIN_PRICE']))
				{
					$arElement['MIN_PRICE']['PRINT_DISCOUNT_VALUE'] = str_replace(' руб', '', $arElement['MIN_PRICE']['PRINT_DISCOUNT_VALUE']);
					$arElement['MIN_PRICE']['PRINT_DISCOUNT_VALUE'].= ' <span>руб</span>';
						
					echo $arElement['MIN_PRICE']['PRINT_DISCOUNT_VALUE'];
				}
				else
					echo '&nbsp;';
				?>
			</div>
			<div class="clearfix"></div>
			<div class="buy_btn">
				<? if($arElement["CAN_BUY"]):?>
				<noindex><a class="btn btn-black" href="<?=CUtil::JSEscape($arElement['ADD_URL'])?>" rel="nofollow">В корзину</a></noindex>
				<? elseif(!empty($arResult["PRICES"]) || is_array($arElement["PRICE_MATRIX"])):?>
				<?=GetMessage("CATALOG_NOT_AVAILABLE")?>
				<? endif;?>
			</div>
		</div>
	</td>
<?
endforeach;
?>
				</tr>
			</table>
		</div>
	</div>
	<div class="clearfix"></div>
</div>

<div class="table_compare">
	<div class="left_block">
		<table class="data-table">
<?
if (!empty($arResult["SHOW_OFFER_FIELDS"]))
{
	foreach ($arResult["SHOW_OFFER_FIELDS"] as $code => $arProp)
	{
		$showRow = true;
		if ($arResult['DIFFERENT'])
		{
			$arCompare = array();
			foreach($arResult["ITEMS"] as &$arElement)
			{
				$Value = $arElement["OFFER_FIELDS"][$code];
				if(is_array($Value))
				{
					sort($Value);
					$Value = implode(" / ", $Value);
				}
				$arCompare[] = $Value;
			}
			unset($arElement);
			$showRow = (count(array_unique($arCompare)) > 1);
		}
		if ($showRow)
		{
		?>
		<tr>
			<? foreach($arResult["ITEMS"] as &$arElement)
			{
			?>
			<td>
				<div class="key_container"><?=(is_array($arElement["OFFER_FIELDS"][$code])? implode("/ ", $arElement["OFFER_FIELDS"][$code]): $arElement["OFFER_FIELDS"][$code])?></div>
			</td>
			<?
			}
			unset($arElement);
			?>
		</tr>
		<?
		}
	}
}

if (!empty($arResult["SHOW_PROPERTIES"]))
{
	foreach ($arResult["SHOW_PROPERTIES"] as $code => $arProperty)
	{
		$showRow = true;
		if ($arResult['DIFFERENT'])
		{
			$arCompare = array();
			foreach($arResult["ITEMS"] as &$arElement)
			{
				$arPropertyValue = $arElement["DISPLAY_PROPERTIES"][$code]["VALUE"];
				if (is_array($arPropertyValue))
				{
					sort($arPropertyValue);
					$arPropertyValue = implode(" / ", $arPropertyValue);
				}
				$arCompare[] = $arPropertyValue;
			}
			unset($arElement);
			$showRow = (count(array_unique($arCompare)) > 1);
		}

		if ($showRow)
		{
			?>
			<tr>
				<td><div class="key_container"><?=$arProperty["NAME"]?></div></td>
			</tr>
		<?
		}
	}
}

if (!empty($arResult["SHOW_OFFER_PROPERTIES"]))
{
	foreach($arResult["SHOW_OFFER_PROPERTIES"] as $code=>$arProperty)
	{
		$showRow = true;
		if ($arResult['DIFFERENT'])
		{
			$arCompare = array();
			foreach($arResult["ITEMS"] as &$arElement)
			{
				$arPropertyValue = $arElement["OFFER_DISPLAY_PROPERTIES"][$code]["VALUE"];
				if(is_array($arPropertyValue))
				{
					sort($arPropertyValue);
					$arPropertyValue = implode(" / ", $arPropertyValue);
				}
				$arCompare[] = $arPropertyValue;
			}
			unset($arElement);
			$showRow = (count(array_unique($arCompare)) > 1);
		}
		if ($showRow)
		{
		?>
		<tr>
			<td><div class="key_container"><?=$arProperty["NAME"]?></div></td>
		</tr>
		<?
		}
	}
}
?>
		</table>
	</div>
	<div class="right_block">
		<table class="data-table">
<?
if (!empty($arResult["SHOW_OFFER_FIELDS"]))
{
	foreach ($arResult["SHOW_OFFER_FIELDS"] as $code => $arProp)
	{
		$showRow = true;
		if ($arResult['DIFFERENT'])
		{
			$arCompare = array();
			foreach($arResult["ITEMS"] as &$arElement)
			{
				$Value = $arElement["OFFER_FIELDS"][$code];
				if(is_array($Value))
				{
					sort($Value);
					$Value = implode(" / ", $Value);
				}
				$arCompare[] = $Value;
			}
			unset($arElement);
			$showRow = (count(array_unique($arCompare)) > 1);
		}
		if ($showRow)
		{
		?>
		<tr>
			<?foreach($arResult["ITEMS"] as &$arElement)
			{
			?>
			<td>
				<?=(is_array($arElement["OFFER_FIELDS"][$code])? implode("/ ", $arElement["OFFER_FIELDS"][$code]): $arElement["OFFER_FIELDS"][$code])?>
			</td>
			<?
			}
			unset($arElement);
			?>
		</tr>
		<?
		}
	}
}

if (!empty($arResult["SHOW_PROPERTIES"]))
{
	foreach ($arResult["SHOW_PROPERTIES"] as $code => $arProperty)
	{
		$showRow = true;
		if ($arResult['DIFFERENT'])
		{
			$arCompare = array();
			foreach($arResult["ITEMS"] as &$arElement)
			{
				$arPropertyValue = $arElement["DISPLAY_PROPERTIES"][$code]["VALUE"];
				if (is_array($arPropertyValue))
				{
					sort($arPropertyValue);
					$arPropertyValue = implode(" / ", $arPropertyValue);
				}
				$arCompare[] = $arPropertyValue;
			}
			unset($arElement);
			$showRow = (count(array_unique($arCompare)) > 1);
		}

		if ($showRow)
		{
			?>
			<tr>
				<? foreach($arResult["ITEMS"] as &$arElement)
				{
					if (empty($arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]))
						$arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"] = '-';
					?>
					<td>
						<div class="value_container">
						<?=(is_array($arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"])? implode("/ ", $arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]): $arElement["DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"])?>
						</div>
					</td>
				<?
				}
				unset($arElement);
				?>
			</tr>
		<?
		}
	}
}

if (!empty($arResult["SHOW_OFFER_PROPERTIES"]))
{
	foreach($arResult["SHOW_OFFER_PROPERTIES"] as $code=>$arProperty)
	{
		$showRow = true;
		if ($arResult['DIFFERENT'])
		{
			$arCompare = array();
			foreach($arResult["ITEMS"] as &$arElement)
			{
				$arPropertyValue = $arElement["OFFER_DISPLAY_PROPERTIES"][$code]["VALUE"];
				if(is_array($arPropertyValue))
				{
					sort($arPropertyValue);
					$arPropertyValue = implode(" / ", $arPropertyValue);
				}
				$arCompare[] = $arPropertyValue;
			}
			unset($arElement);
			$showRow = (count(array_unique($arCompare)) > 1);
		}
		if ($showRow)
		{
		?>
		<tr>
			<td><?=$arProperty["NAME"]?></td>
			<?foreach($arResult["ITEMS"] as &$arElement)
			{
			?>
			<td>
				<?=(is_array($arElement["OFFER_DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"])? implode("/ ", $arElement["OFFER_DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"]): $arElement["OFFER_DISPLAY_PROPERTIES"][$code]["DISPLAY_VALUE"])?>
			</td>
			<?
			}
			unset($arElement);
			?>
		</tr>
		<?
		}
	}
}
?>
		</table>
	</div>
</div>
<script>
var hs = [];
$.each($('.table_compare .right_block .data-table tr'), function(index_tr, value_tr){
	
	hs[index_tr] = 0;
	
	$.each($(value_tr).find('td'), function(index_td, value_td){
		
		var h = $(value_td).children('div.value_container').height();
		if (h > hs[index_tr])
			hs[index_tr] = h;		
	});
});
$.each($('.table_compare .left_block .data-table tr'), function(index_tr, value_tr){
	if (hs[index_tr] !== undefined)
		$(value_tr).find('td .key_container').height(hs[index_tr]);
});
$(".compare_header .compare_header_scroller").scroll(function(){
	$(".table_compare .right_block").scrollLeft($(".compare_header .compare_header_scroller").scrollLeft());
	//$(".compare_second .compare_left").scrollTop($(".compare_first .compare_scroller").scrollTop());
});
</script>
<?
if ($isAjax)
{
	die();
}
?>
</div>
<script type="text/javascript">
	var CatalogCompareObj = new BX.Iblock.Catalog.CompareClass("bx_catalog_compare_block");
</script>