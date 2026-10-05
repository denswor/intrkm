<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?php $APPLICATION->SetTitle("\"Интерком-Л\" - Распродажа"); ?>

<? $price_id = $arResult['BASE_PRICE_ID'] ?>
<? $wholesale_price_id = $arResult['WHOLESALE_PRICE_ID'] ?>
<? $wholesale_user = in_array( GetWholesaleUserGroupID(), $USER->GetUserGroupArray() ) ?>

<? ob_start() ?>
<script type="text/javascript">
    var IBLOCK_SECTION_ID = <?=intval($arResult['ID'])?>;
</script>
<? /***********Artice***************/ ?>
<?if(InGroup(UG_OPT)){?>
    <form action="<?=$APPLICATION->GetCurPageParam();?>">
        <div class="catalog_options_block">
        <span>
            Поиск по артикулу или названию:
        </span>
            <div class="naiti articyl">
                <input type="text" id="articyl_find" name="articyl_find" autocomplete="off"
                    <?if($_GET['articyl_find']){?>
                        placeholder='Выполнен поиск по: [<?=$_GET["articyl_find"]?>]'
                    <?}else{?>
                        placeholder="Артикул или Название"
                    <?}?>
                    />

            </div>
            <?if($_GET['articyl_find']){?>
                <div class="btn-cont"><a class="btnn" href="<?=$APPLICATION->GetCurPageParam("", array('articyl_find'));?>">Сбросить</a></div>
            <?}else{?>

                <div class="btn-cont"><input class="btn" type="submit" value="Найти товар" /> <?//<a href="<?=$APPLICATION->GetCurPageParam('article=1');">Найти товар</a>?></div>

            <?}?>
        </div>
    </form>
<?}?>



<div class="catalog_options_block">

    <dl class="view">
        <dt>Вид:</dt>
        <?if(InGroup(UG_OPT)){?>
            <dd><div class="clik2 <?if($arResult['SHOW_MINIMIZED'] == 3){echo "active";}?>"></div></dd>
        <?}?>
        <dd><div class="clik <?if($arResult['SHOW_MINIMIZED'] == 1){echo "active";}?>"></div></dd>
        <dd><div class="clik1 <?if($arResult['SHOW_MINIMIZED'] == 2){echo "active";}?>"></div></dd>
    </dl>

    <dl class="sort">
        <dt>Сортировка:</dt>
        <?if(!InGroup(UG_OPT)){?>
            <dd class="first"><?

                $opposite_sort = '';

                //if( in_array($arParams['ELEMENT_SORT_FIELD'], array('PROPERTY_PRICE_ORDER_DESC', 'PROPERTY_PRICE_ORDER_ASC')) )
                if($arParams['ELEMENT_SORT_FIELD'] == 'catalog_PRICE_3') {
                    if($arParams['ELEMENT_SORT_ORDER'] == 'desc')
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48_down.png" alt="desc"/> <?
                        $opposite_sort = 'asc';
                    }
                    else
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48.png" alt="asc"/> <?
                        $opposite_sort = 'desc';
                    }
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=catalog_PRICE_3&order='.$opposite_sort, array('sort', 'order')) ?>">цена</a> <?
                }
                else
                {
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=catalog_PRICE_3&order=asc', array('sort', 'order'))?>">цена</a> <?
                }
                ?>
            </dd>
        <?}else{?>
            <dd class="first"><?

                $opposite_sort = '';

                if( in_array($arParams['ELEMENT_SORT_FIELD'], array('PROPERTY_PRICE_ORDER_DESC', 'PROPERTY_PRICE_ORDER_ASC')) )
                {
                    if($arParams['ELEMENT_SORT_ORDER'] == 'DESC')
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48_down.png" alt="desc"/> <?
                        $opposite_sort = 'asc';
                    }
                    else
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48.png" alt="asc"/> <?
                        $opposite_sort = 'desc';
                    }
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=catalog_PRICE_3&order='.$opposite_sort, array('sort', 'order')) ?>">рейтинг</a> <?
                }
                else
                {
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=catalog_PRICE_3&order=asc', array('sort', 'order'))?>">рейтинг</a> <?
                }
                ?>
            </dd>
        <?}?>

        <dd><?
            if($arParams['ELEMENT_SORT_FIELD'] == 'name')
            {
                if($arParams['ELEMENT_SORT_ORDER'] == 'desc')
                {
                    ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48_down.png" alt="desc"/> <?
                    $opposite_sort = 'asc';
                }
                else
                {
                    ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48.png" alt="asc"/> <?
                    $opposite_sort = 'desc';
                }
                ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=name&order='.$opposite_sort, array('sort', 'order')) ?>">название</a> <?
            }
            else
            {
                ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=name&order=asc', array('sort', 'order'))?>">название</a> <?
            }
            ?>
        </dd>

    </dl>
    <div class="avaliable">

        <?
        /*
        if($_GET['insight'] == '1')
        {
            $insight_link = $APPLICATION->GetCurPageParam('', array('insight'));
        }
        else
        {
            $insight_link = $APPLICATION->GetCurPageParam('insight=1', array('insight'));
        }
        */
        
        if($_GET['insight'] == '0')
        {
            $insight_link = $APPLICATION->GetCurPageParam('', array('insight'));
        }
        else
        {
            $insight_link = $APPLICATION->GetCurPageParam('insight=0', array('insight'));
        }
        ?>

        <?
        if($_GET['novinki'] == '1')
        {
            $novinki_link = $APPLICATION->GetCurPageParam('', array('novinki'));
        }
        else
        {
            $novinki_link = $APPLICATION->GetCurPageParam('novinki=1', array('novinki'));
        }
        ?>

        <?
        if($_GET['akciishow'] == '1')
        {
            $akcii_link = $APPLICATION->GetCurPageParam('', array('akciishow'));
        }
        else
        {
            $akcii_link = $APPLICATION->GetCurPageParam('akciishow=1', array('akciishow'));
        }
        ?>

		<?
		if(isset($_GET['insight']) && $_GET['insight'] == 0) {
			$checked = '';
		}
		else {
			$checked = 'checked';
		}
		?>
        
        <label for="onWarehouseTopCheckboxID"><input class="checkbox" type="checkbox" name="checkbox" id="onWarehouseTopCheckboxID" rel="<?=$insight_link?>" <?=$checked;?> /> В наличии</label>
        <?if(InGroup(UG_OPT)){?>
            <label for="akciiid"><input class="vertical-al" type="checkbox" name="akciicheckbox" id="akciiid" rel="<?=$akcii_link?>" <?if($_GET['akciishow'] == 1):?>checked<?endif;?> /> Акции</label>
            <label for="novinkaid"><input class="vertical-al" type="checkbox" name="novinkacheckbox" id="novinkaid" rel="<?=$novinki_link?>" <?if($_GET['novinki'] == 1):?>checked<?endif;?> /> Новинка</label>
        <?}?>
        <?if(InGroup(UG_OPT)){?>
            <?
            $rsUser = CUser::GetByID($USER->GetId());
            $arUser = $rsUser->Fetch();

            ?>

            <?
            //if($_GET['notonlyoptprice'] == 'Y')
            if(!$arUser['UF_ONLYOPT'])
            {
                $opt_link = $APPLICATION->GetCurPageParam('notonlyoptprice=N', array('notonlyoptprice'));
            }
            else
            {
                $opt_link = $APPLICATION->GetCurPageParam('notonlyoptprice=Y', array('notonlyoptprice'));
            }
            ?>

            <label style="<?/*=(!$arUser['UF_ONLYOPT'])?'font-weight: bold;':''*/?>" for="opt_price">
                <input class="vertical-al" rel="<?=$opt_link?>" type="checkbox" id="opt_price" name="notonlyoptprice" value="Y" <?=(!$arUser['UF_ONLYOPT'])?'checked':''?>>
                Розничный товар
            </label>

        <?}?>
    </div>

    <?if(!InGroup(UG_OPT)){?>
        <div class="compare compare_result_container">#COMPARE_RESULT#</div>
    <?}?>
</div>


<?php /*?>
<div class="vid">

    <span>Вид:</span>

    <div class="clik <?if(!$arResult['SHOW_MINIMIZED']):?>active<?endif;?>"></div>
    <div class="clik1 <?if($arResult['SHOW_MINIMIZED']):?>active<?endif;?>"></div>
    <ul class="sortirovka">
        <li>
            <p>Сортировка:

                <?

                $opposite_sort = '';

                if( in_array($arParams['ELEMENT_SORT_FIELD'], array('PROPERTY_PRICE_ORDER_DESC', 'PROPERTY_PRICE_ORDER_ASC')) )
                {
                    if($arParams['ELEMENT_SORT_ORDER'] == 'DESC')
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48_down.png" alt="desc"/> <?
                        $opposite_sort = 'asc';
                    }
                    else
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48.png" alt="asc"/> <?
                        $opposite_sort = 'desc';
                    }
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=price&order='.$opposite_sort, array('sort', 'order')) ?>">цена</a> <?
                }
                else
                {
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=price&order=asc', array('sort', 'order'))?>">цена</a> <?
                }
                ?>

                |

                <?
                if($arParams['ELEMENT_SORT_FIELD'] == 'NAME')
                {
                    if($arParams['ELEMENT_SORT_ORDER'] == 'DESC')
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48_down.png" alt="desc"/> <?
                        $opposite_sort = 'asc';
                    }
                    else
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48.png" alt="asc"/> <?
                        $opposite_sort = 'desc';
                    }
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=name&order='.$opposite_sort, array('sort', 'order')) ?>">название</a> <?
                }
                else
                {
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=name&order=asc', array('sort', 'order'))?>">название</a> <?
                }
                ?>
            </p>

        </li>
        <li>

            <?
            if($_GET['insight'] == '1')
            {
                $insight_link = $APPLICATION->GetCurPageParam('', array('insight'));
            }
            else
            {
                $insight_link = $APPLICATION->GetCurPageParam('insight=1', array('insight'));
            }
            ?>

            <div class="check">
                <input type="checkbox" name="checkbox" id="onWarehouseTopCheckboxID" rel="<?=$insight_link?>" <?if($_GET['insight'] == 1):?>checked<?endif;?> />
            </div>
            <p><label for="onWarehouseTopCheckboxID">В наличии</label></p>
        </li>
        <li class="compare_result_container">#COMPARE_RESULT#</li>
    </ul>
</div>

<?php */?>

<? /********************************/ ?>

<?if($arParams["DISPLAY_TOP_PAGER"]):?>
    <?=$arResult["NAV_STRING"]?>
<?endif;?>

<? /********************************/ ?>


<?if(InGroup(UG_OPT)){?>
    <style>
        .table_spisok{}
        .spisok_tovara{display: none}
        .table_spisok table{margin-bottom: 20px;}
        .table_spisok th{width:40px; height: 30px; background: #DDEAF0; vertical-align: middle; color: #2F4F64; font-weight: normal; border: 1px solid #CDD1D2}
        .table_spisok td{ text-align: center;  border: 1px solid #CDD1D2; vertical-align: middle; color: #2F4F64;}
    </style>
<?}else{?>
    <style>
        .table_spisok{display: none}
        .spisok_tovara{}
        .table_spisok table{margin-bottom: 20px;}
        .table_spisok th{width:80px; height: 30px; background: #DDEAF0; vertical-align: middle; color: #2F4F64; font-weight: normal; border: 1px solid #CDD1D2}
        .table_spisok td{ text-align: center;  border: 1px solid #CDD1D2; vertical-align: middle; color: #2F4F64;}
    </style>
<?}?>


<?
/*$dbBasketItems = CSaleBasket::GetList(
array(),
array(
    "FUSER_ID" => CSaleBasket::GetBasketUserID(),
    "LID" => SITE_ID,
    "ORDER_ID" => "NULL"
),
false,
false,
array("PRODUCT_ID","QUANTITY")
);
while ($arBascetItems = $dbBasketItems->Fetch())
{
    echo "<pre>";print_r($arBascetItems);echo "</pre>";
}*/
?>


<div class="table_spisok">
    <?if(!empty($arResult['ITEMS'])):?>
        <table>
            <tr>
                <th style="width: 40px">Код</th>
                <th style="width: 94px">Артикул</th>
                <th style="width: 395px">Наименование</th>
                <th style="width: 20px">ед.</th>
                <th style="width: 65px">В заказ</th>
                <th style="width: 25px">Ост.</th>
                <th style="width: 32px">Опт.</th>
                <th style="width: 32px">Розн.</th>
            </tr>

            <?/*
        $arBasketItems = array();

        $dbBasketItems = CSaleBasket::GetList(
            array(
                "NAME" => "ASC",
                "ID" => "ASC"
            ),
            array(
                "FUSER_ID" => CSaleBasket::GetBasketUserID(),
                "LID" => SITE_ID,
                "ORDER_ID" => "NULL"
            ),
            false,
            false,
            array("ID", "CALLBACK_FUNC", "MODULE",
                "PRODUCT_ID", "QUANTITY", "DELAY",
                "CAN_BUY", "PRICE", "WEIGHT")
        );

        while ($arItems = $dbBasketItems->Fetch())
        {
            echo "<pre>";
            //pinrt_r($arItems);
            echo "</pre>";
        }*/
            ?>

            <?foreach($arResult['ITEMS'] as $arItem):?>
                <?/*
    $ID=$arItem['ID'];
    $ar_res = CCatalogProduct::GetByIDEx($ID);
    echo "<br>Товар с кодом ".$ID." имеет следующие параметры:<pre>";
    print_r($ar_res);
    echo "</pre>";*/
                ?>

                <?//print_r($arItem);?>

                <tr>
                    <td><?=$arItem['PROPERTIES']['ID']['VALUE'][0]?></td>
                    <td><?=$arItem['PROPERTIES']['CML2_ARTICLE']['VALUE']?></td>
                    <td style="text-align: left; padding: 5px;">

                        <?if($arItem['PREVIEW_PICTURE']['SRC'] != '/bitrix/templates/interkoml/image/idefault1.png'){?>
                            <div class="img-prewiever">
                                <div class="bublegum">
                                    <img class="prewiev" src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>">
                                    <img class="arrow" src="<?=SITE_TEMPLATE_PATH?>/images/arrow-tr.png">
                                </div>
                                <img class="photo-ico" src="<?=SITE_TEMPLATE_PATH?>/images/photo-ico.png">
                            </div>
                        <?}?>

                        <a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a>
                    </td>
                    <td><?=$arItem['PROPERTIES']['CML2_BASE_UNIT']['VALUE']?></td>
                    <td>
                        <input class="number table-number" rel="<?=$arItem['ID']?>" type="text" name="text" value="#IN_BASKET_<?=$arItem['ID']?>#" style="margin-right: 1px; margin-left: 4px; width:40px; text-align: center" />
                        <div class="table_number">
                            <input type="button" value="+" class="table-plus table-sign" />
                            <input type="button" value="-" class="table-minus table-sign" />
                        </div>
                    </td>
                    <td>
                        <? /*$ID=$arItem['ID'];
                        $ar_res = CCatalogProduct::GetByIDEx($ID);
                        if($ar_res['PRODUCT']['QUANTITY'] < 10){
                            echo $ar_res['PRODUCT']['QUANTITY'];;
                        }elseif($ar_res['PRODUCT']['QUANTITY'] > 10 && $ar_res['PRODUCT']['QUANTITY'] < 50){
                            echo ">10";
                        }elseif($ar_res['PRODUCT']['QUANTITY'] > 50){
                            echo ">50";
                        } */ ?>
                        
                        <?php
							//echo $arItem['CATALOG_QUANTITY'];
							
							if(intval($arItem['CATALOG_QUANTITY']) <= 10) {
								echo $arItem['CATALOG_QUANTITY'];
							}
							elseif($arItem['CATALOG_QUANTITY'] > 10 && $arItem['CATALOG_QUANTITY'] <= 50) {
								echo ">10";
	                        }
	                        elseif($arItem['CATALOG_QUANTITY'] > 50) {
								echo ">50";
							}
							
                        ?>
                    </td>
                    <td>
                        <?/*
            $price_opt = $arItem['CATALOG_PRICE_6'];
            if($price_opt > 0 && $price_opt != $price){print round($price_opt );}else{print "---";};
            */?>
                        <?
                        $price_opt = GetDisplayPriceValue($arItem, $price_id, $wholesale_price_id, $wholesale_user);
                        if($price_opt > 0 && $price_opt != $price) print CurrencyFormatWithSpanOptView($price_opt, 'RUB' );
                        ?>
                    </td>
                    <td>
                        <?
                        $price = $arItem['CATALOG_PRICE_3'];
                        if($price > 0) print round($price);
                        ?>
                    </td>
                </tr>
            <?endforeach;?>
        </table>
    <?else:?>
        <div class="red">По Вашему запросу не найдено товарных позиций. Измените параметры и повторите поиск.</div>
    <?endif;?>
</div>
<div class="spisok_tovara <?if($arResult['SHOW_MINIMIZED']==2):?>show_minimized<?endif;?> ">

    <?if(!empty($arResult['ITEMS'])):?>
        <pre><?//print_r($arResult['ITEMS']);?></pre>

        <ul class="product">

            <?foreach($arResult['ITEMS'] as $arItem):?>

                <li class="row <?if(InGroup(UG_OPT)){?>product-opt<?}?>" data-id="<?=$arItem['ID']?>">
                    <?php if($arItem['PROPERTIES']['IS_DISCOUNT']['VALUE'] == 1):?>
						<img class="newrasp" style="height: 113px; position: absolute; z-index: 8000; " src="/bitrix/templates/interkoml/images/newrasp.png" />
					<?php endif;?>
                    
                    <div class="img_tovar">
						<div class="v-align-fixer" style="display: inline-block; line-height: 100%;	height: 100%; vertical-align: middle;"></div>
                        <?if(!empty($arItem['PREVIEW_PICTURE']['SRC'])):?>
                            <a class="v-align-fix" style="display: inline-block;vertical-align: middle;" href="<?=$arItem['DETAIL_PAGE_URL']?>">
                                <img src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" <?php /*?>width="<?=$arItem['PREVIEW_PICTURE']['WIDTH']?>" height="<?=$arItem['PREVIEW_PICTURE']['HEIGHT']?>"<?php */?> alt="<?=$arItem['PICTURE_ALT']?>" title="<?=$arItem['PICTURE_ALT']?>"/>
                            </a>
                        <?endif;?>
                    </div>

                    <div class="info_spis" style="overflow: visible;">
                        <h2><a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a></h2>

                        <table>

                            <?foreach($arItem['FEATURES'] as &$feature):?>
                                <tr>
                                    <td><?=$feature['NAME']?>:
                                        <span>
                                            <?if(is_array($feature['VALUE'])):?>
                                                <?=implode(', ', $feature['VALUE'])?>
                                            <?else:?>
                                                <?=$feature['VALUE']?>
                                            <?endif;?>
                                        </span>
                                    </td>
                                </tr>
                            <?endforeach;?>
                            <tr>
                                <td>
                                    <a href="<?=$arItem['DETAIL_PAGE_URL']?>">Подробнее</a>
                                </td>
                            </tr>
                        </table>

                        <div class="chec_buy" style="margin-bottom: 40px;">
                            #COMPARE_<?=$arItem['ID']?>#

                        </div>
                        
                       

                        <?if($arItem['IS_ACTION']):?>
                            <div class="new"><a href="">АКЦИЯ</a></div>
                        <?endif;?>

                    </div>

                        


                    <div class="price">

                        <?if(InGroup(UG_OPT)){?>

                            <div class="cena3 short grey">
                                <?
                                $price = GetDisplayPriceValue($arItem, $price_id, price_id, $wholesale_user);
                                if($price > 0) print '<span>розн</span>: '. round($price); //CurrencyFormatWithSpan($price, 'RUB' );
                                ?>
                            </div>

                            <div class="cena3 short">
                                <?
                                $price_opt = GetDisplayPriceValue($arItem, $price_id, $wholesale_price_id, $wholesale_user);
                                if($price_opt > 0 && $price_opt != $price) print '<span>опт:</span> '.CurrencyFormatWithSpan($price_opt, 'RUB' );
                                ?>
                            </div>


                        <?}else{?>


                            <?if($arItem['PROPERTIES']['OLD_PRICE']['VALUE'] > 0):?>
                                <div class="cena3"  style="text-align: left !important;">
                                    <tag style="color: red !important;">
                                    <?
                                    $price = GetDisplayPriceValue($arItem, $price_id, $wholesale_price_id, $wholesale_user);
                                    if($price > 0) print CurrencyFormatWithSpan($price, 'RUB' );
                                    ?>
                                    </tag>&nbsp;&nbsp;
                                    <span style="position: relative; color: #2A4A70 !important; text-decoration: line-through; width: auto; font-size: 16px; margin: 0 10px 0 0 !important; padding: 0 !important; ">
                                        <?=$arItem['PROPERTIES']['OLD_PRICE']['VALUE']?> <span style="font-size: 13px;">руб.</span>
                                    </span>
                                </div>
                            <?else:?>
                                <div class="cena3">
                                    <?
                                    $price = GetDisplayPriceValue($arItem, $price_id, $wholesale_price_id, $wholesale_user);
                                    if($price > 0) print CurrencyFormatWithSpan($price, 'RUB' );
                                    ?>
                                </div>
                            <?endif;?>

                        <?}?>


                        <?/* if($arItem['CATALOG_QUANTITY']>0):?>
                            <div class="nalichie">В наличии</div>
                        <?else:?>
                            <div class="net">Отсутствует</div>
                        <?endif; */?>
                        
                        <?if($arItem['CATALOG_QUANTITY']>0):?>
							<div class="nalichie">В наличии</div>
						<?endif;?>
                        

                        <?if($arItem['CAN_BUY']):?>
							<?if($arItem['CATALOG_QUANTITY'] == 0 && $arItem['ENROUTE'] == 1):?>
								<div class="net_1"><?php echo $arItem['STOCK']; ?></div>
							<?elseif($arItem['CATALOG_QUANTITY'] == 0 && ($arItem['ENROUTE'] == 0 || $arItem['ENROUTE'] == '')):?>
								<div class="net_2"><?php echo $arItem['STOCK']; ?></div>
							<?endif;?>
							
                        
							<!--
                            <input class="number" type="text" name="text" value="1" />
                            <div class="number_option">
                                <input type="button" value="+" class="plus" />
                                <input type="button" value="-" class="minus" />
                            </div>
							-->
                            <div class="buy">
                                #BUY_<?=$arItem['ID']?>#
                            </div>
                            
                            #BUY_ONECLICK_<?=$arItem['ID']?>#

                        <?else:?>
                        
                            <div class="buy">
                                <div class="sub_buy4">
                                    <input type="button" value="Нет в продаже">
                                </div>
                            </div>

                        <?endif;?>


                    </div>
                </li>

                <li class="column <?if(InGroup(UG_OPT)){?>column-opt<?}?>">
                    <h2><a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a></h2>

                    <?if($arItem['CATALOG_QUANTITY']>0):?>
                        <p><img src="<?=SITE_TEMPLATE_PATH?>/image/49.png" alt="в наличии"/>В наличии</p>
                    <?else:?>
                        <p><img src="<?=SITE_TEMPLATE_PATH?>/image/50.png" alt="отсутсвует"/>Отсутствует</p>
                    <?endif;?>


                    

					<?if($arItem['PROPERTIES']['IS_DISCOUNT']['VALUE'] == 1):?>
						<img class="newrasp" style="height: 113px; position: absolute; z-index: 8000; " src="/bitrix/templates/interkoml/images/newrasp.png" />
					<?endif;?>
					
					<div class="img_tovar2">
						<div class="v-align-fixer" style="display: inline-block; line-height: 100%;	height: 100%; vertical-align: middle;"></div>					
						<?if(!empty($arItem['PREVIEW_PICTURE']['SRC'])):?>
							<a class="v-align-fix" style="display: inline-block;vertical-align: middle;" href="<?=$arItem['DETAIL_PAGE_URL']?>"><img src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" <?php /*?>width="<?=$arItem['PREVIEW_PICTURE']['WIDTH']?>" height="<?=$arItem['PREVIEW_PICTURE']['HEIGHT']?>"<?php */?> alt="<?=$arItem['NAME']?>" title="<?=$arItem['NAME']?>"/></a>
						<? endif;?>
					</div>
                   

                    #BUY_ONECLICK_SMALL_<?=$arItem['ID']?>#
 
                    <div class="buy">
                        <?if($arItem['CAN_BUY']):?>
                            <?if(InGroup(UG_OPT)){?>

                                #BUY_SMALL_<?=$arItem['ID']?>#

                                <?if($price_opt && $price_opt != $price){?>
                                    <ul class="opt-price">
                                        <li><span>опт.</span><br><?= print round($price_opt); ?></li>
                                        <li style="color: #6D6D6D;"><span>розн.</span><br><?= print round($price);?></li>
                                    </ul>
                                <?}else{?>
									
                                    <p class="grey"><span>розн.</span><br><?= print round($price);?></p>
                                    
                                <?}?>
                            <?}else{?>
								<? 	if($arItem['PROPERTIES']['OLD_PRICE']['VALUE'] > 0) {
										$style = 'color: red !important;';
									}
									else {
										$style = '';
									}
								?>
                                <p style="<? echo $style; ?>"><?=CurrencyFormatWithSpan($price, 'RUB' )?></p>
                                
                            <?}?>
                            <?if(!InGroup(UG_OPT)){?>
                                #BUY_SMALL_<?=$arItem['ID']?>#
                            <?}?>
                        <?else:?>
                            <?if(!InGroup(UG_OPT)){?>
                                <div class="basket2">
                                    <input value="" type="button">
                                </div>
                            <?}?>
                        <?endif;?>
                    </div>



                </li>

            <?endforeach?>
        </ul>

    <?else:?>
        <div class="red">По Вашему запросу не найдено товарных позиций. Измените параметры и повторите поиск.</div>
    <?endif;?>



    <div class="clear"></div>
</div>

<? /********************************/ ?>

<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
    <?=$arResult["NAV_STRING"]?>
<?endif;?>

<? /********************************/ ?>

<?if(count($arResult['ITEMS']) > 5):?>

    <div class="catalog_options_block">

        <dl class="view">
            <dt>Вид:</dt>
            <?if(InGroup(UG_OPT)){?>
                <dd><div class="clik2 <?if($arResult['SHOW_MINIMIZED'] == 3){echo "active";}?>"></div></dd>
            <?}?>
            <dd><div class="clik <?if($arResult['SHOW_MINIMIZED'] == 1){echo "active";}?>"></div></dd>
            <dd><div class="clik1 <?if($arResult['SHOW_MINIMIZED'] == 2){echo "active";}?>"></div></dd>
        </dl>


        <dl class="sort">
            <dt>Сортировка:</dt>
            <?if(!InGroup(UG_OPT)){?>
                <dd class="first"><?

                    $opposite_sort = '';

                    if( in_array($arParams['ELEMENT_SORT_FIELD'], array('PROPERTY_PRICE_ORDER_DESC', 'PROPERTY_PRICE_ORDER_ASC')) )
                    {
                        if($arParams['ELEMENT_SORT_ORDER'] == 'DESC')
                        {
                            ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48_down.png" alt="desc"/> <?
                            $opposite_sort = 'asc';
                        }
                        else
                        {
                            ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48.png" alt="asc"/> <?
                            $opposite_sort = 'desc';
                        }
                        ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=price&order='.$opposite_sort, array('sort', 'order')) ?>">цена</a> <?
                    }
                    else
                    {
                        ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=price&order=asc', array('sort', 'order'))?>">цена</a> <?
                    }
                    ?>
                </dd>
            <?}else{?>
                <dd class="first"><?

                    $opposite_sort = '';

                    if( in_array($arParams['ELEMENT_SORT_FIELD'], array('PROPERTY_PRICE_ORDER_DESC', 'PROPERTY_PRICE_ORDER_ASC')) )
                    {
                        if($arParams['ELEMENT_SORT_ORDER'] == 'DESC')
                        {
                            ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48_down.png" alt="desc"/> <?
                            $opposite_sort = 'asc';
                        }
                        else
                        {
                            ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48.png" alt="asc"/> <?
                            $opposite_sort = 'desc';
                        }
                        ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=price&order='.$opposite_sort, array('sort', 'order')) ?>">рейтинг</a> <?
                    }
                    else
                    {
                        ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=price&order=asc', array('sort', 'order'))?>">рейтинг</a> <?
                    }
                    ?>
                </dd>
            <?}?>

            <dd><?
                if($arParams['ELEMENT_SORT_FIELD'] == 'NAME')
                {
                    if($arParams['ELEMENT_SORT_ORDER'] == 'DESC')
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48_down.png" alt="desc"/> <?
                        $opposite_sort = 'asc';
                    }
                    else
                    {
                        ?> <img src="<?=SITE_TEMPLATE_PATH?>/image/48.png" alt="asc"/> <?
                        $opposite_sort = 'desc';
                    }
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=name&order='.$opposite_sort, array('sort', 'order')) ?>">название</a> <?
                }
                else
                {
                    ?> <a href="<?=$APPLICATION->GetCurPageParam('sort=name&order=asc', array('sort', 'order'))?>">название</a> <?
                }
                ?>
            </dd>

        </dl>
        <div class="avaliable">
            <?
            /*
            if($_GET['insight'] == '1')
            {
                $insight_link = $APPLICATION->GetCurPageParam('', array('insight'));
            }
            else
            {
                $insight_link = $APPLICATION->GetCurPageParam('insight=1', array('insight'));
            }
            
            */
            
            if($_GET['insight'] == '0')
            {
                $insight_link = $APPLICATION->GetCurPageParam('', array('insight'));
            }
            else
            {
                $insight_link = $APPLICATION->GetCurPageParam('insight=0', array('insight'));
            }
            ?>
			
			<?
            if(isset($_GET['insight']) && $_GET['insight'] == 0) {
				$checked = '';
			}
			else {
				$checked = 'checked';
			}
			?>

            <label for="onWarehouseTopCheckboxID"><input class="checkbox" type="checkbox" name="checkbox" id="onWarehouseTopCheckboxID" rel="<?=$insight_link?>" <?=$checked;?> /> В наличии</label>
        </div>
        <div class="compare compare_result_container">#COMPARE_RESULT#</div>

    </div>

<?endif;?>

<? $arResult['CACHED_TPL'] = ob_get_clean() ?>

<? //print "<pre>".print_r($arResult,1)."</pre>" ?>
