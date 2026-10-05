<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if (!empty($arResult['ITEMS'])) { ?>
    <div class="lm-catalogs-list-wrapper">
        <? foreach ($arResult['ITEMS'] as $item) { ?>
            <div class="lm-catalogs-list-element">
                <div class="lm-catalogs-list-element-picture">
                    <? if (is_readable($_SERVER['DOCUMENT_ROOT'].$item[$arParams['IMAGE']])) { ?>
                        <a href="<?= $item['DETAIL_URL'] ?>">
                            <img src="<?= $item['PREVIEW_IMAGE'] ?>" width="75" height="75" />
                        </a>
                    <? } ?>
                </div>
                <div class="lm-catalogs-list-element-media">
                    <a href="<?= $item['DETAIL_URL'] ?>"><?= $item['UF_TITLE'] ?></a>
                    <div class="lm-catalogs-list-element-props">
                        <? if (!empty($arParams['PROPS'])) { ?>
                            <ul class="props">
                                <? foreach ($arParams['PROPS'] as $prop) { ?>
                                    <? if (empty($item[$prop])) continue; ?>
                                    <li>
                                        <?= $arResult['FIELDS'][$prop]->GetTitle() ?>:
                                        <b><?= $item[$prop] ?></b>
                                    </li>
                                <? } ?>
                            </ul>
                        <? } ?>
                        <? if (!empty($arParams['SUBPROPS'])) { ?>
                            <? foreach ($arParams['SUBPROPS'] as $code => $props) { ?>
                                <? foreach ($item['PARAMS'][$code] as $arProps) { ?>
                                    <ul class='subprops'>
                                        <? foreach ($arProps as $pcode => $pvalue) { ?>
                                            <? if (!in_array($pcode, $props)) continue; ?>
                                            <? if (empty($pvalue)) continue; ?>
                                            <li>
                                                <?= $pvalue ?>
                                            </li>
                                        <? } ?>
                                    </ul>
                                <? } ?>
                            <? } ?>
                        <? } ?>
                    </div>
                    <div class="lm-catalogs-list-element-price">
                        <?= $item[$arParams['PRICE']] ?>
                    </div>
                </div>
            </div>
        <? } ?>
        
        <? if ($arResult['NAV']->IsNavPrint()) { ?>
            <div class="lm-catalogs-list-paginator">
                <hr/>
                <?= $arResult['NAV']->NavPrint(); ?>
            </div>
        <? } ?>
    </div>
<? } else { ?>
    <p><?= GetMessage('LM_CATALOGS_NO_ITEMS') ?></p>
<? } ?>
