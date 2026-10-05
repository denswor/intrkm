<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if($arParams["DISPLAY_TOP_PAGER"]):?>
    <?=$arResult["NAV_STRING"]?>

    <? if(empty($arResult["NAV_STRING"])) print '<br>' ?>

<?endif;?>

<ul class="shop_list">

    <? foreach($arResult['ITEMS'] as $item):?>

        <li class="item">
            <h2><a href="<?=$item['DETAIL_PAGE_URL']?>"><?=$item['NAME']?></a></h2>
            <div class="item_content">
            
            	<div class="catalog_item_right">
                
	                <p><a href="<?=$item['DETAIL_PAGE_URL']?>#saloon_map" class="btn btn-red">схема проезда</a></p>
                	
                	<?php /*?><?if($item['HAS_ACTIONS']):?>
                    <span class="label_icon_container">
                        <a href="<?=$item['DETAIL_PAGE_URL']?>#actions" title="Просмотр акций" class="label_icon_akciya">
                        	<span></span> Акции
                        </a>
                    </span>
                    <?endif;?><?php */?>
                	
                </div>
                
                <div class="catalog_item_left">
                    <span class="photo"><a href="<?=$item['DETAIL_PAGE_URL']?>"><img src="<?=$item['DETAIL_PICTURE']['src']?>" alt="<?=$item['NAME']?>"></a></span>
                </div>
            	
                <div class="catalog_item_center">
                	<ul class="catalog_item_props">
                    	<li>Телефон: <span><?=$item['PROPERTIES']['PHONE']['VALUE']?></span></li>
                        <? if (!empty($mob_phone)):?>
                        <li>Моб. телефон: <span><?=$mob_phone?></span>
                        <? endif;?>
                        
                        <li>Режим работы:<br>
                        	<span><?=$item['WORKING_HOURS_1']?><br />
                       		<?=$item['WORKING_HOURS_2']?><br />
                        	<?=$item['WORKING_HOURS_3']?></span>
                        </li>
                    </ul>
                    
                    <?php /*?><div class="my_store"><label><input class="checkbox set_my_shop" type="checkbox" rel="<?=$item['ID']?>" <?if($GLOBALS['USER_SHOP_ID'] == $item['ID']):?>checked<?endif;?> > Мой магазин</label></div><?php */?>
                    
                </div>
                
                <div class="clearfix"></div>
            </div>
        </li>

    <? endforeach;?>

</ul>

<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
    <?=$arResult["NAV_STRING"]?>
<?endif;?>