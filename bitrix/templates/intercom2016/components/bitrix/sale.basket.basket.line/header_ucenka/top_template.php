<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();?>

<div class="bx-hdr-profile">
	<div class="bx-basket-block">
		<a href="<?=$arParams['PATH_TO_BASKET']?>">
		<? if ($arParams['SHOW_NUM_PRODUCTS'] == 'Y' && ($arResult['NUM_PRODUCTS'] > 0 || $arParams['SHOW_EMPTY_VALUES'] == 'Y')):?>
			<span class="num-poducts"><?=$arResult['NUM_PRODUCTS']?></span>
		<? endif?>
		<? if ($arParams['SHOW_TOTAL_PRICE'] == 'Y'):?>
			<span>
				<?
				if ($arResult['NUM_PRODUCTS'] > 0 || $arParams['SHOW_EMPTY_VALUES'] == 'Y'):
					$arResult['TOTAL_PRICE'] = str_replace(' руб', '', $arResult['TOTAL_PRICE']);
					$arResult['TOTAL_PRICE'].= ' <span class="currency">руб</span>';
				?>
					<strong><?=$arResult['TOTAL_PRICE']?></strong>
				<? endif?>
			</span>
		<? endif?>
		</a>
	</div>
</div>
