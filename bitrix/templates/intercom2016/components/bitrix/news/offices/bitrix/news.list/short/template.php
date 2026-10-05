<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
?>
<?
if (sizeof($arResult['ITEMS']) < 1)
	return '';
?>
<h2 class="block_title">Другие магазины в городе</h2>
<div class="short_shop_container">
	<ul class="short_shop_list">
		<? foreach($arResult['ITEMS'] as $item):?>
			<li class="item">
				<h3><a href="<?=$item['DETAIL_PAGE_URL']?>"><?=$item['NAME']?></a></h3>
				
				<div class="photo"><a href="<?=$item['DETAIL_PAGE_URL']?>"><img src="<?=$item['DETAIL_PICTURE']['src']?>" alt="<?=$item['NAME']?>"></a></div>
				<div class="item_content">
					<ul class="catalog_item_props">
						<li>Адрес: <span><?=$item['PROPERTIES']['ADDRESS']['VALUE']?></span></li>
						<li>Телефон: <span><?=$item['PROPERTIES']['PHONE']['VALUE']?></span></li>
						<? if (!empty($mob_phone)):?>
						<li>Моб. телефон: <span><?=$mob_phone?></span>
						<? endif;?>
						
						<li>Режим работы:<br>
							<span><?=implode('<br>', $item['WORKING_HOURS'])?></span>
						</li>
					</ul>
					<div class="readmore"><a href="<?=$item['DETAIL_PAGE_URL']?>#saloon_map">Схема проезда</a></div>
				</div>
				<div class="clearfix"></div>
			</li>
		<? endforeach;?>
	</ul>
	<div class="clearfix"></div>	
</div>