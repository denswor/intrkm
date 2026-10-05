<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if (!empty($arResult['MANAGERS'])) { ?>
	<? foreach ($arResult['MANAGERS'] as $manager) { ?>
		<div class="lm-auto-branches-manager">
		    <? foreach ($manager as $code => $value) { ?>
		        <? if (in_array($code, array('ID', 'URL'))) continue; ?>
		        <span class="<?=$code?>">
	                <? if (in_array($code, array('PERSONAL_PHOTO', 'WORK_LOGO'))) { ?>
	                    <img src="<?= CFile::GetPath($value) ?>" />
	                <? } else { ?>
	                    <?= $value ?>
	                <? } ?>
		        </span>
		    <? } ?>
		</div>
		<? if (!empty($manager['URL'])) { ?>
		    <a href="<?= $manager['URL'] ?>"><?= GetMessage('LM_AUTO_GO_TO_MANAGER_PAGE') ?></a>
		<? } ?>
	<? } ?>
<? } ?>
