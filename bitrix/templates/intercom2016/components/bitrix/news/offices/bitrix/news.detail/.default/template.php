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
    </div>
	<div class="clearfix"></div>
	
	<? if(!empty($arResult['DETAIL_TEXT'])):?>
			<?=$arResult['DETAIL_TEXT']?>
		<? endif;?>

    <?if(!empty($arResult['PROPERTIES']['LOCATION']['VALUE'])):?>
        <h2><a name='map'></a>Схема проезда</h2>
        <div id="saloon_map" class="map"></div>
    <?endif;?>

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


