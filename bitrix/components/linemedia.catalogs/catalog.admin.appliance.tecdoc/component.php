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
if(!$ID) $ID = $arResult['ID'];

if (!$arParams['CACHE_TIME']) {
    $arParams['CACHE_TIME'] = 0;
}

/*
 * Класс применимости.
 */
$car_filter = new Linemedia\Catalogs\CarFilter();

$this->InitComponentTemplate();

// Подключение jQuery.
CUtil::InitJSCore(array('jquery'));

try {

    /** @var $catalog Linemedia\Catalogs\Catalog */
    $catalog = $arParams['CATALOG'];
    if(!$catalog) {
        $catalog = new Linemedia\Catalogs\Catalog($arParams['CATALOG_CODE']);
    }

    if(is_object($catalog)) {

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

        try {
            $arResult['APPLIANCE'] = $car_filter->getApplianceNames($arResult['APPLIANCE']);
        } catch(Exception $e) {
            $arResult['ERROR'][] = $e->getMessage();
        }


        $debug = true;
    }

} catch (Exception $e) {
    ShowError($e->getMessage());
    return;
}

$arResult['DISABLED_MESSAGE'] = GetMessage('LM_CATALOGS_EXT_APPLIANCE_DISABLED');
$arResult['DISABLED_MESSAGE'] = str_replace('#CODE#', $arResult['CATALOG_CODE'], $arResult['DISABLED_MESSAGE']);
$arResult['DISABLED_MESSAGE'] = str_replace('#ID#', $arResult['ID'], $arResult['DISABLED_MESSAGE']);

$this->IncludeComponentTemplate();

?>