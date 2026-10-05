<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!empty($arResult['DEALER']['PROPERTIES']['map'])) {
    
    list($lat, $lon) = explode(',', $arResult['DEALER']['PROPERTIES']['map']['VALUE']);
    
    $yandex = array(
        'yandex_lat' => $lat,
        'yandex_lon' => $lon,
        'yandex_scale' => 14,
        'PLACEMARKS' => array(
            array(
                'LAT'   => $lat,
                'LON'   => $lon,
                'TEXT'  => $arResult['DEALER']['FIELDS']['NAME'].' '.$arResult['DEALER']['PROPERTIES']['address']['VALUE']['TEXT'],
            )
        )
    );
    
    $arResult['DEALER']['PROPERTIES']['map']['MAP_DATA'] = $yandex;
}