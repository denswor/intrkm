<?
require_once ($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

__IncludeLang(GetLangFileName(dirname(__FILE__)."/lang/", "/tecdoc.php"));

CModule::IncludeModule('linemedia.catalogs');

/**
 * ??????? AJAX-??????.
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


// $tecdoc_brand_types = array_map('intval', (array) );
// $args = array('types' => $tecdoc_brand_types, 'brand_id' => $arVariables['BRAND'], 'include_info' => true);

$action = (string) $_REQUEST['action'];
$html   = (string) $_REQUEST['html'];

$errors = array();

switch ($action) {
    /*
     * ????????? ??????? ?? TecDoc.
     */
    case 'get-tecdoc-brands':
    	$default = (string) $_REQUEST['default'];
    	if (empty($default)) {
    		$default = 'ALL';
    	}
    	
        $api  = new \Linemedia\Catalogs\ApiDriver();
        $args = array();
        try {
            $result = $api->query('getBrands2', $args);
        } catch (Exception $e) {
            AjaxResponse(false, $e->GetMessage()); // AJAX-?????.
        }
        $result['data']['brands'] = (array) $result['data']['brands'];
        
        // AJAX-?????.
        if (!$html) {
            $response = $result['data']['brands'];
        } else {
            $response = '<option value="0">- '.GetMessage('LM_CATALOGS_'.$default).' -</option>';
            foreach ($result['data']['brands'] as $brand) {
                $response .= '<option value="'.$brand['manuId'].'">'.$brand['manuName'].'</option>';
            }
		}
		
        AjaxResponse(true, $response);
        break;
    
    
    /*
     * ????????? ??????? ?? TecDoc.
     */
    case 'get-tecdoc-models':
    	$default = (string) $_REQUEST['default'];
    	if (empty($default)) {
    		$default = 'ALL';
    	}
        $brandID = (int) $_REQUEST['brand'];
        
        $api  = new \Linemedia\Catalogs\ApiDriver();
        $args = array('brand_id' => $brandID, 'include_info' => true);
        try {
            $result = $api->query('getVehicleModels2', $args);
        } catch (Exception $e) {
            AjaxResponse(false, $e->GetMessage()); // AJAX-?????.
        }
        $result['data']['models'] = (array) $result['data']['models'];
        
        // AJAX-?????.
        if (!$html) {
            $response = $result['data']['models'];
        } else {
            $response = '<option value="0">- '.GetMessage('LM_CATALOGS_'.$default).' -</option>';
            foreach ($result['data']['models'] as $model) {
                $response .= '<option value="'.$model['modelId'].'">'.$model['modelname'].'</option>';
            }
        }
        AjaxResponse(true, $response);
        break;
    
    
    /*
     * ????????? ??????????? ?? TecDoc.
     */
    case 'get-tecdoc-modifications':
    	$default = (string) $_REQUEST['default'];
    	if (empty($default)) {
    		$default = 'ALL';
    	}
        $brandID = (int) $_REQUEST['brand'];
        $modelID = (int) $_REQUEST['model'];
        
        $api  = new \Linemedia\Catalogs\ApiDriver();
        $args = array('brand_id' => $brandID, 'model_id' => $modelID);
        try {
            $result = $api->query('getModelVariantsWithCarInfo2', $args);
        } catch (Exception $e) {
            AjaxResponse(false, $e->GetMessage()); // AJAX-?????.
        }
        $result['data']['modifications'] = (array) $result['data']['modifications'];
        
        // AJAX-?????.
        if (!$html) {
            $response = $result['data']['modifications'];
        } else {
            $response = '<option value="0">- '.GetMessage('LM_CATALOGS_'.$default).' -</option>';
            foreach ($result['data']['modifications'] as $modification) {
            	$title = $modification['carName'].' ('.$modification['begin'].' - '.$modification['end'].') '.$modification['powerHP'].' '.GetMessage('LM_CATALOGS_HORSEPOWER');
                $response .= '<option value="'.$modification['carId'].'">'.$title.'</option>';
            }
        }
        AjaxResponse(true, $response);
        break;
}
