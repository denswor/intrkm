<?php

/**
 * Linemedia API
 * API module
 * Test component
 *
 * @author  Linemedia
 * @since   22/01/2012
 *
 * @link    http://www.linemedia.ru/
 */
 
 
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (!CModule::IncludeModule("linemedia.api")) {
    ShowError(GetMessage("LM_API_MODULE_NOT_INSTALLED"));
    return;
}

/*
 * ????????? ??????? ??? ?????????? ??????????? ? ???
 */
$classes = array();
$structures = array();

$events = GetModuleEvents("linemedia.api", "OnMethodsGet");
while ($arEvent = $events->Fetch()) {
    ExecuteModuleEventEx($arEvent, array(&$classes));
}

$events = GetModuleEvents("linemedia.api", "OnStructuresGet");
while ($arEvent = $events->Fetch()) {
    ExecuteModuleEventEx($arEvent, array(&$structures));
}

$arResult['classes'] = $classes;
$arResult['structures'] = $structures;

function rebuild_array_for_curl( $arrays, &$new = array(), $prefix = null ) {

    if ( is_object( $arrays ) ) {
        $arrays = get_object_vars( $arrays );
    }

    foreach ( $arrays AS $key => $value ) {


        $k = isset( $prefix ) ? $prefix . '[' . $key . ']' : $key;
        if(is_numeric($k)) $k = 'arg' . $k;

        if ( is_array( $value ) OR is_object( $value )  ) {
            rebuild_array_for_curl( $value, $new, $k );
        } else {
            $new[$k] = $value;
        }
    }
}

if(isset($_REQUEST['execute'])) {
	
	// cleanup header
	global $APPLICATION;
	$APPLICATION->RestartBuffer();
	
	if($_REQUEST['request_type'] == 'rest') {
        foreach($_REQUEST['arg'] as $aKey => $aVal)
        {

          if(is_array($aVal)) {

              foreach($aVal as $vK => $vV)
              {
                  if(strlen(trim($vV)) == 0 && $vK != "PROPS")
                      $_REQUEST['arg'][$aKey][$vK] = NULL;
              }
          }

		 
                              
            if(array_key_exists('clear_values_arg', $_REQUEST) && !empty($_REQUEST['clear_values_arg']))
            {
                foreach($_REQUEST['clear_values_arg'] as $cKey => $cVal)
                {
                  if($aKey == $cKey)
                  {
                      foreach($cVal as $oKey => $oVal)
                      {
                          if($oVal == "on") $_REQUEST['arg'][$aKey][$oKey] = '';            
                      }
                      
                  }                     
                }
            }
            else
            {
                //16.01.15 зачем???
                //$_REQUEST['arg'][$aKey][$aVal] = NULL;
            }    
            
        } // foreach
		
		
		
		$function = (string) $_REQUEST['function'];
		
		$url = strval($_REQUEST['rest_url']) . '?f=' . $function . '&out=json';

		$post_data = array('arg' => (array) $_REQUEST['arg']);

        $get_data = array();

        CAPIREST::formatGetArgs($post_data, $get_data);

        /*
		16.01.2015
        убраны непонятные пляски с массивом - ломают многомерные массивы
		foreach ($post_data['arg'] as $key => &$value) {
		   if(!(bool) strcmp($key, 'id')) {
		       continue;
		   }
		   
		   if (!is_array($value)) {
		       $value = array($key => $value);
		   }
		   
		}
		
		$arFinal = array();
		foreach($post_data["arg"] as $query_param => $query_value)
		{
			if($query_param != "id")
			{		
				foreach($query_value as $key => $q_param)
				{
				    
					if(array_key_exists("CODE", $q_param))
					{
					    
						if((strlen($q_param["CODE"]) > 0 && strlen($q_param["VALUE"]) > 0))
						{
							$arFinal[$query_param] = array($q_param["CODE"] => $q_param["VALUE"]);
						}
						elseif((strlen($q_param["CODE"]) > 0 || strlen($q_param["VALUE"]) > 0))
						{
						
						}
						else 
						{
							$arFinal[$query_param] = array();
						}
						
					}
					else
					{

						if(!is_array($q_param)) {
                            $arFinal[$query_param] = trim($q_param);
                        } else {
                            $arFinal[$query_param] = $q_param;
                        }
						break;
					}
				}
			}
			else
			{
				$arFinal[$query_param] = trim($query_value);
				
			}
		} // foreach
		
		unset($post_data);
		$post_data = array('arg' => (array) $arFinal);
        */
		
		// JSON_UNESCAPED_UNICODE поддерживаетс€ с версии php 5.4.0, у некоторых наших клиентов более ранн€€ верси€, поэтому добавим проверку
		if(defined('JSON_UNESCAPED_UNICODE'))
		{
			$post_data_enc = json_encode($post_data, JSON_UNESCAPED_UNICODE);
		}
		else
		{
			$post_data_enc = json_encode($post_data);
		} 
		
		
		$login 		= (string) $_REQUEST['api_login'];
		$password 	= (string) $_REQUEST['api_password'];
		
        
		if($login == '' || $password == '') {
			echo "Enter login and password!";
			exit;
		}
		
		$curl = curl_init();
		$options = array(
            CURLOPT_RETURNTRANSFER  => true,
            CURLOPT_HEADER          => false,
            CURLOPT_AUTOREFERER     => true,
            CURLOPT_CONNECTTIMEOUT  => 3,
            CURLOPT_TIMEOUT         => 25,
            CURLOPT_FOLLOWLOCATION  => true,
            CURLOPT_MAXREDIRS       => 4,
            //CURLOPT_USERAGENT       => 'Linemedia Autoexpert Tester',
            CURLINFO_HEADER_OUT		=> true,
            CURLOPT_URL				=> $url,
            CURLOPT_POST			=> true,
            CURLOPT_POSTFIELDS		=> $post_data_enc,
            CURLOPT_HTTPHEADER     	=> array('Content-Type: application/json'),
            CURLOPT_USERPWD			=> $login . ":" . $password,
            CURLOPT_ENCODING		=> 'gzip',
        );
        curl_setopt_array($curl, $options);

        // start debug output
        echo "DATE: ".date('G:i:s d-m-Y')."<br>";
        echo "URL: <a href='".htmlspecialchars($url)."' target='_blank'>$url</a><br>";
        echo "GET URL: <a href='".htmlspecialchars($url) . '&' . urldecode(http_build_query($get_data)) . "' target='_blank'>" . $url . '&' . urldecode(http_build_query($get_data)) . "</a><br>";
        
        $response = curl_exec($curl);

        $last_query_info = curl_getinfo($curl);
        
        if(curl_errno($curl)) {
	        echo "<br>ERROR: #" . curl_errno($curl) . " " . curl_error($curl);
        }
        
        echo "<br>RAW REQUEST:<pre>" . $last_query_info['request_header'] . "$post_data_enc</pre>";
        
        if($last_query_info['http_code'] != 200)
	        echo "RESPONSE HTTP CODE ERROR: ".$last_query_info['http_code']."<br>";
        
        
        echo "DECODED RESPONSE:<pre>";
        print_r(json_decode($response, 1));
        echo "</pre>";
        
        echo "RAW RESPONSE:<pre>";
        print(htmlspecialchars($response));
        echo "</pre>";
        
        exit;
	}
}


/*
* ??????????? ???????
*/
$this->IncludeComponentTemplate();
