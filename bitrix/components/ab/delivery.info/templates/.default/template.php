<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<? //print_r($arResult)?>
<? //print "\n<!-- \n<pre> \nANDB\n line:".__LINE__."\n".__FILE__."\n".print_r($arResult,1)."\n</pre>\n -->";  ?>

<div class="side_block_1 delivery_side_block">
    <div class="block_in">
        <div class="block_h">
            <img class="icon" src="<?=SITE_TEMPLATE_PATH?>/images/icon_delivery_1.png" width="56" height="40" />
            <div class="text">ДОСТАВКА <br>В ВАШ ГОРОД</div>
        </div>

        <div class="city"><a class="select_city_link" href="/change_city.php">Ваш город: <span class="val"><?=$arResult['CITY_NAME']?></span></a></div>
            <dl class="example">
            <?if(is_array($arResult["BASKET"]) and count($arResult["BASKET"]) > 0):?>
                Состав заказа:
                <?foreach($arResult["BASKET"] as $key=>$item):?>
                    <?if($key < 1):?>
                        <dd><?=($key+1)?> <a href="<?=GetUrlByProductID($item['PRODUCT_ID'])?>"><?=$item['PRODUCT_NAME']?></a> <span class="count">(<?=round($item['WEIGHT'], 3)?> кг)</span></dd>
                    <?endif;?>
                <?endforeach;?>

            <?else:?>
                <dt><em>Пример</em> состава заказа <span class="count">(1.8 кг)</span>:</dt>
                <dd>1 <a href="http://interkom-l.ru/catalog/nabor_instrumenta/nabor-shestigrannikov-force/">Набор шестигранников FORCE</a> <span class="count">(0.3 кг) Цена: 206 руб.</span></dd>
                <?/*<dd>2 <a href="http://interkom-l.ru/catalog/avtomobilnaya_akustika_kolonki/avtokolonki-pioneer-ts-g172i/">Автоколонки PIONEER TS-G172i</a> <span class="count">(1.5 кг)</span></dd>*/?>
            <?endif;?>
            </dl>
            
            <dl class="delivery_info_block">
                <dt>Способы доставки:</dt>
	            <?foreach($arResult['ITEMS'] as $key=>$delivery):?>
                    <?if($key < 2):?>
                        <?$delivery_name = explode('(',$delivery['NAME']);?>
                        <dd>
                            <div class="h"><?=$delivery_name[0]?></div>
                            <div>
                                Стоимость: <?=$delivery['PRICE']?> руб
                                <?/*if(!empty($delivery['TIME'])):?><span class="count_time">Срок доставки: <?=$delivery['TIME']?></span><?endif;*/?>
                            </div>
                        </dd>
                    <?endif;?>
	            <?endforeach;?>
            </dl>

            <div class="more"><a href="/info/usloviya-dostavki.php">Другие способы доставки</a></div>
            <div class="more"><a href="/delivery_cost.php">УЗНАТЬ - как рассчитывается стоимость доставки?</a></div>
    </div>
</div>