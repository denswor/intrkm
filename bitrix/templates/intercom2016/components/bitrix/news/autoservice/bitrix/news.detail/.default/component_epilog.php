<?php

if(!empty($arResult['PROPERTIES']['ALTER_TITLE_SERV']['VALUE'])) $APPLICATION->SetPageProperty("title", $arResult['PROPERTIES']['ALTER_TITLE_SERV']['VALUE']);

//устонавливаем description && keywords
$APPLICATION->SetPageProperty('keywords', $arResult['PROPERTIES']['KEYWORDS']['VALUE']);
$APPLICATION->SetPageProperty('description', $arResult['PROPERTIES']['DESCRIPTION']['VALUE']);