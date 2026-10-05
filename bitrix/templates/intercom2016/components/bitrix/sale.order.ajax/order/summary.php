<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
$bDefaultColumns = $arResult["GRID"]["DEFAULT_COLUMNS"];
$colspan = ($bDefaultColumns) ? count($arResult["GRID"]["HEADERS"]) : count($arResult["GRID"]["HEADERS"]) - 1;
$bPropsColumn = false;
$bUseDiscount = false;
$bPriceType = false;
$bShowNameWithPicture = ($bDefaultColumns) ? true : false; // flat to show name and picture column in one column

if (!function_exists('FormateOrderString'))
{
	function FormateOrderString($val, $add = ' руб') {
		$val = str_replace($add, '', $val);
		$val = $val.'<span>'.$add.'</span>';
		
		return $val;
	}
}
?>
<div class="bx_ordercart">
<?/*<script type="text/javascript" src="/bitrix/js/main/jquery/jquery-1.8.3.min.js"></script>
<script type="text/javascript" src="/bitrix/templates/intercom2016/js/jquery.cookie.js"></script>
<!--<script type="text/javascript" src="//api-maps.yandex.ru/2.1/?lang=ru-RU"></script>-->
<script type="text/javascript" src="<?=SITE_TEMPLATE_PATH?>/components/bitrix/sale.order.ajax/order/script.js"></script>*/?>
	<div class="bx_ordercart_order_table_container">
		<table>
			<thead>
				<tr>
					<?
					$bPreviewPicture = false;
					$bDetailPicture = false;
					$imgCount = 0;

					// prelimenary column handling
					$countCols = 0;
					foreach ($arResult["GRID"]["HEADERS"] as $id => $arColumn)
					{
						if ($arColumn["id"] == "PROPS")
							$bPropsColumn = true;

						if ($arColumn["id"] == "NOTES")
							$bPriceType = true;

						if ($arColumn["id"] == "PREVIEW_PICTURE")
							$bPreviewPicture = true;

						if ($arColumn["id"] == "DETAIL_PICTURE")
							$bDetailPicture = true;
						
						if ($arColumn['id'] == 'DISCOUNT_PRICE_PERCENT_FORMATED')
							unset($arResult["GRID"]["HEADERS"][$id]);
					}

					if ($bPreviewPicture || $bDetailPicture)
						$bShowNameWithPicture = true;


					foreach ($arResult["GRID"]["HEADERS"] as $id => $arColumn):

						if (in_array($arColumn["id"], array("PROPS", "TYPE", "NOTES",))) // some values are not shown in columns in this template
							continue;

						if ($arColumn["id"] == "PREVIEW_PICTURE" && $bShowNameWithPicture)
							continue;
						
						$countCols++;

						if ($arColumn["id"] == "NAME" && $bShowNameWithPicture):
						?>
							<td class="item"><div>
						<?
							echo GetMessage("SALE_PRODUCTS");
						elseif ($arColumn["id"] == "NAME" && !$bShowNameWithPicture):
						?>
							<td class="item"><div>
						<?
							$arColumn["name"];
						elseif ($arColumn["id"] == "PRICE"):
						?>
							<td class="price"><div>
						<?
							echo $arColumn["name"];
						else:
						?>
							<td class="custom"><div>
						<?
							echo $arColumn["name"];
						endif;
						?>
							</div></td>
					<? endforeach;?>
				</tr>
			</thead>

			<tbody>
				<?
				foreach ($arResult["GRID"]["ROWS"] as $k => $arData):
					
				?>
				<tr>
					<?


					// prelimenary check for images to count column width
					foreach ($arResult["GRID"]["HEADERS"] as $id => $arColumn)
					{
						$arItem = (isset($arData["columns"][$arColumn["id"]])) ? $arData["columns"] : $arData["data"];
						if (is_array($arItem[$arColumn["id"]]))
						{
							foreach ($arItem[$arColumn["id"]] as $arValues)
							{
								if ($arValues["type"] == "image")
									$imgCount++;
							}
						}
					}

					foreach ($arResult["GRID"]["HEADERS"] as $id => $arColumn):

						$class = ($arColumn["id"] == "PRICE_FORMATED") ? "price" : "";

						if (in_array($arColumn["id"], array("PROPS", "TYPE", "NOTES", 'DISCOUNT_PRICE_PERCENT_FORMATED'))) // some values are not shown in columns in this template
							continue;

						if ($arColumn["id"] == "PREVIEW_PICTURE" && $bShowNameWithPicture)
							continue;
					if ($arColumn["id"] == "NAME"):
						$arItem = (isset($arData["columns"][$arColumn["id"]])) ? $arData["columns"] : $arData["data"];

						?>
						<td class="itemphoto">
							<div class="bx_ordercart_photo_container">
								<?
								if (strlen($arData["data"]["PREVIEW_PICTURE_SRC"]) > 0):
									$url = $arData["data"]["PREVIEW_PICTURE_SRC"];
								elseif (strlen($arData["data"]["DETAIL_PICTURE_SRC"]) > 0):
									$url = $arData["data"]["DETAIL_PICTURE_SRC"];
								else:
									$url = $templateFolder."/images/no_photo.png";
								endif;

								if (strlen($arData["data"]["DETAIL_PAGE_URL"]) > 0):?><a href="<?=$arData["data"]["DETAIL_PAGE_URL"] ?>"><?endif;?>
									<div class="bx_ordercart_photo" style="background-image:url('<?=$url?>')"></div>
								<?if (strlen($arData["data"]["DETAIL_PAGE_URL"]) > 0):?></a><?endif;?>
							</div>
							<div class="item">

								<div class="bx_ordercart_itemtitle">
									<?if (strlen($arItem["DETAIL_PAGE_URL"]) > 0):?><a href="<?=$arItem["DETAIL_PAGE_URL"] ?>"><?endif;?>
										<?=$arItem["NAME"]?>
									<?if (strlen($arItem["DETAIL_PAGE_URL"]) > 0):?></a><?endif;?>
								</div>

								<div class="bx_ordercart_itemart">
									<?
									if ($bPropsColumn):
										foreach ($arItem["PROPS"] as $val):
											echo $val["NAME"].":&nbsp;<span>".$val["VALUE"]."<span><br/>";
										endforeach;
									endif;
									?>
								</div>
								<?
								if (is_array($arItem["SKU_DATA"])):
									foreach ($arItem["SKU_DATA"] as $propId => $arProp):

										// is image property
										$isImgProperty = false;
										foreach ($arProp["VALUES"] as $id => $arVal)
										{
											if (isset($arVal["PICT"]) && !empty($arVal["PICT"]))
											{
												$isImgProperty = true;
												break;
											}
										}

										$full = (count($arProp["VALUES"]) > 5) ? "full" : "";

										if ($isImgProperty): // iblock element relation property
										?>
											<div class="bx_item_detail_scu_small_noadaptive <?=$full?>">

												<span class="bx_item_section_name_gray">
													<?=$arProp["NAME"]?>:
												</span>

												<div class="bx_scu_scroller_container">

													<div class="bx_scu">
														<ul id="prop_<?=$arProp["CODE"]?>_<?=$arItem["ID"]?>" style="width: 200%;margin-left:0%;">
														<?
														foreach ($arProp["VALUES"] as $valueId => $arSkuValue):

															$selected = "";
															foreach ($arItem["PROPS"] as $arItemProp):
																if ($arItemProp["CODE"] == $arItem["SKU_DATA"][$propId]["CODE"])
																{
																	if ($arItemProp["VALUE"] == $arSkuValue["NAME"])
																		$selected = "class=\"bx_active\"";
																}
															endforeach;
														?>
															<li style="width:10%;" <?=$selected?>>
																<a href="javascript:void(0);">
																	<span style="background-image:url(<?=$arSkuValue["PICT"]["SRC"]?>)"></span>
																</a>
															</li>
														<?
														endforeach;
														?>
														</ul>
													</div>

													<div class="bx_slide_left" onclick="leftScroll('<?=$arProp["CODE"]?>', <?=$arItem["ID"]?>);"></div>
													<div class="bx_slide_right" onclick="rightScroll('<?=$arProp["CODE"]?>', <?=$arItem["ID"]?>);"></div>
												</div>

											</div>
										<?
										else:
										?>
											<div class="bx_item_detail_size_small_noadaptive <?=$full?>">

												<span class="bx_item_section_name_gray">
													<?=$arProp["NAME"]?>:
												</span>

												<div class="bx_size_scroller_container">
													<div class="bx_size">
														<ul id="prop_<?=$arProp["CODE"]?>_<?=$arItem["ID"]?>" style="width: 200%; margin-left:0%;">
															<?
															foreach ($arProp["VALUES"] as $valueId => $arSkuValue):

																$selected = "";
																foreach ($arItem["PROPS"] as $arItemProp):
																	if ($arItemProp["CODE"] == $arItem["SKU_DATA"][$propId]["CODE"])
																	{
																		if ($arItemProp["VALUE"] == $arSkuValue["NAME"])
																			$selected = "class=\"bx_active\"";
																	}
																endforeach;
															?>
																<li style="width:10%;" <?=$selected?>>
																	<a href="javascript:void(0);"><?=$arSkuValue["NAME"]?></a>
																</li>
															<?
															endforeach;
															?>
														</ul>
													</div>
													<div class="bx_slide_left" onclick="leftScroll('<?=$arProp["CODE"]?>', <?=$arItem["ID"]?>);"></div>
													<div class="bx_slide_right" onclick="rightScroll('<?=$arProp["CODE"]?>', <?=$arItem["ID"]?>);"></div>
												</div>

											</div>
										<?
										endif;
									endforeach;
								endif;
								?>
								</div>
							</td>
						<?
						elseif ($arColumn["id"] == "PRICE_FORMATED"):
							$arItem["PRICE_FORMATED"] = str_replace('руб', '', $arItem["PRICE_FORMATED"]);
							$arItem["PRICE_FORMATED"] = $arItem["PRICE_FORMATED"].' <span>руб</span>';
						?>
							<td class="price">
								<div class="current_price"><?=$arItem["PRICE_FORMATED"]?></div>
								<div class="old_price right">
									<?
									if (doubleval($arItem["DISCOUNT_PRICE"]) > 0):
										echo SaleFormatCurrency($arItem["PRICE"] + $arItem["DISCOUNT_PRICE"], $arItem["CURRENCY"]);
										$bUseDiscount = true;
									endif;
									?>
								</div>

								<?if ($bPriceType && strlen($arItem["NOTES"]) > 0):?>
									<div style="text-align: left">
										<div class="type_price"><?=GetMessage("SALE_TYPE")?></div>
										<div class="type_price_value"><?=$arItem["NOTES"]?></div>
									</div>
								<?endif;?>
							</td>
						<?
						elseif ($arColumn["id"] == "DISCOUNT"):
						?>
							<td class="custom">
								<span><?=getColumnName($arColumn)?>:</span>
								<?=$arItem["DISCOUNT_PRICE_PERCENT_FORMATED"]?>
							</td>
						<?
						elseif ($arColumn["id"] == "DETAIL_PICTURE" && $bPreviewPicture):
						?>
							<td class="itemphoto">
								<div class="bx_ordercart_photo_container">
									<?
									$url = "";
									if ($arColumn["id"] == "DETAIL_PICTURE" && strlen($arData["data"]["DETAIL_PICTURE_SRC"]) > 0)
										$url = $arData["data"]["DETAIL_PICTURE_SRC"];

									if ($url == "")
										$url = $templateFolder."/images/no_photo.png";

									if (strlen($arData["data"]["DETAIL_PAGE_URL"]) > 0):?><a href="<?=$arData["data"]["DETAIL_PAGE_URL"] ?>"><?endif;?>
										<div class="bx_ordercart_photo" style="background-image:url('<?=$url?>')"></div>
									<?if (strlen($arData["data"]["DETAIL_PAGE_URL"]) > 0):?></a><?endif;?>
								</div>
							</td>
						<?
						elseif (in_array($arColumn["id"], array("QUANTITY", "WEIGHT_FORMATED", "DISCOUNT_PRICE_PERCENT_FORMATED", "SUM"))):
						
							if ($arColumn["id"] == 'SUM')
							{
								$arItem[$arColumn["id"]] = str_replace('руб', '', $arItem[$arColumn["id"]]);
								$arItem[$arColumn["id"]] = '<div class="item_sum">'.$arItem[$arColumn["id"]].' <span>руб</span></div>';
							}
							elseif ($arColumn["id"] == 'QUANTITY')
							{
								$arItem[$arColumn["id"]] = '<div class="item_sum">'.$arItem[$arColumn["id"]].' <span>шт</span></div>';
							}
						?>
							<td class="custom">
								<span><?=getColumnName($arColumn)?>:</span>
								<?=$arItem[$arColumn["id"]]?>
							</td>
						<?
						else: // some property value

							if (is_array($arItem[$arColumn["id"]])):

								foreach ($arItem[$arColumn["id"]] as $arValues)
									if ($arValues["type"] == "image")
										$columnStyle = "width:20%";
							?>
							<td class="custom" style="<?=$columnStyle?>">
								<span><?=getColumnName($arColumn)?>:</span>
								<?
								foreach ($arItem[$arColumn["id"]] as $arValues):
									if ($arValues["type"] == "image"):
									?>
										<div class="bx_ordercart_photo_container">
											<div class="bx_ordercart_photo" style="background-image:url('<?=$arValues["value"]?>')"></div>
										</div>
									<?
									else: // not image
										echo $arValues["value"]."<br/>";
									endif;
								endforeach;
								?>
							</td>
							<?
							else: // not array, but simple value
							?>
							<td class="custom" style="<?=$columnStyle?>">
								<span><?=getColumnName($arColumn)?>:</span>
								<?
									echo $arItem[$arColumn["id"]];
								?>
							</td>
							<?
							endif;
						endif;

					endforeach;
					?>
				</tr>
				<tr>
					<td colspan="<?=$countCols?>" class="service_auto">Услуги автосервиса:</td>
				</tr>
				<?endforeach;?>
			</tbody>
		</table>
		<?$APPLICATION->IncludeComponent(
			"luxar:super",
			"store_amount",
			Array(
				"CACHE_TIME" => 3600,
				"ELEMENT_ID" => $arResult['IDs'],
				"city_only" => 'Y'
			)
		);?>
	</div>
	
	<div id="order_step_2">
		<div class="bx_ordercart_order_pay">
			<div class="bx_ordercart_order_pay_left">
				<div id="error_container">
				<?
				if(!empty($arResult["ERROR"]) && $arResult["USER_VALS"]["FINAL_STEP"] == "Y")
				{
					foreach($arResult["ERROR"] as $v)
						echo ShowError($v);
					?>
					<script type="text/javascript">
						top.BX.scrollToNode(top.BX('ORDER_FORM'));
					</script>
					<?
				}
				?>
				</div>
				<?
				 
				include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/person_type.php");
				include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/props.php");
				include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/delivery.php");
				include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/related_props.php");
				?>
			</div>
			<div class="bx_ordercart_order_pay_right">
				<table class="bx_ordercart_order_sum">
					<div class="bx_ordercart_order_pay_title">Итого</div>
					<tbody>
						<tr>
							<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_WEIGHT_SUM")?></td>
							<td class="custom_t2" class="price"><?=FormateOrderString($arResult["ORDER_WEIGHT_FORMATED"], ' кг')?></td>
						</tr>
						<tr>
							<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_SUMMARY")?></td>
							<td class="custom_t2" class="price"><?=FormateOrderString($arResult["ORDER_PRICE_FORMATED"])?></td>
						</tr>
						<?
						if (doubleval($arResult["DISCOUNT_PRICE"]) > 0)
						{
							?>
							<tr>
								<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_DISCOUNT")?><?if (strLen($arResult["DISCOUNT_PERCENT_FORMATED"])>0):?> (<?echo $arResult["DISCOUNT_PERCENT_FORMATED"];?>)<?endif;?>:</td>
								<td class="custom_t2" class="price"><?=FormateOrderString($arResult["DISCOUNT_PRICE_FORMATED"])?></td>
							</tr>
							<?
						}
						if(!empty($arResult["TAX_LIST"]))
						{
							foreach($arResult["TAX_LIST"] as $val)
							{
								?>
								<tr>
									<td class="custom_t1" class="itog"><?=$val["NAME"]?> <?=$val["VALUE_FORMATED"]?>:</td>
									<td class="custom_t2" class="price"><?=$val["VALUE_MONEY_FORMATED"]?></td>
								</tr>
								<?
							}
						}
						if (doubleval($arResult["DELIVERY_PRICE"]) > 0)
						{
							?>
							<tr>
								<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_DELIVERY")?></td>
								<td class="custom_t2" class="price"><?=FormateOrderString($arResult["DELIVERY_PRICE_FORMATED"])?></td>
							</tr>
							<?
						}
						if (strlen($arResult["PAYED_FROM_ACCOUNT_FORMATED"]) > 0)
						{
							?>
							<tr>
								<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_PAYED")?></td>
								<td class="custom_t2" class="price"><?=FormateOrderString($arResult["PAYED_FROM_ACCOUNT_FORMATED"])?></td>
							</tr>
							<?
						}
	
						if ($bUseDiscount):
						?>
							<tr>
								<td class="custom_t1"></td>
								<td class="custom_t2" style="text-decoration:line-through; color:#828282;"><?=FormateOrderString($arResult["PRICE_WITHOUT_DISCOUNT"])?></td>
							</tr>
						<?
						endif;
						?>
							<tr class="itog">
								<td class="fwb">Всего к оплате</td>
								<td class="fwb" id="allSum_FORMATED">
									<?=FormateOrderString($arResult["ORDER_TOTAL_PRICE_FORMATED"])?>
								</td>
							</tr>
					</tbody>
				</table>
				<div class="bx_section">
					<h4><?=GetMessage("SOA_TEMPL_SUM_COMMENTS")?></h4>
					<div class="bx_block w100"><textarea name="ORDER_DESCRIPTION" id="ORDER_DESCRIPTION" style="max-width:100%;min-height:120px"><?=$arResult["USER_VALS"]["ORDER_DESCRIPTION"]?></textarea></div>
					<input type="hidden" name="" value="">
					<div class="clearfix"></div>
				</div>
				
				<? include($_SERVER["DOCUMENT_ROOT"].$templateFolder."/paysystem.php"); ?>
			</div>
			<div class="clearfix"></div>
		</div>
		<div class="bx_ordercart_order_pay_center">
			<?php /*?><script src="/bitrix/templates/intercom2016/js/jquery.form.min.js"></script><?php */?>
			<a href="#" onclick="return top.BX.saleOrderAjax.checkConfirmOrder();" id="order_continue" class="btn">Продолжить</a>
		</div>
	</div>
	
	<div id="order_step_3" style="display:none;">
		<div class="bx_ordercart_order_pay">
			<div class="bx_ordercart_order_pay_left">
				<div class="bx_section">
					<h4>Параметры заказа</h4>
					<div class="order-params" id="order_params"></div>
				</div>
				<div class="bx_section">
					<h4>Параметры доставки</h4>
					<div class="order-params" id="order_delivery"></div>
				</div>
				<div class="bx_section" style="margin-bottom:0">
					<div class="order-params" style="margin-bottom:0">
						<ul>
							<li><a href="#" class="btn btn-white" onClick="return top.BX.saleOrderAjax.changeOrderData();">Изменить данные</a></li>
						</ul>
					</div>
				</div>
			</div>
			<div class="bx_ordercart_order_pay_right">
				<table class="bx_ordercart_order_sum">
					<div class="bx_ordercart_order_pay_title">Итого</div>
					<tbody>
						<tr>
							<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_WEIGHT_SUM")?></td>
							<td class="custom_t2" class="price"><?=FormateOrderString($arResult["ORDER_WEIGHT_FORMATED"], ' кг')?></td>
						</tr>
						<tr>
							<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_SUMMARY")?></td>
							<td class="custom_t2" class="price"><?=FormateOrderString($arResult["ORDER_PRICE_FORMATED"])?></td>
						</tr>
						<?
						if (doubleval($arResult["DISCOUNT_PRICE"]) > 0)
						{
							?>
							<tr>
								<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_DISCOUNT")?><?if (strLen($arResult["DISCOUNT_PERCENT_FORMATED"])>0):?> (<?echo $arResult["DISCOUNT_PERCENT_FORMATED"];?>)<?endif;?>:</td>
								<td class="custom_t2" class="price"><?=FormateOrderString($arResult["DISCOUNT_PRICE_FORMATED"])?></td>
							</tr>
							<?
						}
						if(!empty($arResult["TAX_LIST"]))
						{
							foreach($arResult["TAX_LIST"] as $val)
							{
								?>
								<tr>
									<td class="custom_t1" class="itog"><?=$val["NAME"]?> <?=$val["VALUE_FORMATED"]?>:</td>
									<td class="custom_t2" class="price"><?=$val["VALUE_MONEY_FORMATED"]?></td>
								</tr>
								<?
							}
						}
						if (doubleval($arResult["DELIVERY_PRICE"]) > 0)
						{
							?>
							<tr>
								<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_DELIVERY")?></td>
								<td class="custom_t2" class="price"><?=FormateOrderString($arResult["DELIVERY_PRICE_FORMATED"])?></td>
							</tr>
							<?
						}
						if (strlen($arResult["PAYED_FROM_ACCOUNT_FORMATED"]) > 0)
						{
							?>
							<tr>
								<td class="custom_t1" class="itog"><?=GetMessage("SOA_TEMPL_SUM_PAYED")?></td>
								<td class="custom_t2" class="price"><?=FormateOrderString($arResult["PAYED_FROM_ACCOUNT_FORMATED"])?></td>
							</tr>
							<?
						}
	
						if ($bUseDiscount):
						?>
							<tr>
								<td class="custom_t1"></td>
								<td class="custom_t2" style="text-decoration:line-through; color:#828282;"><?=FormateOrderString($arResult["PRICE_WITHOUT_DISCOUNT"])?></td>
							</tr>
						<?
						endif;
						?>
							<tr class="itog">
								<td class="fwb">Всего к оплате</td>
								<td class="fwb" id="allSum_FORMATED">
									<?=FormateOrderString($arResult["ORDER_TOTAL_PRICE_FORMATED"])?>
								</td>
							</tr>
					</tbody>
				</table>
				<div class="form-line" style="padding:0 20px;">
					<?$APPLICATION->IncludeComponent(
						"luxar:super",
						"polozhenie",
						Array(
							"COMPONENT_TEMPLATE" => "polozhenie",
							"BTN_ID" => "ORDER_CONFIRM_BUTTON",
						)
					);?>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
		<div class="bx_ordercart_order_pay_center">
			<a href="javascript:void();" onclick="submitForm('Y'); return false;" id="ORDER_CONFIRM_BUTTON" class="btn">Подтвердить заказ</a>
		</div>
	</div>
</div>
