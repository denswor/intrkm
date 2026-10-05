<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div class="lm-catalogs-wrapper">
	<? if (!empty($arResult['CATALOGS'])) { ?>
		<ul class="catalogs">
			<? foreach ($arResult['CATALOGS'] as $catalog) { ?>
				<li>
					<a href="<?= $catalog['URL'] ?>"><?= htmlspecialchars($catalog['TITLE']) ?></a>
				</li>
			<? } ?>
		</ul>
	<? } ?>
</div>