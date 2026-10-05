<?php

if (!function_exists('lm_api_test_print_struct')) {
    function lm_api_test_print_struct($struct, $arResult, $prefix = 'arg') {
        $str = '';
        
        // file_put_contents($_SERVER['DOCUMENT_ROOT']."/test.txt", print_r($params, true));
        
        foreach ($struct as $name => $var_data) {
            
            $name = $prefix .'['.$name.']';
            
            $str .= '<div class="argument">';
            $str .= '<span class="arg-title">' . $name . '</span>';

            preg_match('/.+?\[(.+?)\]/', $name, $arName);

            switch ($var_data['varType']) {
                case 'int':
                case 'integer':
                case 'float':
                case 'double':
                case 'number':
                    $str .= '<input type="number" name="'.$name.'" value="" />
                    <input type="checkbox" class="clear_value" name="clear_values_'.$name.'" > <span class ="clear_value">'.GetMessage('LM_API_CLEAR_FIELD_VALUE').'</span>' ;
                break;
                case 'bool':
                case 'boolean':
                    $str .= '<input id="isChecked" type="checkbox" name="'.$name.'" value="" /> 
                    <input type="checkbox" class="clear_value" name="clear_values_'.$name.'" > <span class ="clear_value">'.GetMessage('LM_API_CLEAR_FIELD_VALUE').'</span>';
                break;
                case 'string':
                    $str .= '<input type="text" name="'.$name.'" value="" /> 
                    <input type="checkbox" class="clear_value" name="clear_values_'.$name.'" > <span class ="clear_value">'.GetMessage('LM_API_CLEAR_FIELD_VALUE').'</span>';
                break;
                
                default:
                    
                    /*
                     * Массив
                     */
                    if (isset($var_data['arrType']) AND $var_data['arrType'] != '') {
                        $rand = 'arg_' . rand();
                        $str .= " (Array) <a href='#' data-id='$rand' class='arg-plus'>add element</a>";
                        $str .= "<div class='arg-array' id='$rand'>";
                        
                        /*
                         * Простой массив
                         */
                        switch ($var_data['arrType']) {
                            case 'int':
                            case 'integer':
                            case 'float':
                            case 'double':
                            case 'number':
                                $str .= '<input type="number" name="arg['.$depth.']['.$name.']" value="" /><input type="checkbox" name="" value > '.GetMessage('LM_API_CLEAR_FIELD_VALUE');
                            break;
                            case 'bool':
                            case 'boolean':
                                $str .= '<input type="checkbox" name="arg['.$depth.']['.$name.']" value="" /><input type="checkbox" name="" value > '.GetMessage('LM_API_CLEAR_FIELD_VALUE');
                            break;
                            case 'string':
                                $str .= '<input type="text" name="arg['.$depth.']['.$name.']" value="" /><input type="checkbox" name="" value > '.GetMessage('LM_API_CLEAR_FIELD_VALUE');
                            break;
                            
                            default:
                                
                                /*
                                 * Сложный массив (массив структур)
                                 */
                                $structure_name = $var_data['arrType'];
                                
                                if (isset($arResult['structures'][$structure_name])) {
                                    $structure = $arResult['structures'][$structure_name];
                                    $str .= lm_api_test_print_struct($structure, $arResult, $name . '[0]');
                                } else {
                                    throw new Exception('Missing structure ' . $structure_name);
                                }
                            break;
                        }
                        
                        $str .= "</div>";//arg-array
                        
                    } else { // single struct
                        $structure_name = $var_data['varType'];
                        
                        if (isset($arResult['structures'][$structure_name])) {
                            $structure = $arResult['structures'][$structure_name];
                            $str .= lm_api_test_print_struct($structure, $arResult, $name);
                        } else {
                            throw new Exception('Missing structure ' . $structure_name);
                        }
                    }
                    
                break;
            }
            $str .= '</div>'; // argument
        }
        return $str;
    }
}

?>

<div class="test-api-wrapper">
	<h2><?= GetMessage('LM_API_FUNCTIONS') ?></h2>
	
	<form action="" method="post" id="api-test-frm">
	    <input type="hidden" name="execute" value="1" />
	    
	    <table cellpadding="5" class="test-api-table">
	    	<tbody>
	    		<tr>
	    			<td>
	    				REQUEST TYPE (<?= GetMessage('LM_API_REQUEST_TYPE') ?>)
	    			</td>
	    			<td>
	    				<select name="request_type">
				            <option value="rest">REST</option>
				            <!--option value="soap">SOAP</option-->
				        </select>
	    			</td>
	    		</tr>
	    		<tr>
	    			<td>
	    				 REST URL (<?= GetMessage('LM_API_REST_URL') ?>)
	    			</td>
	    			<td>
	    				<input type="text" name="rest_url" size="80" value="http://<?= $_SERVER['SERVER_NAME'] ?>/rest.php" />
	    			</td>
	    		</tr>
	    		<tr>
	    			<td>
	    				LOGIN
	    			</td>
	    			<td>
	    				<input type="text" name="api_login"  value="<?= CUser::GetLogin() ?>" />
	    			</td>
	    		</tr>
	    		<tr>
	    			<td>
	    				PASSWORD
	    			</td>
	    			<td>
	    				<input type="password" name="api_password"  value="" />
	    			</td>
	    		</tr>
	    		<tr>
	    			<td>
	    				 FUNCTION (<?= GetMessage('LM_API_FUNCTION') ?>)
	    			</td>
	    			<td>
	    				<select name="function" id="api-test-function">
					        <? foreach ($arResult['classes'] as $class => $functions) { ?>
					            <optgroup label="<?= $class ?>">
					                <? foreach ($functions as $function => $function_info) { ?>
					                	<option value="<?=$function?>" data-div-id="<?= $class . '__' . $function ?>">
					                		<?= $function ?>
					                	</option>
					                <? } ?>
					            </optgroup>
					        <? } ?>
				        </select>
	    			</td>
	    		</tr>
	    	</tbody>
	    </table>
	    <br/>
	    
	    <? /* 
	    <div>REQUEST TYPE
	        <select name="request_type">
	            <option value="rest">REST</option>
	            <!--option value="soap">SOAP</option-->
	        </select>
	    </div>
	    
	    <div>
	        REST URL <input type="text" name="rest_url" size="80" value="http://<?=$_SERVER['SERVER_NAME']?>/rest.php"/>
	    </div>
	    <!--div>
	        SOAP URL <input type="text" name="soap_url" size="80" value="http://<?=$_SERVER['SERVER_NAME']?>/ws/"/>
	    </div-->
	    
	    <div>
	        LOGIN <input type="text" name="api_login"  value="<?=CUser::GetLogin()?>"/>
	        PASSWORD <input type="password" name="api_password"  value=""/>
	    </div>
	    
	    <div>
	        FUNCTION
	        <select name="function" id="api-test-function">
	        <?foreach($arResult['classes'] AS $class => $functions){?>
	            <optgroup label="<?=$class?>">
	                <?foreach($functions AS $function => $function_info){?>
	                <option value="<?=$function?>" data-div-id="<?=$class . '__' . $function?>"><?=$function?></option>
	                <?}?>
	            </optgroup>
	        <?}?>
	        </select>
	    </div>
	    */ ?>
	    
	    <div>
	        <div id="api-test-additional-args"></div>
	    </div>
	    
	    <div class="submit">
	        <input type="submit" value="<?= GetMessage('LM_API_TEST_SUBMIT') ?>" />
	    </div>
	    
	    <div>
	        <div id="api-test-request-results"></div>
	    </div>
	</form>
	
	
	<? foreach ($arResult['classes'] as $class => $functions) { ?>
		<? foreach ($functions as $function => $function_info) { ?>
		    <div id="<?= $class . '__' . $function ?>" class="api-test-function-args">
		        <? if ($function_info['link']) { ?>
		        	<a href="<?= $function_info['link'] ?>" target="_blank">
		        		<?= GetMessage('LM_API_TEST_DOCS_LINK') ?> <b><?= $function ?></b>
		        	</a>
		        <? } ?>
		        
		        <h5><?= GetMessage('LM_API_TEST_ARGS') ?>:</h5>
		        
		        <?= lm_api_test_print_struct($function_info['input'], $arResult, 'arg'); ?>
		    </div>
		<? } ?>
	<? } ?>
</div>
	
<script>
	$(document).ready(function() {
	    
	    // On function change.
	    $('#api-test-function').change(function() {
	        $('.clear_value').hide();  
	        var div_id = $(this).find('option:selected').data('div-id');
			var html = $('#' + div_id).html();

	        $('#api-test-additional-args').html(html);
	        
	        if (div_id.toLowerCase().indexOf('update') + 1) {
	            $('.clear_value').show();
	        }
	    });
	    
	    // Select on page load.
	    $('#api-test-function').find('option[value=User_GetByID]').attr('selected', 'selected');
	    $('#api-test-function').trigger('change');
	    $('#api-test-additional-args input:first').val(1);
	    
	    
	    // Form ajax submit.
	    $('#api-test-frm').submit(function(){ 
	           
	        $('#api-test-request-results').html('Loading...');
	        $.ajax({
	          type: "POST",
	          url: '',
	          data: $(this).serialize(),
	          success: function(response) {
	              $('#api-test-request-results').html('<div class="api-test-response">' + response + '</div>');
	          }
	        });
	        return false;
	    })
	    
	    
	    // Add element in array requests.
	    $('#api-test-additional-args').on('click', '.arg-plus', function(){
	        var div_id = $(this).data('id');
	        // copy outer html of div
	        var html = $('#' + div_id).clone().wrap('<div>').parent().html();
	        
	        // number of array element
	        var arg_index = parseInt($(this).data('arg_index'));
	        arg_index = (arg_index < 1 || isNaN(arg_index)) ? 1 : arg_index;
	        
	        // replace old number with new
	        html = html.split('[0]').join('[' + arg_index + ']');
	        
	        // and remove duplicating id
	        html = html.split(div_id).join('rand' + (10000000000 * Math.random()));
	        
	        // add html to form
	        $(this).after(html);
	        $(this).data('arg_index', ++arg_index);         
	        return false;  
	    });


	    $('#isChecked').live('click', function(){

	    	 if ($(this).attr('checked')) {
	    		  $(this).val('1');
	    		 } else {
	    		  $(this).val('0');
	    		 }
		    		    	
	    });
	 
	});
</script>