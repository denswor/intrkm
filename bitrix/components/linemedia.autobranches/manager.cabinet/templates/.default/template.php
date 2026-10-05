<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<div id="lm-auto-branches-manager-cabinet">
    
    <form method="post" id="lm-auto-branches-form-id">
        <p><?= GetMessage('LM_AUTO_BRANCHES_CHOOSE') ?>:<br/></p>
        <select name="BRANCH_ID" id="lm-auto-branches-select-id">
            <option> - </option>
            <? foreach ($arResult['BRANCHES'] as $branchID => $branch) { ?>
                <option value="<?= $branchID ?>" <?= ($branchID == $arParams['BRANCH_ID']) ? ('selected') : ('') ?>>
                    <?= $branch->getField('NAME') ?>
                </option>
            <? } ?>
        </select>
    </form>
    
    <? if (!empty($arResult['BRANCH'])) { ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="change" />
            <input type="hidden" name="BRANCH_ID" value="<?= $arResult['BRANCH']['FIELDS']['ID'] ?>" />
        
            <h3><?= $arResult['BRANCH']['FIELDS']['NAME'] ?></h3>
        
            <table class="table table-bordered">
                <tbody>
                    <? $code = 'city'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_CITY') ?>:
                            </td>
                            <td class="value">
                                <div class="fields-<?= $code ?>">
                                    <? if (!empty($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'])) { ?>
                                        <? foreach ($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'] as $value) { ?>
                                            <div class="item">
                                                <input type="text" name="<?= $code ?>[]" value="<?= $value ?>" rel="<?= $code ?>" /><br/>
                                            </div>
                                        <? } ?>
                                    <? } else { ?>
                                        <div class="item">
                                            <input type="text" name="<?= $code ?>[]" value="" rel="<?= $code ?>" /><br/>
                                        </div>
                                    <? } ?>
                                </div>
                                <input type="button" class="add" value="<?= GetMessage('LM_AUTO_BRANCHES_ADD') ?>" rel="<?= $code ?>" />
                            </td>
                        </tr>
                    <? } ?>
                    
                    <? /*
                    <? $code = 'map'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_MAP') ?>:
                            </td>
                            <td class="value">
                                <?
                                    $APPLICATION->IncludeComponent(
                                        'bitrix:map.yandex.search',
                                        '',
                                        array(
                                            'MAP_HEIGHT' => 300,
                                            'MAP_WIDTH' => 300,
                                        ),
                                        $component
                                    );
                                ?>
                            </td>
                        </tr>
                    <? } ?>
                    */ ?>
                    
                    <? $code = 'address'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_ADDRESS') ?>:
                            </td>
                            <td class="value">
                                <?  // Редактор
                                    $APPLICATION->IncludeComponent(
                                        "bitrix:fileman.light_editor",
                                        "",
                                        array(
                                            "CONTENT" => $arResult['BRANCH']['PROPERTIES'][$code]['VALUE'],
                                            "INPUT_NAME" => $code,
                                            "INPUT_ID" => $code,
                                            "WIDTH" => "80%",
                                            "HEIGHT" => "200px",
                                            "RESIZABLE" => "N",
                                        )
                                    );
                                ?>
                            </td>
                        </tr>
                    <? } ?>
                    
                    <? $code = 'phones'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_PHONES') ?>:
                            </td>
                            <td class="value">
                                <div class="fields-<?= $code ?>">
                                    <? if (!empty($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'])) { ?>
                                        <? foreach ($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'] as $value) { ?>
                                            <div class="item">
                                                <input type="text" name="<?= $code ?>[]" value="<?= $value ?>" rel="<?= $code ?>" /><br/>
                                            </div>
                                        <? } ?>
                                    <? } else { ?>
                                        <div class="item">
                                            <input type="text" name="<?= $code ?>[]" value="" rel="<?= $code ?>" /><br/>
                                        </div>
                                    <? } ?>
                                </div>
                                <input type="button" class="add" value="<?= GetMessage('LM_AUTO_BRANCHES_ADD') ?>" rel="<?= $code ?>" />
                            </td>
                        </tr>
                    <? } ?>
                    
                    <? $code = 'email'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_EMAIL') ?>:
                            </td>
                            <td class="value">
                                <input type="text" name="<?= $code ?>" value="<?= $arResult['BRANCH']['PROPERTIES'][$code]['VALUE'] ?>" />
                            </td>
                        </tr>
                    <? } ?>
                    
                    <? $code = 'domains'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_DOMAINS') ?>:
                            </td>
                            <td class="value">
                                <div class="fields-<?= $code ?>">
                                    <? if (!empty($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'])) { ?>
                                        <? foreach ($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'] as $value) { ?>
                                            <div class="item">
                                                <input type="" name="<?= $code ?>[]" value="<?= $value ?>" rel="<?= $code ?>" /><br/>
                                            </div>
                                        <? } ?>
                                    <? } else { ?>
                                        <div class="item">
                                            <input type="text" name="<?= $code ?>[]" value="" rel="<?= $code ?>" /><br/>
                                        </div>
                                    <? } ?>
                                </div>
                                <input type="button" class="add" value="<?= GetMessage('LM_AUTO_BRANCHES_ADD') ?>" rel="<?= $code ?>" />
                            </td>
                        </tr>
                    <? } ?>
                    
                    <? $code = 'description'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_DESCRIPTION') ?>:
                            </td>
                            <td class="value">
                                <?  // Редактор
                                    $APPLICATION->IncludeComponent(
                                        "bitrix:fileman.light_editor",
                                        "",
                                        array(
                                            "CONTENT" => $arResult['BRANCH']['PROPERTIES'][$code]['VALUE'],
                                            "INPUT_NAME" => $code,
                                            "INPUT_ID" => $code,
                                            "WIDTH" => "80%",
                                            "HEIGHT" => "200px",
                                            "RESIZABLE" => "N",
                                        )
                                    );
                                ?>
                            </td>
                        </tr>
                    <? } ?>
                    
                    <? $code = 'logo'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_LOGO') ?>:
                            </td>
                            <td class="value">
                                <div class="logo">
                                    <? if (!empty($arResult['BRANCH']['PROPERTIES']['logo']['VALUE'])) { ?>
                                        <? $src = CFile::GetPath($arResult['BRANCH']['PROPERTIES']['logo']['VALUE']) ?>
                                        <img class="logo" src="<?= $src ?>" width="100" height="100" />
                                        <input type="checkbox" name="logo-del" value="Y" title="<?= GetMessage('LM_AUTO_BRANCHES_DELETE') ?>" />
                                    <? } ?>
                                </div>
                                <br/>
                                <input type="file" name="<?= $code ?>" />
                            </td>
                        </tr>
                    <? } ?>
                    
                    <? $code = 'margin'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_MARGIN') ?>:
                            </td>
                            <td class="value">
                                <div class="fields-<?= $code ?>">
                                    <? if (!empty($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'])) { ?>
                                        <? foreach ($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'] as $i => $value) { ?>
                                            <div class="item">
                                                <select name="<?= $code ?>[VALUE][]" value="-1">
                                                    <option>(<?= GetMessage('LM_AUTO_BRANCHES_NO') ?>)</option>
                                                    <? foreach ($arResult['SUPPLIERS'] as $supplier_id => $supplier) { ?>
                                                        <option value="<?= $supplier_id ?>" <?= ($supplier_id == $value) ? ('selected') : ('') ?>>
                                                            <?= $supplier['NAME'] ?>
                                                        </option>
                                                    <? } ?>
                                                </select>
                                                <? $value = $arResult['BRANCH']['PROPERTIES'][$code]['DESCRIPTION'][$i] ?>
                                                <input type="text" name="<?= $code ?>[DESCRIPTION][]" value="<?= $value ?>" rel="<?= $code ?>" />
                                                <br/>
                                            </div>
                                        <? } ?>
                                    <? } else { ?>
                                        <div class="item">
                                            <select name="<?= $code ?>[VALUE][]" value="-1">
                                                <option>(<?= GetMessage('LM_AUTO_BRANCHES_NO') ?>)</option>
                                                <? foreach ($arResult['SUPPLIERS'] as $supplier_id => $supplier) { ?>
                                                    <option value="<?= $supplier_id ?>" <?= ($supplier_id == $value) ? ('selected') : ('') ?>>
                                                        <?= $supplier['NAME'] ?>
                                                    </option>
                                                <? } ?>
                                            </select>
                                            <input type="text" name="<?= $code ?>[DESCRIPTION][]" value="" rel="<?= $code ?>" />
                                            <br/>
                                        </div>
                                    <? } ?>
                                </div>
                                <input type="button" class="add" value="<?= GetMessage('LM_AUTO_BRANCHES_ADD') ?>" rel="<?= $code ?>" />
                            </td>
                        </tr>
                    <? } ?>
                    
                    <? $code = 'margin_type'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_MARGIN_TYPE') ?>:
                            </td>
                            <td class="value">
                                <div class="fields-<?= $code ?>">
                                    <select name="<?= $code ?>">
                                        <? foreach ($arResult['MARGIN_TYPES'] as $id => $value) { ?>
                                            <option value="<?= $id ?>" <?= ($id == $arResult['BRANCH']['PROPERTIES'][$code]['VALUE_ENUM_ID']) ? ('selected') : ('') ?>>
                                                <?= $value ?>
                                            </option>
                                        <? } ?>
                                    </select>
                                </div>
                            </td>
                        </tr>
                    <? } ?>
                    
                    <? $code = 'delivery_time'; ?>
                    <? if (!in_array($code, $arParams['HIDE_FIELDS'])) { ?>
                        <tr>
                            <td class="field">
                                <?= GetMessage('LM_AUTO_BRANCHES_FIELD_DELIVERY_TIME') ?>:
                            </td>
                            <td class="value">
                                <div class="fields-<?= $code ?>">
                                    <? if (!empty($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'])) { ?>
                                        <? foreach ($arResult['BRANCH']['PROPERTIES'][$code]['VALUE'] as $i => $value) { ?>
                                            <div class="item">
                                                <select name="<?= $code ?>[VALUE][]" value="-1">
                                                    <option>(<?= GetMessage('LM_AUTO_BRANCHES_NO') ?>)</option>
                                                    <? foreach ($arResult['SUPPLIERS'] as $supplier_id => $supplier) { ?>
                                                        <option value="<?= $supplier_id ?>" <?= ($supplier_id == $value) ? ('selected') : ('') ?>>
                                                            <?= $supplier['NAME'] ?>
                                                        </option>
                                                    <? } ?>
                                                </select>
                                                <? $value = $arResult['BRANCH']['PROPERTIES'][$code]['DESCRIPTION'][$i] ?>
                                                <input type="text" name="<?= $code ?>[DESCRIPTION][]" value="<?= $value ?>" rel="<?= $code ?>" />
                                                <br/>
                                            </div>
                                        <? } ?>
                                    <? } else { ?>
                                        <div class="item">
                                            <select name="<?= $code ?>[VALUE][]" value="-1">
                                                <option>(<?= GetMessage('LM_AUTO_BRANCHES_NO') ?>)</option>
                                                <? foreach ($arResult['SUPPLIERS'] as $supplier_id => $supplier) { ?>
                                                    <option value="<?= $supplier_id ?>" <?= ($supplier_id == $value) ? ('selected') : ('') ?>>
                                                        <?= $supplier['NAME'] ?>
                                                    </option>
                                                <? } ?>
                                            </select>
                                            <input type="text" name="<?= $code ?>[DESCRIPTION][]" value="" rel="<?= $code ?>" />
                                            <br/>
                                        </div>
                                    <? } ?>
                                </div>
                                <input type="button" class="add" value="<?= GetMessage('LM_AUTO_BRANCHES_ADD') ?>" rel="<?= $code ?>" />
                            </td>
                        </tr>
                    <? } ?>
                    
                </tbody>
            </table>
            <input type="submit" value="<?= GetMessage('LM_AUTO_BRANCHES_SAVE') ?>" />
        </form>
    <? } ?>
</div>