<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="shop_item_block">
    <h1><?=$arResult['NAME']?></h1>

   <? if(!empty($arResult['DETAIL_PICTURE']['SRC'])):?>
   		<div class="shop_photo">
	        <img src="<?=$arResult['DETAIL_PICTURE']['SRC']?>" alt="<?=$arResult['NAME']?>" />
		</div>
    <? endif;?>
	
    <div class="shop_info">
		
		<div class="address_container">
			<h2>Контакты</h2>
			<ul>
				<li>
					Адрес:
					<span><? if(!empty($arResult['CITY']['NAME'])):?>г. <?=$arResult['CITY']['NAME']?>,<?endif;?>
                	<? if(!empty($arResult['PROPERTIES']['ADDRESS']['VALUE'])):?><?=$arResult['PROPERTIES']['ADDRESS']['VALUE']?><?endif;?></span>
				</li>
				<? if(!empty($arResult['PROPERTIES']['PHONE']['VALUE'])):?><li>Телефон: <span><?=$arResult['PROPERTIES']['PHONE']['VALUE']?></span></li><?endif;?>
				<? if(!empty($arResult['PROPERTIES']['FAX']['VALUE'])):?><li>Факс: <span><?=$arResult['PROPERTIES']['FAX']['VALUE']?></span></li><?endif;?>
				<? if(!empty($arResult['PROPERTIES']['EMAIL']['VALUE'])):?><li>E-mail: <span><a href="mailto:<?=$arResult['PROPERTIES']['EMAIL']['VALUE']?>"><?=$arResult['PROPERTIES']['EMAIL']['VALUE']?></span></a></li><?endif;?>
				<? if(!empty($arResult['WORKING_HOURS'])):?><li>Режим работы: <span><?=$arResult['WORKING_HOURS']?></span></li><?endif;?>
			</ul>
		</div>
		<? if(!empty($arResult['SERVICES'])):?>
			<div class="services_container">
				<h2>Услуги</h2>
				<ul>
					<? foreach($arResult['SERVICES'] as $service):?>
					<li<? if(!empty($service['PREVIEW_PICTURE'])):?> style="background-image:url(<?=$service['PREVIEW_PICTURE']['SRC']?>);"<? endif;?>>
						<? if(!empty($service['ARTICLE_LINK'])):?><a href="<?=$service['ARTICLE_LINK']?>"><?endif;?><?=$service['NAME']?><? if(!empty($service['ARTICLE_LINK'])):?></a><?endif;?>
					</li>
					<? endforeach;?>
				</ul>
			</div>
		<? endif;?>
		<div class="clearfix"></div>
		
		<? if(!empty($arResult['DETAIL_TEXT'])):?>
			<h2>О магазине</h2>
			<?=$arResult['DETAIL_TEXT']?>
		<? endif;?>
    </div>

   <?php /*?> <div class="my_store"><label><input class="checkbox set_my_shop" type="checkbox" rel="<?=$arResult['ID']?>" <?if($GLOBALS['USER_SHOP_ID'] == $arResult['ID']):?>checked<?endif;?>> Мой магазин</label></div><?php */?>

    

    <?php /*?><div class="services_end_departaments">

        

        <?if(!empty($arResult['SECTIONS'])):?>
        <div class="departaments">
            <h2 class="block_h">В магазине</h2>
            <ul>
                <?foreach($arResult['SECTIONS'] as $section):?>
                <li>
                    <?if(!empty($section['PREVIEW_PICTURE'])):?>
                        <img class="icon" src="<?=$section['PREVIEW_PICTURE']['SRC']?>" width="<?=$section['PREVIEW_PICTURE']['WIDTH']?>" height="<?=$section['PREVIEW_PICTURE']['HEIGHT']?>" alt="<?=$section['NAME']?>">
                    <?endif;?>

                    <?if(!empty($section['ARTICLE_LINK'])):?><a href="<?=$section['ARTICLE_LINK']?>"><?endif;?><?=$section['NAME']?><?if(!empty($section['ARTICLE_LINK'])):?></a><?endif;?>

                </li>
                <?endforeach;?>
            </ul>
        </div>
        <?endif;?>
    </div>

    <?endif;?>

	*/?>
    <?if(!empty($arResult['PROPERTIES']['LOCATION']['VALUE'])):?>
        <h2><a name='map'></a>Схема проезда</h2>
		<p><label><input class="checkbox" id="show_other_store" type="checkbox">Показать на карте все магазины</label></p>
        <div id="saloon_map" class="map"></div>
    <?endif;?>


    <? /*if(!empty($arResult['CITY_SHOPS'])):?>

    <div class="other_shop">
        <h2 class="block_h">Другие магазины в <?=$arResult['CITY']['PROPERTY_NAME2_VALUE']?></h2>

        <ul class="shop_list">

            <?foreach($arResult['CITY_SHOPS'] as $shop):?>
            <li class="item">
                <h2><a href="<?=$shop['DETAIL_PAGE_URL']?>"><?=$shop['NAME']?></a></h2>
                <div class="item_content">

                    <span class="photo"><a href="<?=$shop['DETAIL_PAGE_URL']?>"><img src="<?=$shop['DETAIL_PICTURE']['SRC']?>" alt="<?=$shop['NAME']?>"></a></span>

                    <?if($shop['HAS_ACTIONS']):?>
                    <a href="<?=$shop['DETAIL_PAGE_URL']?>#actions" title="Просмотр акций"><img class="action_icon" src="<?=SITE_TEMPLATE_PATH?>/images/icon_shop_list_action.png" width="102" height="46" alt="Акция"></a>
                    <?endif;?>

                    <dl class="item_info">
                        <?if(!empty($shop['PROPERTIES']['PHONE']['VALUE'])):?><dt>телефон:</dt> <dd><?=$shop['PROPERTIES']['PHONE']['VALUE']?></dd><?endif;?>
                        <?if(!empty($shop['WORKING_HOURS'])):?><dt>режим работы:</dt> <dd><?=$shop['WORKING_HOURS']?></dd><?endif;?>
                    </dl>
                    <div class="more"><a href="<?=$shop['DETAIL_PAGE_URL']?>#saloon_map">схема проезда</a></div>
                    <div class="my_store"><label><input class="checkbox set_my_shop" type="checkbox" rel="<?=$shop['ID']?>" <?if($GLOBALS['USER_SHOP_ID'] == $shop['ID']):?>checked<?endif;?>> Мой магазин</label></div>
                </div>
            </li>
            <?endforeach;?>

        </ul>
    </div>

    <?endif;*/?>



<?if(!empty($arResult['PROPERTIES']['LOCATION']['VALUE'])):?>
    <script type="text/javascript">

        ymaps.ready(init);

        function init () {
            var myMap = new ymaps.Map("saloon_map", {
                center: [<?=$arResult['PROPERTIES']['LOCATION']['VALUE']?>],
                zoom: 11,
                behaviors: ['scrollZoom', 'drag']
            });

            // собственно просматриваемый магазин
            var basePlacemark = new ymaps.Placemark([<?=$arResult['PROPERTIES']['LOCATION']['VALUE']?>], {
                balloonContentHeader: '<?=addslashes($arResult['NAME'])?>',
                balloonContentBody: '<?=addslashes($arResult['BALLOON_CONTENT'])?>'
            });

            // остальные магазины, показываемые при клике по "Показать на карте"
            var otherCollection = new ymaps.GeoObjectCollection();


            <? $i = 1 ?>
            <?foreach($arResult['CITY_SHOPS'] as $shop):?>
                var otherPlacemark<?=$i?> = new ymaps.Placemark([<?=$shop['PROPERTIES']['LOCATION']['VALUE']?>], {
                    balloonContentHeader: '<?=addslashes($shop['NAME'])?>',
                    balloonContentBody: '<?=addslashes($shop['BALLOON_CONTENT'])?>'
                });
                otherCollection.add(otherPlacemark<?=$i?>);

                <? $i++ ?>
            <?endforeach;?>

            $('#show_other_store').change(function () {
                if( $(this).is(':checked') ) {
                    myMap.geoObjects.add(otherCollection);
                } else {
                    myMap.geoObjects.remove(otherCollection);
                }
            });


            myMap.controls
                .add("mapTools")
                .add("zoomControl");


            myMap.geoObjects
                .add(basePlacemark);

            $.getScript('/bitrix/templates/interkoml/js/nmap-autoswitcher.js', function () {
                var autoSwitcher = new AutoSwitcher();
                autoSwitcher.addToMap(myMap);
            });

        }
    </script>
<?endif;?>

</div>


