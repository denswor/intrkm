<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$FIELDCODE = 'appliance';

/*
 * ID элемента.
 */
$ID = (int) $_REQUEST['ID'];



if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

$arResult = array();

$arResult['APPLIANCE'] = false;

$arResult['CATALOG_CODE'] = (string) $arParams['CATALOG_CODE'];
$arParams['ID'] = intval($arParams['ID']);
$arResult['ID'] = $arParams['ID'];

if (!$arParams['CACHE_TIME']) {
    $arParams['CACHE_TIME'] = 0;
}

/*
 * Класс применимости.
 */
$car_filter = new Linemedia\Catalogs\CarFilter();

/*
 * Установка каталога.
 */
//if (!empty($arParams['CATALOG'])) {
//    $catalog = new Linemedia\Catalogs\Catalog($arParams['CATALOG']);
//
//    if ($catalog->isExists()) {
//        $appliance->setCatalog($catalog);
//    }
//}

$this->InitComponentTemplate();

// Подключение jQuery.
CUtil::InitJSCore(array('jquery'));

$cache = new CPHPCache();
//if ($cache->InitCache($arParams['CACHE_TIME'], 'appliance-component-'.$arResult['CATALOG_CODE'])) {
//    $arResult['FILTER'] = $cache->GetVars();
//} else {
    try {
        $arResult['FILTER'] = array();
        try {
            //$arResult['FILTER']['gearbox'] = $car_filter->getDistinct('gearbox');
            $arResult['FILTER']['year_start'] = $car_filter->getDistinct('year_start');
            $arResult['FILTER']['year_end'] = $car_filter->getDistinct('year_end');
            //$arResult['FILTER']['car_drive_type'] = $car_filter->getDistinct('car_drive_type');
            $arResult['FILTER']['body'] = $car_filter->getDistinct('body');
            $arResult['FILTER']['fuel'] = $car_filter->getDistinct('fuel');
        } catch(Exception $e) {

        }


        if(is_object($arParams['CATALOG'])) {

            /** @var $catalog Linemedia\Catalogs\Catalog */
            $catalog = $arParams['CATALOG'];

            $result = $catalog->getElementMultipleProperty($arResult['ID'], $FIELDCODE, array()); // 'limit' => $limit, 'offset' => $offset));

            while($row = $result->fetch()) {

                if(!is_array($arResult['APPLIANCE'])) {
                    // fix keys order
                    $arResult['APPLIANCE'] = array(
                        'modification' => array(),
                        'model' => array(),
                        'brand' => array(),
                    );
                }

                $appl_fields = array(
                    'brand_id' => $row['brand_id'],
                    'model_id' => $row['model_id'],
                    'modification_id' => $row['modification_id'],
                );
                if(intval($row['modification_id']) > 0) {
                    $arResult['APPLIANCE']['modification'][] = $appl_fields;
                } else if(intval($row['model_id']) > 0) {
                    $arResult['APPLIANCE']['model'][] = $appl_fields;
                } else if(intval($row['brand_id']) > 0) {
                    $arResult['APPLIANCE']['brand'][] = $appl_fields;
                }
            }

            $debug = true;
        }

    } catch (Exception $e) {
        ShowError($e->getMessage());
        return;
    }
    //$cache->EndDataCache($arResult['FILTER']);

    $arResult['DISABLED_MESSAGE'] = GetMessage('LM_CATALOGS_EXT_APPLIANCE_DISABLED');
    $arResult['DISABLED_MESSAGE'] = str_replace('#CODE#', $arResult['CATALOG_CODE'], $arResult['DISABLED_MESSAGE']);
    $arResult['DISABLED_MESSAGE'] = str_replace('#ID#', $arResult['ID'], $arResult['DISABLED_MESSAGE']);

    $this->IncludeComponentTemplate();
//}
?>