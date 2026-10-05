<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div class="lm-auto-branches-manager">
    <? if (!empty($arResult['MANAGERS'])) { ?>
        <? foreach ($arResult['MANAGERS'] as $manager) { ?>
            <table cellpadding="5">
                <tbody>
                    <? foreach ($manager as $code => $value) { ?>
                        <? if (in_array($code, array('ID', 'URL'))) continue; ?>
                        <tr>
                            <td align="right"><?= GetMessage('LM_AUTO_FIELD_' . $code)  . ':'?>&nbsp;</td>
                            <td>
                                <? if (in_array($code, array('PERSONAL_PHOTO', 'WORK_LOGO'))) { ?>
                                    <img src="<?= CFile::GetPath($value) ?>" />
                                <? } else { ?>
                                    <b><?= $value ?></b>
                                <? } ?>
                            </td>
                        </tr>
                    <? } ?>
                </tbody>
            </table>
            <? if (!empty($manager['URL'])) { ?>
                <a href="<?= $manager['URL'] ?>"><?= GetMessage('LM_AUTO_GO_TO_MANAGER_PAGE') ?></a>
            <? } ?>
        <? } ?>
    <? } ?>
</div>