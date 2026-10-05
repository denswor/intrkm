<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div class="item">
	<? if (!empty($arResult['IMAGE'])) { ?>
		<a href="<?= $arResult['URL'] ?>">
			<img src="<?= $arResult['IMAGE'] ?>" title="<?= $arResult['TITLE'] ?>" />
		</a>
	<? } ?>
	<div class="name_block">
		<a href="<?= $arResult['URL'] ?>">
			<div class="name"><?= $arResult['TITLE'] ?></div>
		</a>
		<? if (!empty($arResult['PRICE_MIN'])) { ?>
			<div class="price">
				<?= GetMessage('LM_CATALOGS_FROM') ?> <?= $arResult['PRICE_MIN_FORMATTED'] ?>
			</div>
		<? } ?>
		<? if (!empty($arResult['PRICE_MAX'])) { ?>
			<div class="price">
				<?= GetMessage('LM_CATALOGS_TO') ?> <?= $arResult['PRICE_MAX_FORMATTED'] ?>
			</div>
		<? } ?>
	</div>
</div>