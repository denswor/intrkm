<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<script>
    top.BX.saleOrderAjax.basketItems = <?=json_encode($arResult['BASKET_ITEMS'])?>;
</script>
<?
if (!function_exists("showFilePropertyField"))
{
	function showFilePropertyField($name, $property_fields, $values, $max_file_size_show=50000)
	{
		$res = "";

		if (!is_array($values) || empty($values))
			$values = array(
				"n0" => 0,
			);

		if ($property_fields["MULTIPLE"] == "N")
		{
			$res = "<label for=\"\"><input type=\"file\" size=\"".$max_file_size_show."\" value=\"".$property_fields["VALUE"]."\" name=\"".$name."[0]\" id=\"".$name."[0]\"></label>";
		}
		else
		{
			$res = '
			<script type="text/javascript">
				function addControl(item)
				{
					var current_name = item.id.split("[")[0],
						current_id = item.id.split("[")[1].replace("[", "").replace("]", ""),
						next_id = parseInt(current_id) + 1;

					var newInput = document.createElement("input");
					newInput.type = "file";
					newInput.name = current_name + "[" + next_id + "]";
					newInput.id = current_name + "[" + next_id + "]";
					newInput.onchange = function() { addControl(this); };

					var br = document.createElement("br");
					var br2 = document.createElement("br");

					BX(item.id).parentNode.appendChild(br);
					BX(item.id).parentNode.appendChild(br2);
					BX(item.id).parentNode.appendChild(newInput);
				}
			</script>
			';

			$res .= "<label for=\"\"><input type=\"file\" size=\"".$max_file_size_show."\" value=\"".$property_fields["VALUE"]."\" name=\"".$name."[0]\" id=\"".$name."[0]\"></label>";
			$res .= "<br/><br/>";
			$res .= "<label for=\"\"><input type=\"file\" size=\"".$max_file_size_show."\" value=\"".$property_fields["VALUE"]."\" name=\"".$name."[1]\" id=\"".$name."[1]\" onChange=\"javascript:addControl(this);\"></label>";
		}

		return $res;
	}
}

if (!function_exists("PrintPropsForm"))
{
	function PrintPropsForm($arSource = array(), $locationTemplate = ".default")
	{
		global $buildStore;
		if (!empty($arSource))
		{
			?>
				<div>
					<table class="table_input">
					<?
					$addScriptString = '';
					foreach ($arSource as $arProperties)
					{
						?>
						<tr data-property-id-row="<?=intval(intval($arProperties["ID"]))?>">
						
						<?
						if ($arProperties['CODE'] == 'BRANCH_ID')
						{
							$cache = new CPHPCache();
							$cache_time = 0;
							$cache_id = 'filial_list_'.LANGUAGE_ID;
							$cache_path = '/';
							if ($cache_time > 0 && $cache->InitCache($cache_time, $cache_id, $cache_path))
							{
								$arFilials = $cache->GetVars();
							}
							if (!is_array($arFilials))
							{
								CModule::IncludeModule("iblock");
								
								$arFilials = array(
									'CITIES' => array(),
									'FILIALS' => array(),
								);
								
								// Города
								$res = CIBlockElement::GetList(
									array(),
									array(
										'IBLOCK_ID' => 7,
										'ACTIVE' => 'Y'
									), false, false,
									array('ID', 'NAME')
								);
								while ($arCity = $res->Fetch())
								{
									// Магазины
									$resFil = CIBlockElement::GetList(
										array(),
										array(
											'IBLOCK_ID' => 8,
											'ACTIVE' => 'Y',
											'PROPERTY_CITY' => $arCity['ID'],
											'PROPERTY_DOSTAVKA_VALUE' => 'да', 
										), false, false,
										array(
											'ID', 'NAME', 'PROPERTY_LOCATION', "PROPERTY_DOSTAVKA",
											'PROPERTY_NOT_PAY_ONLINE'
										)
									);
									while ($arFilial = $resFil->GetNext())
									{
										$arFilial['coord'] = explode(',', $arFilial['PROPERTY_LOCATION_VALUE']);
										unset($arFilial['PROPERTY_LOCATION_VALUE']);
										$arFilials['FILIALS'][$arCity['ID']][$arFilial['ID']] = $arFilial;
									}
									
									if (sizeof($arFilials['FILIALS'][$arCity['ID']]) < 1)
										continue;
									
									$arFilials['CITIES'][$arCity['ID']] = $arCity;
								}
								
								if ($cache_time > 0)
								{
									$cache->StartDataCache($cache_time, $cache_id, $cache_path);
									$cache->EndDataCache($arFilials);
								}
							}


                            if ($GLOBALS['USER']->IsAdmin()) {

                                foreach ($arFilials['FILIALS'] as $cityID => &$filialList) {
                                    foreach ($filialList as $id => &$filial) {

                                        //d($filial);

                                    }
                                }
                            }
							
							global $APPLICATION;
							
							$varCurrenCity = $_COOKIE['BRANCH_CITY'];
							if (empty($varCurrenCity) || !isset($arFilials['CITIES'][$varCurrenCity]))
								$varCurrenCity = $APPLICATION->get_cookie('CURRENT_CITY');
							if (empty($varCurrenCity) || !isset($arFilials['CITIES'][$varCurrenCity]))
								$varCurrenCity = 109;
							?>
								<td class="r1x3 pt8">
									Город
								</td>
								<td class="r3x1">
									<select id="BRANCH_CITY" onChange="BX.saleOrderAjax.SetFilials(parseInt($(this).val()));">
									<?
									foreach($arFilials["CITIES"] as $arVariants):
									?>
										<option value="<?=$arVariants["ID"]?>"<?if ($arVariants["ID"] == $varCurrenCity) echo " selected";?>><?=$arVariants["NAME"]?></option>
									<?
									endforeach;
									?>
									</select>
								</td>
							</tr>
							<tr>
								<td class="r1x3 pt8">
									Магазин <span class="bx_sof_req">*</span>
								</td>
								<td class="r3x1">
								<select name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>" size="<?=$arProperties["SIZE1"]?>">
									
								</select>
<?php /*?><script type="text/javascript" src="/bitrix/js/main/jquery/jquery-1.8.3.min.js"></script>
<script type="text/javascript" src="/bitrix/templates/intercom2016/js/jquery.cookie.js"></script>
<script type="text/javascript" src="//api-maps.yandex.ru/2.1/?lang=ru-RU"></script>
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/components/bitrix/sale.order.ajax/order/script.js"></script><?php */?>
<script>
top.BX.ready(function(e) {
	afterAjax();
});
function afterAjax() {
	top.BX.saleOrderAjax.currentBranch = '<?=$arProperties["VALUE"]?>';
	top.BX.saleOrderAjax.filials = <?=json_encode($arFilials['FILIALS'])?>;
	top.BX.saleOrderAjax.buildStore = <?=json_encode($buildStore)?>;
	top.BX.saleOrderAjax.branchSelect = '<?=$arProperties["FIELD_NAME"]?>';
	setTimeout('top.BX.saleOrderAjax.SetFilials(<?=$varCurrenCity?>);', 500);
}
</script>
								</td>
							</tr>
							<tr>
								<td colspan="2">
									<span class="error-message" id="message-filial"></span>
									<div id="branches_map"></div>
								</td>
							<?
						}
						elseif ($arProperties["TYPE"] == "CHECKBOX")
						{
							?>
							
							<td class="r1x3 pt8">
								<input type="hidden" name="<?=$arProperties["FIELD_NAME"]?>" value="">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</td>

							<td class="r1x3 pt8">
								<input type="checkbox" name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>" value="Y"<?if ($arProperties["CHECKED"]=="Y") echo " checked";?>>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</td>
							<?
						}
						elseif ($arProperties["TYPE"] == "TEXT")
						{
							?>
							<td class="r1x3 pt8">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</div>

							<td class="r3x1">
								<input type="text" maxlength="250" size="<?=$arProperties["SIZE1"]?>" value="<?=$arProperties["VALUE"]?>" name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>" />

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</td>
							<?
						}
						elseif ($arProperties["TYPE"] == "SELECT")
						{
							?>
							<td class="r1x3 pt8">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</td>

							<td class="r3x1">
								<select name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>" size="<?=$arProperties["SIZE1"]?>">
									<?
									foreach($arProperties["VARIANTS"] as $arVariants):
									?>
										<option value="<?=$arVariants["VALUE"]?>"<?if ($arVariants["SELECTED"] == "Y") echo " selected";?>><?=$arVariants["NAME"]?></option>
									<?
									endforeach;
									?>
								</select>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</td>
							<?
						}
						elseif ($arProperties["TYPE"] == "MULTISELECT")
						{
							?>
							<td class="r1x3 pt8">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</td>

							<td class="r3x1">
								<select multiple name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>" size="<?=$arProperties["SIZE1"]?>">
									<?
									foreach($arProperties["VARIANTS"] as $arVariants):
									?>
										<option value="<?=$arVariants["VALUE"]?>"<?if ($arVariants["SELECTED"] == "Y") echo " selected";?>><?=$arVariants["NAME"]?></option>
									<?
									endforeach;
									?>
								</select>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</td>
							<?
						}
						elseif ($arProperties["TYPE"] == "TEXTAREA")
						{
							$rows = ($arProperties["SIZE2"] > 10) ? 4 : $arProperties["SIZE2"];
							?>
							<td class="r1x3 pt8">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</td>

							<td class="r3x1">
								<textarea rows="<?=$rows?>" cols="<?=$arProperties["SIZE1"]?>" name="<?=$arProperties["FIELD_NAME"]?>" id="<?=$arProperties["FIELD_NAME"]?>"><?=$arProperties["VALUE"]?></textarea>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</td>
							<?
						}
						elseif ($arProperties["TYPE"] == "LOCATION")
						{
							?>
							<td class="r1x3 pt8">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</td>

							<td class="r3x1">

								<?
								$value = 0;
								if (is_array($arProperties["VARIANTS"]) && count($arProperties["VARIANTS"]) > 0)
								{
									foreach ($arProperties["VARIANTS"] as $arVariant)
									{
										if ($arVariant["SELECTED"] == "Y")
										{
											$value = $arVariant["ID"];
											break;
										}
									}
								}

								// here we can get '' or 'popup'
								// map them, if needed
								if(CSaleLocation::isLocationProMigrated())
								{
									$locationTemplateP = $locationTemplate == 'popup' ? 'search' : 'steps';
									$locationTemplateP = $_REQUEST['PERMANENT_MODE_STEPS'] == 1 ? 'steps' : $locationTemplateP; // force to "steps"
								}
								?>

								<?if($locationTemplateP == 'steps'):?>
									<input type="hidden" id="LOCATION_ALT_PROP_DISPLAY_MANUAL[<?=intval($arProperties["ID"])?>]" name="LOCATION_ALT_PROP_DISPLAY_MANUAL[<?=intval($arProperties["ID"])?>]" value="<?=($_REQUEST['LOCATION_ALT_PROP_DISPLAY_MANUAL'][intval($arProperties["ID"])] ? '1' : '0')?>" />
								<?endif?>

								<?CSaleLocation::proxySaleAjaxLocationsComponent(array(
									"AJAX_CALL" => "N",
									"COUNTRY_INPUT_NAME" => "COUNTRY",
									"REGION_INPUT_NAME" => "REGION",
									"CITY_INPUT_NAME" => $arProperties["FIELD_NAME"],
									"CITY_OUT_LOCATION" => "Y",
									"LOCATION_VALUE" => $value,
									"ORDER_PROPS_ID" => $arProperties["ID"],
									"ONCITYCHANGE" => ($arProperties["IS_LOCATION"] == "Y" || $arProperties["IS_LOCATION4TAX"] == "Y") ? "submitForm()" : "",
									"SIZE1" => $arProperties["SIZE1"],
								),
								array(
									"ID" => $value,
									"CODE" => "",
									"SHOW_DEFAULT_LOCATIONS" => "Y",

									// function called on each location change caused by user or by program
									// it may be replaced with global component dispatch mechanism coming soon
									"JS_CALLBACK" => "submitFormProxy",

									// function window.BX.locationsDeferred['X'] will be created and lately called on each form re-draw.
									// it may be removed when sale.order.ajax will use real ajax form posting with BX.ProcessHTML() and other stuff instead of just simple iframe transfer
									"JS_CONTROL_DEFERRED_INIT" => intval($arProperties["ID"]),

									// an instance of this control will be placed to window.BX.locationSelectors['X'] and lately will be available from everywhere
									// it may be replaced with global component dispatch mechanism coming soon
									"JS_CONTROL_GLOBAL_ID" => intval($arProperties["ID"]),

									"DISABLE_KEYBOARD_INPUT" => "Y",
									"PRECACHE_LAST_LEVEL" => "Y",
									"PRESELECT_TREE_TRUNK" => "Y",
									"SUPPRESS_ERRORS" => "Y"
								),
								$locationTemplateP,
								true,
								'location-block-wrapper'
								)?>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>

							</td>
							<?
						}
						elseif ($arProperties["TYPE"] == "RADIO")
						{
							?>
							<td class="r1x3 pt8">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</td>

							<td class="r3x1">
								<?
								if (is_array($arProperties["VARIANTS"]))
								{
									foreach($arProperties["VARIANTS"] as $arVariants):
									?>
										<input
											type="radio"
											name="<?=$arProperties["FIELD_NAME"]?>"
											id="<?=$arProperties["FIELD_NAME"]?>_<?=$arVariants["VALUE"]?>"
											value="<?=$arVariants["VALUE"]?>" <?if($arVariants["CHECKED"] == "Y") echo " checked";?> />

										<label for="<?=$arProperties["FIELD_NAME"]?>_<?=$arVariants["VALUE"]?>"><?=$arVariants["NAME"]?></label></br>
									<?
									endforeach;
								}
								?>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</td>
							<?
						}
						elseif ($arProperties["TYPE"] == "FILE")
						{
							?>
							<td class="r1x3 pt8">
								<?=$arProperties["NAME"]?>
								<?if ($arProperties["REQUIED_FORMATED"]=="Y"):?>
									<span class="bx_sof_req">*</span>
								<?endif;?>
							</td>

							<td class="r3x1">
								<?=showFilePropertyField("ORDER_PROP_".$arProperties["ID"], $arProperties, $arProperties["VALUE"], $arProperties["SIZE1"])?>

								<?
								if (strlen(trim($arProperties["DESCRIPTION"])) > 0):
								?>
								<div class="bx_description">
									<?=$arProperties["DESCRIPTION"]?>
								</div>
								<?
								endif;
								?>
							</td>
							<?
						}
						?>
						<?
							if(CSaleLocation::isLocationProEnabled()):
							
							$propertyAttributes = array(
								'type' => $arProperties["TYPE"],
								'valueSource' => $arProperties['SOURCE'] == 'DEFAULT' ? 'default' : 'form' // value taken from property DEFAULT_VALUE or it`s a user-typed value?
							);

							if(intval($arProperties['IS_ALTERNATE_LOCATION_FOR']))
								$propertyAttributes['isAltLocationFor'] = intval($arProperties['IS_ALTERNATE_LOCATION_FOR']);

							if(intval($arProperties['CAN_HAVE_ALTERNATE_LOCATION']))
								$propertyAttributes['altLocationPropId'] = intval($arProperties['CAN_HAVE_ALTERNATE_LOCATION']);

							if($arProperties['IS_ZIP'] == 'Y')
								$propertyAttributes['isZip'] = true;
							
							$addScriptString.= '<script>
								(window.top.BX || BX).saleOrderAjax.addPropertyDesc('
									.CUtil::PhpToJSObject(array(
										'id' => intval($arProperties["ID"]),
										'attributes' => $propertyAttributes
									)).
									');</script>'
							;
							endif;
							?>
						</tr>
						<?
					}
					?>
					</table>
					<?=$addScriptString?>
				</div>
			<?
		}
	}
}
?>