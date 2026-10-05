<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div class="lm-catalogs-sections-wrapper">
    <? if (!empty($arResult['CURRENT'])) { ?>
        <h5><?= $arResult['CURRENT']['UF_TITLE'] ?></h5>
	<? } ?>

    <div class="lm-catalogs-sections-list">
        <? if ($arResult['ITEMS']) { ?>
            <? foreach ($arResult['ITEMS'] as $arItem) { ?>
                <div class="lm-catalogs-section">
                    <a href="<?= $arItem['SECTION_URL'] ?>">
                        <?= $arItem['UF_TITLE'] ?>
                    </a>
                </div>
            <? } ?>
        <? } ?>
    </div>
</div>