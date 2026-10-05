<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<? if (!empty($arResult['ITEMS'])) { ?>
    <table width="100%">
        <tr>
            <td align="right" width="40%" class="adm-detail-content-cell-l">
                <?= GetMessage('LM_AUTO_BRANCHES_BRANCH') ?>:
            </td>
            <td class="adm-detail-content-cell-r" width="60%">
                <script>
                    $(document).ready(function() {
                        $('#ORDER_PROP_<?= $arResult['PROPERTIES']['BRANCH_ID'] ?>').change(function() {
                            var title = $('#ORDER_PROP_<?= $arResult['PROPERTIES']['BRANCH_ID'] ?> option:selected').text().trim();
                            $('#ORDER_PROP_<?= $arResult['PROPERTIES']['BRANCH_NAME'] ?>').val(title);
                        });
                    }); 
                </script>
                <div id="ORDER_PROP_<?= $arResult['PROPERTIES']['BRANCH_ID'] ?>">
                    <select id="ORDER_PROP_<?= $arResult['PROPERTIES']['BRANCH_ID'] ?>" name="ORDER_PROP_<?= $arResult['PROPERTIES']['BRANCH_ID'] ?>">
                        <? foreach ($arResult['ITEMS'] as $arBranch) { ?>
                            <option value="<?= $arBranch['ID'] ?>" <?= ($arResult['SELECTED_BRANCH_ID'] == $arBranch['ID']) ? ('selected') : ('') ?>>
                                <?= $arBranch['NAME'] ?>
                            </option>
                        <? } ?>
                    </select>
                    <input type="hidden" name="ORDER_PROP_<?= $arResult['PROPERTIES']['BRANCH_NAME'] ?>" id="ORDER_PROP_<?= $arResult['PROPERTIES']['BRANCH_NAME'] ?>" value="" />
                </div>
                <div id="wait_container_ORDER_PROP_<?= $arResult['PROPERTIES']['BRANCH_ID'] ?>" style="display: none;"></div>
            </td>
        </tr>
   </table>
<? } ?>