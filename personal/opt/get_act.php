<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Заказать акт сверки");
?>
<?if(!InGroup(UG_OPT)) LocalRedirect('/');?>
<h1>Заказать акт сверки</h1>
<h2>Установите промежуток времени</h2>

<div class="order_info">
    <form method="GET" action="/personal/opt/get_act_action.php" name="bfilter">
        <dl class="form_list form_list_addr">
            <dt><label for="order_info_date_1">Дата заказа (с)</label></dt>
            <dd><input id="order_info_date_1" class="text_input date_pick_2" type="text" name="filter_date_from" value="<?=htmlspecialchars($_REQUEST['filter_date_from'])?>"></dd>

            <dt><label for="order_info_date_2">Дата заказа (по)</label></dt>
            <dd><input id="order_info_date_2" class="text_input date_pick_2" type="text" name="filter_date_to" value="<?=htmlspecialchars($_REQUEST['filter_date_to'])?>"></dd>
        </dl>

        <ul class="options options_2">
            <li><span class="button button_1 reset"><input type="submit" value="Заказать акт сверки" id="button_act"></span></li>
        </ul>
    </form>
</div>






<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>