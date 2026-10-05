<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if (!function_exists('showlist')) { ?>
	<? function showlist($elements, $depth, $current) { ?>
		<? if ($elements) { ?>
			<ul class="level-<?= $depth ?>">
				<? foreach ($elements as $element) { ?>
					<li>
						<? if ($current['id'] == $element['id']) { ?>
							<div class="line"></div>
							<div class="lm-catalogs-section-current"><?= $current['title'] ?></div>
							<div class="line"></div>
						<? } else { ?>
							<a href="<?= $element['url'] ?>"><?= $element['title'] ?></a>							
						<? } ?>
						
						<? if ($element['children'] && $element['selected']) { ?>
							<? showlist($element['children'], $depth + 1, $current) ?>
						<? } ?>
					</li>
				<? } ?>
			</ul>
		<? } ?>
	<? } ?>
<? } ?>

<div class="lm-catalogs-sections-wrapper">
	<h5 class="level-1"><?= $arResult['CATALOG']->getTitle() ?></h5>

	<? if (!empty($arResult['TREE'])) { ?>
		<? foreach ($arResult['TREE'] as $arItem) { ?>
			<div class="lm-catalogs-section-header">
				<div class="lm-catalogs-section">
					<a href="<?= $arItem['url'] ?>">
						<?= $arItem['title'] ?>
					</a>
				</div>
				<? if ($arItem['selected']) { ?>
					<? showlist($arItem['children'], 1, $arResult['CURRENT']) ?>
				<? } ?>
			</div>
		<? } ?>
	<? } ?>
</div>