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
?>
<div class="catalog_tab_container">
	<div class="page_container">
		<div class="catalog-tab-list">
			<ul class="tabs">
				<li class="active"><a href="#hits">Хиты продаж</a></li>
				<li><a href="#new">Новинки</a></li>
				<li><a href="#sale">Распродажа и Акции</a></li>
			</ul>
			<div class="clearfix"></div>
			<div class="catalog-tab-container company-block-data">
				<div class="catalog-tab-item tab_hits active">
					<div class="article-slider-container" id="slider-hits">						
						1
					</div>
					<div class="clearfix"></div>
				</div>
				<div class="catalog-tab-item tab_new">
					<div class="article-slider-container" id="slider-new">						
						2
					</div>
					<div class="clearfix"></div>
				</div>
				<div class="catalog-tab-item tab_sale">
					<div class="article-slider-container" id="slider-sale">						
						3
					</div>
					<div class="clearfix"></div>
				</div>
			</div>	
		</div>	
	</div>
</div>