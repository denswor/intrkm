<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="polez_articles">
    <h1 class="block_title"><?=$arResult['NAME']?></h1>
	
	<div class="content_container">
		<? if(!empty($arResult['DISPLAY_PROPERTIES']['IMAGES']['FILE_VALUE'])):?>
		<div class="pic_autoservice">
		<? if (sizeof($arResult['DISPLAY_PROPERTIES']['IMAGES']['VALUE']) == 1):?>
		
			<? $image = $arResult['DISPLAY_PROPERTIES']['IMAGES']['FILE_VALUE'];?>
				<img src="<?=$image['SRC']?>" alt="<?=$arResult['NAME']?>"/>
		
		<? else:?>
			<? foreach($arResult['DISPLAY_PROPERTIES']['IMAGES']['FILE_VALUE'] as $image):?>
				<img src="<?=$image['SRC']?>" alt="<?=$arResult['NAME']?>"/>
			<? endforeach;?>
		<? endif;?>
		</div>
		<? endif;?>
		
		<?=$arResult['DETAIL_TEXT']?>
		
		<div class="clearfix"></div>
	</div>
	
    <?if(!empty($arResult['SERVICES']) || !empty($arResult['SERVICE_SECTIONS']) ):?>
        <h2 class="preobresti">Стоимость услуг нашего автосервиса на <? print date('Y') ?> г.<?//=$arResult['SERVICES_DATE']?> <span class="small">(руб)</span></h2>

        <div class="features">
            <table class="autoservice_pricelist">
                <thead>
                <tr>
                    <td class="name">Техническое обслуживание</td>
                    <td class="value">отечественные</td>
                    <td class="value">иномарки</td>
                    <td class="value">газели</td>
                </tr>
                </thead>

                <tbody>
                <?foreach($arResult['SERVICES'] as $service):?>
                    <tr>
                        <td class="name"><?=$service['NAME']?></td>
                        <td class="value"><?=$service['PROPERTY_PRICE_VALUE']?></td>
                        <td class="value"><?=$service['PROPERTY_PRICE_INO_VALUE']?></td>
                        <td class="value"><?=$service['PROPERTY_PRICE_GAZEL_VALUE']?></td>
                    </tr>
                <?endforeach;?>

                <?foreach($arResult['SERVICE_SECTIONS'] as $section):?>
                    <tr>
                        <td class="section" colspan="4"><?=$section['NAME']?></td>
                    </tr>

                    <?foreach($section['SERVICES'] as $service):?>
                        <tr>
                            <td class="name"><?=$service['NAME']?></td>
                            <td class="value"><?=$service['PROPERTY_PRICE_VALUE']?></td>
                            <td class="value"><?=$service['PROPERTY_PRICE_INO_VALUE']?></td>
                            <td class="value"><?=$service['PROPERTY_PRICE_GAZEL_VALUE']?></td>
                        </tr>
                    <?endforeach;?>

                <?endforeach;?>

                </tbody>
            </table>
        </div>

    <?endif;?>

    <?if(!empty($arResult['RELATED'])):?>
        <div class="preobresti">Полезная информация</div>
        <ul class="tema">
            <?foreach($arResult['RELATED'] as $relatedArticle):?>
                <li>
                    <p><a href="<?=$relatedArticle['DETAIL_PAGE_URL']?>"><?=$relatedArticle['NAME']?></a></p>
                    <span>
                        <?if(!empty($relatedArticle['PROPERTY_SOURCE_VALUE'])):?>
                            Источник: <?=$relatedArticle['PROPERTY_SOURCE_VALUE']?>.
                        <?endif;?>

                        <?if(!empty($relatedArticle['DATE_CREATE'])):?>
                            Дата добавления: <?=$relatedArticle['DATE_CREATE']?>.
                        <?endif;?>

                    </span>
                </li>
            <?endforeach;?>
        </ul>

    <?endif;?>

</div>

