<?php

$arResult['MARKA'] = car::getUserCarMarka();
$arResult['CAR'] = car::getUserCar();

$this->IncludeComponentTemplate();