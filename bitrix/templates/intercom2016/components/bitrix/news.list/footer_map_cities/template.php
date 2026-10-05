<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<?
$addresses = [];
$cities = [];
foreach($arResult["ITEMS"] as $arItem) {
	if (!isset($cities[$arItem['DISPLAY_PROPERTIES']['CITY']['VALUE']])) {
		$cities[$arItem['DISPLAY_PROPERTIES']['CITY']['VALUE']] = strip_tags($arItem['DISPLAY_PROPERTIES']['CITY']['DISPLAY_VALUE']);
	}
}
?>
<div id="footer_dummy"></div>
<div id="map_container">
	<div class="page_container">
		<div id="footer-address">
			<div class="footer-address-text">
			<p>
                АДРЕСА ФИЛИАЛОВ в городе
                <select name="city" id="current_city">
                    <?foreach ($cities as $k => $v):?>
                        <option value="<?=$k?>"><?=$v?></option>
                    <?endforeach;?>
                </select>
            </p>
            <div id="footer-address-list"></div>
<?
$icn = array(
	'src' => $templateFolder.'/images/map.png',
	'width' => 32,
	'height' => 52,
	'offset' => array(-16, -52)
);
$MAP_STRING = '';


$prop_list = array('PHONE', 'WORKING_HOURS');

$num = $k = 0;
$cnt = sizeof($arResult["ITEMS"]);
foreach($arResult["ITEMS"] as $arItem):

    $data = [
        'ID' => $arItem['ID'],
        'ADDRESS' => $arItem['DISPLAY_PROPERTIES']['ADDRESS']['VALUE'],
        'COORD' => explode(',', $arItem['DISPLAY_PROPERTIES']['LOCATION']['VALUE']),
        'PICTURE' => $arItem['PREVIEW_PICTURE']['SRC'],
    ];

	$num++;
	$k++;

	$baloon = '<div class="map-item-container">';
	
	if (!empty($arItem['PREVIEW_PICTURE']['ID']))
		$baloon.= '<div class="map-image"><img src="'.$arItem['PREVIEW_PICTURE']['SRC'].'" alt="'.$arItem['NAME'].'" /></div>';

	$baloon.= '<div class="map-title">'.$arItem['DISPLAY_PROPERTIES']['ADDRESS']['VALUE'].'</div>';
	$baloon.= '<div class="map-props">';
	foreach ($prop_list as $p)
	{
		if (empty($arItem['DISPLAY_PROPERTIES'][$p]['VALUE']))
			continue;
		
		$baloon.= '<div><strong>'.$arItem['DISPLAY_PROPERTIES'][$p]['NAME'].'</strong>:<br>'.$arItem['DISPLAY_PROPERTIES'][$p]['VALUE'].'</div>';
	}
	
	$baloon.= '</div>';
	
	$baloon.= '</div><div class="clearfix"></div></div>';

	$data['BALOON'] = $baloon;
	$data['ICON']['html'] = '<div class="premium_ballun" style="width:'.$icn['width'].'px; height:'.$icn['height'].'px;"><img src="'.$icn['src'].'" alt="" /></div>';
	$data['ICON']['offset'] = $icn['offset'];

	$coord = explode(',', $arItem['DISPLAY_PROPERTIES']['LOCATION']['VALUE']);
	$MAP_STRING.= '
var Placemark'.$arItem['ID'].' = new ymaps.Placemark(
	['.$coord[0].', '.$coord[1].'],
	{
		balloonContent: '.json_encode($baloon).',
		hintContent: '.json_encode($arItem['NAME']).',
		icnContent: "<div class=\"premium_ballun\" style=\"width:'.$icn['width'].'px; height:'.$icn['height'].'px;\"><img src=\"'.$icn['src'].'\" alt=\"\" /></div>",
	}, {
		iconLayout: premiumContent,
		preset: "twirl#greyStretchyIcon",
		iconOffset: ['.$icn['offset'][0].', '.$icn['offset'][1].'],
		iconShape: {
			type: "Rectangle",
			coordinates: [
				[0, 0], ['.$icn['width'].', '.$icn['height'].']
			]
		}
});
$("#addr_'.$arItem['ID'].'").click(function(){
	map.setCenter(['.$coord[0].', '.$coord[1].'], 13, { duration: 400 });
	Placemark'.$arItem['ID'].'.balloon.open();
	return false;
});
map.geoObjects.add(Placemark'.$arItem['ID'].');
';
	
	/*if ($num == 1)
		echo '<ul>';
	?>
	<li><a href="#" id="addr_<?=$arItem['ID']?>" title="<?=$arItem['DISPLAY_PROPERTIES']['ADDRESS']['VALUE']?>"><?=$arItem['DISPLAY_PROPERTIES']['ADDRESS']['VALUE']?></a></li>
    <?
	if ($num == 3 || $k == $cnt)
	{
		echo '</ul>';
		$num = 0;
	}*/
	$addresses[$arItem['DISPLAY_PROPERTIES']['CITY']['VALUE']][] = $data;
endforeach;
?>
			<div class="clearfix"></div>
			</div>
			</div>
		</div>
	<div id="footer_map"></div>
</div>
<script src="<?=SITE_TEMPLATE_PATH?>/js/waypoints.min.js"></script>
<script>
var cities = <?=json_encode($cities)?>;
var addresses = <?=json_encode($addresses)?>;
<?/*function footerMapInit()
{
	ymaps.ready(function () {
		premiumContent = ymaps.templateLayoutFactory.createClass(
			'<div class="icn_premium">$[properties.icnContent]</div>',
			{
				build: function () {
					this.constructor.superclass.build.call(this);
				}
			}
		);
		map = new ymaps.Map("footer_map", {
			center: [55.009091695756, 61.560273472166], 
			zoom: 7,
			controls: ["zoomControl","fullscreenControl"]
		});
		<?=$MAP_STRING?>
		map.setBounds(map.geoObjects.getBounds(), {checkZoomRange:true});
	});
}*/?>
</script>