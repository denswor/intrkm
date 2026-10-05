<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if (!empty($arResult['DEALER'])) { ?>

            <? if (in_array('address', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['address'])) { ?>
                <span class="address">
                        <?= $arResult['DEALER']['PROPERTIES']['address']['VALUE']['TEXT'] ?>
                </span>
            <? } ?>
            <? if (in_array('phones', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['phones'])) { ?>
				<span class="phones">
                        <? foreach ($arResult['DEALER']['PROPERTIES']['phones']['VALUE'] as $phone) { ?>
                            <?= $phone ?><br/>
                        <? } ?>
                </span>
	<? } ?>
            <? if (in_array('email', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['email'])) { ?>
	                <span class="email">
                        <?= $arResult['DEALER']['PROPERTIES']['email']['VALUE'] ?>
                    </span>
            <? } ?>
            <? if (in_array('description', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['description'])) { ?>
	                <span class="description">
                        <?= $arResult['DEALER']['PROPERTIES']['description']['VALUE'] ?>
					</span>
            <? } ?>
            <? if (in_array('map', $arParams['SHOW_PARAMS']) && !empty($arResult['DEALER']['PROPERTIES']['map'])) { ?>
	                <span class="map">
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
					</span>
            <? } ?>
<? } ?>