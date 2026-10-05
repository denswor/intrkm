<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>



<? if (!empty($arResult['DEALER'])) { ?>
    <h3><?= $arResult['DEALER']['FIELDS']['NAME'] ?></h3>
    <table class="lm-auto-branches-branch-data">
        <tbody>
			<? if (in_array('branch', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['NAME'])) { ?>		
					<tr>
						<td class="field">
							<?= GetMessage('LM_AUTO_BRANCHES_NAME') . ': '?>
						</td>
						<td class="value">
							<?= $arResult['DEALER']['NAME'] ?>
						</td>
					</tr>
			<? } ?>
            <? if (in_array('address', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['address'])) { ?>				
                <tr>
                    <td class="field">
                        <?= GetMessage('LM_AUTO_BRANCHES_ADDRESS') . ': '?>
                    </td>
                    <td class="value">
                        <?= $arResult['DEALER']['PROPERTIES']['address']['VALUE']['TEXT'] ?>
                    </td>
                </tr>
            <? } ?>
            <? if (in_array('phones', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['phones'])) { ?>
                <tr>
                    <td class="field">
                        <?= GetMessage('LM_AUTO_BRANCHES_PHONES')  . ': '?>
                    </td>
                    <td class="value">
                        <? foreach ($arResult['DEALER']['PROPERTIES']['phones']['VALUE'] as $phone) { ?>
                            <?= $phone ?><br/>
                        <? } ?>
                    </td>
                </tr>
            <? } ?>
            <? if (in_array('email', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['email'])) { ?>
                <tr>
                    <td class="field">
                        <?= GetMessage('LM_AUTO_BRANCHES_EMAIL')  . ': '?>
                    </td>
                    <td class="value">
                        <?= $arResult['DEALER']['PROPERTIES']['email']['VALUE'] ?>
                    </td>
                </tr>
            <? } ?>
            <? if (in_array('description', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['description'])) { ?>
                <tr>
                    <td colspan="2" class="common">
                        <?= $arResult['DEALER']['PROPERTIES']['description']['VALUE'] ?>
                    </td>
                </tr>
            <? } ?>
            <? if (in_array('map', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['map'])) { ?>
                <tr>
                    <td colspan="2" class="common">
                        <?  // Карта.
                            $APPLICATION->IncludeComponent(
                                "bitrix:map.yandex.view",
                                ".default",
                                array(
                                    "INIT_MAP_TYPE" => "MAP",
                                    "MAP_DATA" => serialize($arResult['DEALER']['PROPERTIES']['map']['MAP_DATA']),
                                    "MAP_WIDTH" => "300",
                                    "MAP_HEIGHT" => "300",
                                    "CONTROLS" => array(
                                        "TOOLBAR",
                                        "ZOOM",
                                        "TYPECONTROL",
                                        "SCALELINE"
                                    ),
                                    "OPTIONS" => array(
                                        "ENABLE_SCROLL_ZOOM",
                                        "ENABLE_DBLCLICK_ZOOM",
                                        "ENABLE_DRAGGING"
                                    ),
                                    "MAP_ID" => "yamapdealer".$arResult['DEALER']['FIELDS']['ID']
                                ),
                                $component
                            );
                        ?>
                    </td>
                </tr>
            <? } ?>
        </tbody>
    </table>
<? } ?>