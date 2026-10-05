<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<div id="lm-auto-branches">
    <h2><?= GetMessage('LM_AUTO_BRANCHES_CHANGE_BRANCH') ?></h2>
    <br/>
    
    <?  // Информация о филиале.
        $APPLICATION->IncludeComponent(
            "linemedia.autobranches:personal.dealer.show",
            ".default",
            array(
                "DEALER_ID" => $arResult['USER_BRANCH']
            )
        );
    ?>
    <hr/>
    
    <p><?= GetMessage('LM_AUTO_BRANCHES_CHANGE_BRANCH_NOTE') ?></p>
    
    <? if (!empty($arResult['ERRORS'])) { ?>
        <? foreach ($arResult['ERRORS'] as $error) { ?>
            <? ShowError($error) ?>
        <? } ?>
    <? } ?>
    
    <? if (!empty($arResult['SUCCESS'])) { ?>
        <? ShowMessage(array('TYPE' => 'OK', 'MESSAGE' => $arResult['SUCCESS'])) ?>
    <? } ?>
    
    <form method="post">
        <?= bitrix_sessid_post() ?>
        <select name="branch">
            <? foreach ($arResult['BRANCHES'] as $id => $branch) { ?>
                <option value="<?= $id ?>" <?= ($id == $arResult['USER_BRANCH']) ? ('selected') : ('') ?>>
                    <?= $branch->getField('NAME') ?>
                </option>
            <? } ?>
        </select>
        <input type="submit" value="<?= GetMessage('LM_AUTO_BRANCHES_SEND') ?>" />
    </form>
</div>