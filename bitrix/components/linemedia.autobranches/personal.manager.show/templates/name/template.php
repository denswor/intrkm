<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div class="lm-auto-branches-manager">
    <? if (!empty($arResult['MANAGERS'])) { ?>
        <? foreach ($arResult['MANAGERS'] as $manager) { ?>
            <? if (!empty($manager['URL'])) { ?>
                <a href="<?= $manager['URL'] ?>"><?= $manager['NAME'] ?> <?= $manager['LAST_NAME'] ?></a>
            <? } else { ?>
                <span><?= $manager['NAME'] ?> <?= $manager['LAST_NAME'] ?></span>
            <? } ?>
        <? } ?>
    <? } ?>
</div>