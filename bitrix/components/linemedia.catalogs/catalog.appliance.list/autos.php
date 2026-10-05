<?
require_once ($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

__IncludeLang(GetLangFileName(dirname(__FILE__)."/lang/", "/tecdoc.php"));

CModule::IncludeModule('linemedia.catalogs');

/**
 * AJAX.
 */
function AjaxResponse($status = true, $result)
{
    $response = array(
        'status' => intval($status),
        'result' => $result,
    );
    
    header('Content-type: application/json');
    
    echo json_encode($response);
    exit();
}

global $DB;

// $tecdoc_brand_types = array_map('intval', (array) );
// $args = array('types' => $tecdoc_brand_types, 'brand_id' => $arVariables['BRAND'], 'include_info' => true);

$action = (string) $_REQUEST['action'];
$html   = (string) $_REQUEST['html'];

$_REQUEST['PARAMS'] = (array) $_REQUEST['PARAMS'];

$arParams['CATALOG'] = trim(strval($_REQUEST['PARAMS']['CATALOG']));

$arParams['BRAND'] = $DB->ForSql(trim(strval($_REQUEST['PARAMS']['BRAND'])));
$arParams['MODEL'] = $DB->ForSql(trim(strval($_REQUEST['PARAMS']['MODEL'])));
$arParams['MODIF'] = $DB->ForSql(trim(strval($_REQUEST['PARAMS']['MODIF'])));

if (empty($arParams['CATALOG'])) {
	AjaxResponse(false, 'Catalog undefined.');
}

$errors = array();

switch ($action) {
    /*
     * ??????.
     */
    case 'get-brands':
		$cache = new CPHPCache();
		$ckey  = 'get-brands';
	
		if ($cache->InitCache(8640000, $ckey, '/appliance/')) {
			$brands = $cache->GetVars();
		} else {
			try {
				$filter = new Linemedia\Catalogs\Filter($arParams['CATALOG'], $arParams['CATALOG']);
			} catch (Exception $e) {
				AjaxResponse(false, array('message' => $e->getMessage()));
			}
			$brands = $filter->GetFieldFilter($arParams['BRAND'], array(), true, array());
			
			$cache->EndDataCache($brands);
		}
		
    	$default = (string) $_REQUEST['default'];
    	if (empty($default)) {
    		$default = 'ALL';
    	}
    	
        if (!$html) {
            $response = $brands;
        } else {
            $response = '<option value="">- '.GetMessage('LM_CATALOGS_'.$default).' -</option>';
            foreach ($brands as $brand) {
                $response .= '<option value="'.$brand.'">'.$brand.'</option>';
            }
		}
		
        AjaxResponse(true, $response);
        break;
    
    
    /*
     * ??????.
     */
    case 'get-models':
    	$default = (string) $_REQUEST['default'];
    	if (empty($default)) {
    		$default = 'ALL';
    	}
        $brand = (string) $_REQUEST['brand'];
        
		$cache = new CPHPCache();
		$ckey  = 'get-models-'.$brand;
	
		if ($cache->InitCache(8640000, $ckey, '/appliance/')) {
			$models = $cache->GetVars();
		} else {
			global $DB;
		
			try {
				$filter = new Linemedia\Catalogs\Filter($arParams['CATALOG'], $arParams['CATALOG']);
			} catch (Exception $e) {
				AjaxResponse(false, array('message' => $e->getMessage()));
			}
			$models = $filter->GetFieldFilter($arParams['MODEL'], array(), true, array($arParams['BRAND'] => "`".$arParams['BRAND']."` = '".$DB->ForSql($brand)."'"));
			
			$cache->EndDataCache($models);
		}
        
        if (!$html) {
            $response = $models;
        } else {
            $response = '<option value="0">- '.GetMessage('LM_CATALOGS_'.$default).' -</option>';
            foreach ($models as $model) {
                $response .= '<option value="'.$model.'">'.$model.'</option>';
            }
        }
        AjaxResponse(true, $response);
        break;
    
    
    /*
     * ???????????.
     */
    case 'get-modifications':
    	$default = (string) $_REQUEST['default'];
    	if (empty($default)) {
    		$default = 'ALL';
    	}
        $brand = (string) $_REQUEST['brand'];
        $model = (string) $_REQUEST['model'];
        
		$cache = new CPHPCache();
		$ckey  = 'get-modifications-'.$brand.'-'.$model;
		
        if ($cache->InitCache(8640000, $ckey, '/appliance/')) {
			$modifications = $cache->GetVars();
		} else {
			global $DB;
		
			try {
				$filter = new Linemedia\Catalogs\Filter($arParams['CATALOG'], $arParams['CATALOG']);
			} catch (Exception $e) {
				AjaxResponse(false, array('message' => $e->getMessage()));
			}
			$modifications = $filter->GetFieldFilter($arParams['MODIF'], array(), true, array($arParams['BRAND'] => "`".$arParams['BRAND']."` = '".$DB->ForSql($brand)."'", $arParams['MODEL'] => "`".$arParams['MODEL']."` = '".$DB->ForSql($model)."'"));
			
			$cache->EndDataCache($modifications);
		}
        
        if (!$html) {
            $response = $modifications;
        } else {
            $response = '<option value="0">- '.GetMessage('LM_CATALOGS_'.$default).' -</option>';
            foreach ($modifications as $modification) {
                $response .= '<option value="'.$modification.'">'.$modification.'</option>';
            }
        }
        AjaxResponse(true, $response);
        break;
}
