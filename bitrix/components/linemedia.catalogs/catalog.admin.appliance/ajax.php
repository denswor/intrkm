<?php
define("NO_KEEP_STATISTIC", "Y");
define("NO_AGENT_STATISTIC","Y");
define("NOT_CHECK_PERMISSIONS", true);

$HTTP_ACCEPT_ENCODING = "";
$_SERVER["HTTP_ACCEPT_ENCODING"] = "";
header('Content-type: application/json');
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (!CModule::IncludeModule('linemedia.catalogs')) {
    return;
}

$car_filter = new Linemedia\Catalogs\CarFilter();

if($_REQUEST['type'] == 'BRAND' || $_REQUEST['type'] == 'MODEL' || $_REQUEST['type'] == 'MODIFICATION') {

    $list = $car_filter->getFilteredCars($_REQUEST);

    if(PHP_MAJOR_VERSION == 5 && PHP_MINOR_VERSION >= 4) {
        echo json_encode($list[$_REQUEST['type']], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode($list[$_REQUEST['type']]);
    }

} else if($_REQUEST['type'] == 'APPLIANCE' && isset($_REQUEST['code']) && isset($_REQUEST['id'])) {

    $FIELDCODE = 'appliance';

    $catalog = new Linemedia\Catalogs\Catalog($_REQUEST['code']);

    if(is_object($catalog)) {

        $result = $catalog->getElementMultipleProperty(intval($_REQUEST['id']), $FIELDCODE, array());

        $arResult = array();

        $arResult['APPLIANCE'] = false;

//        $modification_model = array();
//        $brand_model = array();

        $data = array();

        while($row = $result->fetch()) {

            if(!is_array($arResult['APPLIANCE'])) {
                // fix keys order
                $arResult['APPLIANCE'] = array(
                    'modification' => array(),
                    'model' => array(),
                    'brand' => array(),
                    'data' => array(),
                );
            }

            $appl_fields = array(
                'brand_id' => $row['brand_id'],
                'model_id' => $row['model_id'],
                'modification_id' => $row['modification_id'],
            );
            if(intval($row['modification_id']) > 0) {
                $arResult['APPLIANCE']['modification'][] = $appl_fields;
                if(!$data['modification'][$row['model_id']]) {
                    $list = $car_filter->getFilteredCars(array('type' => 'MODIFICATION', 'models' => $row['model_id']));
                    $data['modification'][$row['model_id']] = $list['MODIFICATION'];
                }
                if(!$data['model'][$row['brand_id']]) {
                    $list = $car_filter->getFilteredCars(array('type' => 'MODEL', 'brands' => $row['brand_id']));
                    $data['model'][$row['brand_id']] = $list['MODEL'];
                }
            } else if(intval($row['model_id']) > 0) {
                $arResult['APPLIANCE']['model'][] = $appl_fields;
                if(!$data['model'][$row['brand_id']]) {
                    $list = $car_filter->getFilteredCars(array('type' => 'MODEL', 'brands' => $row['brand_id']));
                    $data['model'][$row['brand_id']] = $list['MODEL'];
                }
            } else if(intval($row['brand_id']) > 0) {
                $arResult['APPLIANCE']['brand'][] = $appl_fields;
            }
        }

        // сразу загружаем все необходимые обекты
        if($arResult['APPLIANCE']) {
            if(is_array($data['model'])) {
                $arResult['APPLIANCE']['data']['model'] = $data['model'];
                /*foreach($data['model'] as $brand_id => $models) {
                    //$arResult['APPLIANCE']['data']['model'] = array_merge($arResult['APPLIANCE']['data']['model'], $models);
                    foreach($models as $model) {
                        $arResult['APPLIANCE']['data']['model'][$model['permanent_id']] = $model;
                    };
                }*/
            }
            if(is_array($data['modification'])) {
                $arResult['APPLIANCE']['data']['modification'] = $data['modification'];
                /*foreach($data['modification'] as $model_id => $modifications) {
                    //$arResult['APPLIANCE']['data']['modification'] = array_merge($arResult['APPLIANCE']['data']['modification'], $modifications);
                    foreach($modifications as $modification) {
                        $arResult['APPLIANCE']['data']['modification'][$modification['permanent_id']] = $modification;
                    }
                }*/
            }
            $list = $car_filter->getFilteredCars(array('type' => 'BRAND'));
            $arResult['APPLIANCE']['data']['brand'] = $list['BRAND'];
        }


        if(PHP_MAJOR_VERSION == 5 && PHP_MINOR_VERSION >= 4) {
            echo json_encode($arResult['APPLIANCE'], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode($arResult['APPLIANCE']);
        }
         //
    }
}

