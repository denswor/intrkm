<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<? if(!empty($arResult['ERRORS']['FATAL'])):?>

	<?foreach($arResult['ERRORS']['FATAL'] as $error):?>
		<?=ShowError($error)?>
	<?endforeach?>

<? else:?>

	<? if(!empty($arResult['ERRORS']['NONFATAL'])):?>

		<?foreach($arResult['ERRORS']['NONFATAL'] as $error):?>
			<?=ShowError($error)?>
		<?endforeach?>

	<? endif?>
    <?/*
	<div class="bx_my_order_switch">

		<?$nothing = !isset($_REQUEST["filter_history"]) && !isset($_REQUEST["show_all"]);?>

		<?if($nothing || isset($_REQUEST["filter_history"])):?>
			<a class="bx_mo_link btn btn-white" href="<?=$arResult["CURRENT_PAGE"]?>?show_all=Y"><?=GetMessage('SPOL_ORDERS_ALL')?></a>
		<?endif?>

		<?if($_REQUEST["filter_history"] == 'Y' || $_REQUEST["show_all"] == 'Y'):?>
			<a class="bx_mo_link btn btn-white" href="<?=$arResult["CURRENT_PAGE"]?>?filter_history=N"><?=GetMessage('SPOL_CUR_ORDERS')?></a>
		<?endif?>

		<?if($nothing || $_REQUEST["filter_history"] == 'N' || $_REQUEST["show_all"] == 'Y'):?>
			<a class="bx_mo_link btn btn-white" href="<?=$arResult["CURRENT_PAGE"]?>?filter_history=Y"><?=GetMessage('SPOL_ORDERS_HISTORY')?></a>
		<?endif?>

	</div>
    */?>
	<? if(!empty($arResult['ORDERS'])):?>

		<? //foreach($arResult["ORDER_BY_STATUS"] as $key => $group):?>

			<? foreach($arResult['ORDERS'] as $k => $order):?>

				<?/* if(!$k):*/?><!--

					<div class="bx_my_order_status_desc">

						<h2><?/*=GetMessage("SPOL_STATUS")*/?> "<?/*=$arResult["INFO"]["STATUS"][$key]["NAME"] */?>"</h2>
						<div class="bx_mos_desc"><?/*=$arResult["INFO"]["STATUS"][$key]["DESCRIPTION"] */?></div>

					</div>

				--><?/* endif*/?>

				<div class="bx_my_order">
					
					<div class="bx_catalog_item_container">
						<div class="catalog_item_header">
							<div class="bx_catalog_item_title">
								<a href="<?=$order["ORDER"]["URL_TO_DETAIL"]?>">
									<?=GetMessage('SPOL_ORDER')?> <?=GetMessage('SPOL_NUM_SIGN')?><?=$order["ORDER"]["ACCOUNT_NUMBER"]?>
									<?if(strlen($order["ORDER"]["DATE_INSERT_FORMATED"])):?>
										<?=GetMessage('SPOL_FROM')?> <?=$order["ORDER"]["DATE_INSERT_FORMATED"];?>
									<?endif?>
								</a>
							</div>
						</div>
						<div class="catalog_item_content">
							<div class="catalog_item_right">
								<div class="quantity" style="color:<?=$arResult["INFO"]["STATUS"][$order["ORDER"]['STATUS_ID']]['COLOR']?>;">
									<?=$arResult["INFO"]["STATUS"][$order["ORDER"]['STATUS_ID']]["NAME"]?>
								</div>
								<div class="buttons">
									<a href="<?=$order["ORDER"]["URL_TO_DETAIL"]?>" class="btn btn-black">Подробнее</a><br><br>
									<a href="<?=$order["ORDER"]["URL_TO_COPY"]?>"><?=GetMessage('SPOL_REPEAT_ORDER')?></a><br>
								<? if($order["ORDER"]["CANCELED"] != "Y"):?>
									<a href="<?=$order["ORDER"]["URL_TO_CANCEL"]?>"><?=GetMessage('SPOL_CANCEL_ORDER')?></a>
								<? endif?>
								</div>
							</div>
							
							<div class="catalog_item_left">
								<ul class="catalog_item_props">
									<li><?=GetMessage('SPOL_PAY_SUM')?>: <span><?=$order["ORDER"]["FORMATED_PRICE"]?></span></li>
									<li><?=GetMessage('SPOL_PAYED')?>: <span><?=GetMessage('SPOL_'.($order["ORDER"]["PAYED"] == "Y" ? 'YES' : 'NO'))?></span></li>

									<? // PAY SYSTEM ?>
									<?if(intval($order["ORDER"]["PAY_SYSTEM_ID"])):?>
										<li><?=GetMessage('SPOL_PAYSYSTEM')?>: <span><?=$arResult["INFO"]["PAY_SYSTEM"][$order["ORDER"]["PAY_SYSTEM_ID"]]["NAME"]?></span></li>
									<?endif?>

									<? // DELIVERY SYSTEM ?>
									<?if($order['HAS_DELIVERY']):?>

										<li><?=GetMessage('SPOL_DELIVERY')?>:
											<span>
										<?if(intval($order["ORDER"]["DELIVERY_ID"])):?>
											<?=$arResult["INFO"]["DELIVERY"][$order["ORDER"]["DELIVERY_ID"]]["NAME"]?>
										<?elseif(strpos($order["ORDER"]["DELIVERY_ID"], ":") !== false):?>
											<?$arId = explode(":", $order["ORDER"]["DELIVERY_ID"])?>
											<?=$arResult["INFO"]["DELIVERY_HANDLERS"][$arId[0]]["NAME"]?> (<?=$arResult["INFO"]["DELIVERY_HANDLERS"][$arId[0]]["PROFILES"][$arId[1]]["TITLE"]?>)
										<?endif?>
											</span>
										</li>
									<?endif?>

										<li><?=GetMessage('SPOL_BASKET')?>:
											<ol class="bx_item_list">
											<? foreach ($order["BASKET_ITEMS"] as $item):?>
												<li>
													<? if(strlen($item["DETAIL_PAGE_URL"])):?>
														<a href="<?=$item["DETAIL_PAGE_URL"]?>" target="_blank">
													<? endif?>
														<?=$item['NAME']?>
													<? if(strlen($item["DETAIL_PAGE_URL"])):?>
														</a> 
													<? endif?>
													<nobr>&nbsp;&mdash; <?=$item['QUANTITY']?> <?=(isset($item["MEASURE_NAME"]) ? $item["MEASURE_NAME"] : GetMessage('SPOL_SHT'))?></nobr>
												</li>
											<? endforeach?>
											</ol>
										</li>
									</ul>								
							</div>
							<div class="clearfix"></div>
						</div>
					</div>
				</div>

			<? endforeach?>

		<? //endforeach?>

		<? if(strlen($arResult['NAV_STRING'])):?>
			<?=$arResult['NAV_STRING']?>
		<? endif?>

	<? else:?>
		<?=GetMessage('SPOL_NO_ORDERS')?>
	<? endif?>

<?endif?>