<?if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();?>

<!-- ANDB
<pre>
<? print_r($arResult); ?>
</pre>
-->
<div id="city_select_popp_first" class="city_select_popp">
    <div class="border">

    <h4>ВАШ ГОРОД?</h4>
    <a href="#" class="close"><img width="9" height="9" alt="закрыть" src="/bitrix/templates/interkoml/images/icon_close_1.png"></a>


    <div class="cities_lists">
        <p>Если в вашем городе есть магазин &laquo;Интерком-Л&raquo;, то выберите его здесь</p>

        <form class="city_form" id="city_form_first" action="?select_city_first=Y" method="post">
            <select name="city" id="city_list_first" style="width: 300px;">
                <option value="default">-Выберите город-</option>
                <?foreach($arResult['SHOPS_CITY'] as $key=>$item):?>
                    <option value="<?= $arResult['CITY_CITY'][$item] ?>"<?=($arResult['USER_CITY_NAME'] == $item)? ' selected="selected"' : ''?>><?=$item?></option>
                <?endforeach;?>
            </select>
            <!--  <div class="submit" ><span class="button button_2"><input type="submit" value="Это мой город"></span></div> -->
        </form>

    </div>

    <div class="cities_lists">
        <div class="sep"></div>
    </div>


    <div class="cities_lists">
        <p>Если в вашем городе нет магазина &laquo;Интерком-Л&raquo;, то выберите его здесь</p>

        <form class="city_form" id="city_form_fa" action="?select_city_first=Y" method="post">
            <select name="city" id="city_list_fa" style="width: 300px;">
                <option value="default">-Выберите город-</option>
                <?foreach ($arResult['ALL_CITY'] as $cityID => $cityName) {?>
                    <?
                    if (array_key_exists($cityID, $arResult['SHOPS_CITY']))  {// город есть в списке с магазанами
                        continue;
                    }
                    ?>
                    <option value="<?=$cityID?>"<?=($cityID == $arResult["COOKIE_CITY"]) ? ' selected="selected"' : ''?>><?=$cityName?></option>
                <?};?>
            </select>
            <!--  <div class="submit" ><span class="button button_2"><input type="submit" value="Это мой город"></span></div> -->
        </form>

    </div>
  </div>
</div>

<script type="text/javascript">

    $(document).ready(function () {

        $.fancybox.open({

            autoDimensions: false,
            autoScale: false,
            closeBtn: false,
            padding: 0,
            margin: 0,
            href: '#city_select_popp_first',
            type: 'inline'
        });


// ----------------------------------------------------------------------------------------------
        $('#city_list_first').change(function(e){ // первый визит выбрали город из магазинных
            if ($(this).val()=='default') return false;
            e.preventDefault();
            var city_id = $(this).attr('value');
            if(city_id == 945){
                $.get('/tools/set_my_city.php?city_id='+city_id, function(data, textStatus, jqXHR){
                    $.fancybox.close();
                    location.reload();
                });
            }
            else {
                $.get('/tools/set_my_city.php?city_id='+city_id, function(data, textStatus, jqXHR){
                    $.fancybox.close();
                    location.reload();
                });
            }
        });

        $('#city_list_fa').change(function(e){ // первый визит выбрали город из всех
            if ($(this).val()=='default') return false;
            e.preventDefault();
            var city_id = $(this).attr('value');
            if(city_id == 945){
                $.get('/tools/set_my_city.php?city_id='+city_id, function(data, textStatus, jqXHR){
                    $.fancybox.close();
                    location.reload();
                });
            }
            else {
                $.get('/tools/set_my_city.php?city_id='+city_id, function(data, textStatus, jqXHR){
                    $.fancybox.close();
                    location.reload();
                });
            }
        });
// ----------------------------------------------------------------------------------------------

    });

</script>

<? /*
<script>
    function SubmitCityForm(submit, selectElem, cookies, cookieExpires)
    {
        for (var cook in cookies )
        {
            $.cookie(cook, cookies[cook], { expires: cookieExpires, path: '/' });
            if (cook == 'gormest')
            {
                for (var i = 0; i < selectElem.length; i++)
                {
                    if (selectElem[i].value == cookies[cook])
                    {
                        selectElem[i].selected = true;
                        break;
                    }
                }
            }
        }

        if (submit)
            selectElem.form.submit();
    }
    <?if ($arResult["BOOL_GEOIP_CITY"]) {?>
    $(document).ready(function(){
        if (!$.cookie("gormest"))
        {
            var geoip_cities_list_container = $("<div class='geoip_cities_list_container'></div>");
<?print "var cities_list = $('<ul class=\"geoip_cities_list\">";
foreach ($arResult["ITEMS_T"] as $arItem) {
    print "<li data=\"".($arItem["NAME"] != "&nbsp;" ? $arItem["NAME"] : "")."\" data-city-id=\"".$arItem["ID"]."\
            }
            print "</ul>');";?>
            geoip_cities_list_container.append(cities_list);
            var query_geoip_btns = $("<div class='btns'></div>");
            var query_geoip_yes = $("<div class='btn yes'>Да</div>");
            var query_geoip_no = $("<div class='btn no'>Нет</div>");
            query_geoip_btns.append(query_geoip_yes);
            query_geoip_btns.append(query_geoip_no);

            var query_geoip_container = $("<div class='query_geoip_container'></div>");
            var query_geoip = $(
                "<div class='query_geoip'>" +
                    "<div class='text'>Мы определили, что Ваш город: <span id='geoip_city'><?=$arResult["GEOIP"]["CITY"]?></sp
                    "</div>");
            query_geoip.append(query_geoip_btns);
            $('body').append(query_geoip_container);
            $('body').append(query_geoip);
            $('body').append(geoip_cities_list_container);
            query_geoip_yes.click(function(){
                SubmitCityForm(true, document.getElementById("gormest"), {"gormest": "<?=$arResult["GEOIP"]["CITY"]?>", "city_
                query_geoip.hide();
                query_geoip_container.hide();
            });
            query_geoip_no.click(function(){
                query_geoip.hide();
                geoip_cities_list_container.show();
            });
            $.each(cities_list.children(), function(){
                $(this).click(function(){
                    if ($(this).attr('data') != '')
                    {
                        SubmitCityForm(true, document.getElementById("gormest"), {"gormest": $(this).attr('data'), "city_id":
                        geoip_cities_list_container.hide();
                        query_geoip_container.hide();
                    }
                });
            });
            //console.log(cities_list.children());
        }
    });
    <?}?>
    $(document).ready(function(){
        $('select#gormest').change(function(){
            SubmitCityForm(true, this, {'gormest': this.value, 'city_id': $(this).children(':selected').attr('data-city-id')},
        });
    });
</script>
<div class="geo">
    <form id="vibgor" method="post" action="<? echo $_SERVER['REQUEST_URI']; ?>">
        <select title="Выберите город" id="gormest" name="gormest">
        <option id="null" value="null" <?=(!$arResult["HAS_SELECTED_CITY"] ? "selected" : "")?>>по умолчанию</option>
        <?
        $tel = $arParams["DEFAULT_TEL"];
        $type = $arParams["DEFAULT_TYPE"];
        $adr = $arParams["DEFAULT_ADDR"];
        foreach ($arResult["ITEMS"] as $item)
        {
            ?>
        <option id="<?=$item["NAME"]?>" data-city-id="<?=$item["ID"]?>" value="<?=$item["NAME"]?>" <?=($item["SELECTED
            <?}?>
        </select>
    </form>

    <div id="tel"><?=$arResult["INFO_VALUES"]["TEL"]?></div>
    <div id="adr">
        <?=($arResult["INFO_VALUES"]["CITY"] != "" ? "г. ".$arResult["INFO_VALUES"]["CITY"] : "").
            ($arResult["INFO_VALUES"]["ADDR"] != ""
                ?
                ", ".$arResult["INFO_VALUES"]["ADDR"].
                    (($arResult["INFO_VALUES"]["MORE_ADDR"])
                        ? ", <a href='".$arResult["INFO_VALUES"]["DETAIL_PAGE_URL"]."' class='more_addr'>еще адреса</a>"
                        : ", <a href='".$arResult["INFO_VALUES"]["DETAIL_PAGE_URL"]."' class='more_addr'>все адреса</a>")
                :
                "").
            ($arResult["INFO_VALUES"]["TYPE"] != "" ? ", "."<br/>".$arResult["INFO_VALUES"]["TYPE"] : "")?>
    </div>
</div>
*/
?>