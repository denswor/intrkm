<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div id="header">
	<a href="/"><img data-url="interkom-l.ru" src="/bitrix/templates/interkoml/image/new_logo.png" width="385px" height="60px"></a>
</div>

<div class="personal print_order_form">

<style media="print">
    .print_link { display: none}
</style>

<?if(empty($arResult["ERROR_MESSAGE"])):?>

    <h1 class="type_2">
		<div class="print_link"><a target="_blank" href="#" onclick="window.print()"><img class="icon" src="/bitrix/templates/interkoml/image/52.png" alt=""/> Распечатать заказ</a></div>
		Заказ №<?=$arResult["ID"]?> от <?=$arResult["DATE_INSERT"] ?>
    </h1>

    <dl class="parameter_list">
        <dt>Сумма заказа:</dt>
            <dd><?=$arResult["PRICE_FORMATED"]?></dd>
    </dl>

    <dl class="parameter_list">
        <dt>Статус заказа:</dt>
            <dd><?=$arResult["STATUS"]["NAME"]?> (от <?=$arResult["DATE_STATUS"]?>)</dd>

        <dt>Отменен:</dt>
            <dd>
                <?echo (($arResult["CANCELED"] == "Y") ? GetMessage("SALE_YES") : GetMessage("SALE_NO"));
                if ($arResult["CANCELED"] == "Y")
                {
                    echo GetMessage("SPOD_ORDER_FROM").$arResult["DATE_CANCELED"].")";
                    if (strlen($arResult["REASON_CANCELED"]) > 0)
                        echo "<br />".$arResult["REASON_CANCELED"];
                }
                ?>
            </dd>
    </dl>

    <? if(!CSite::InGroup(array(UG_OPT))){?>
    <h2>Параметры заказа</h2>
    <dl class="parameter_list">
    <?
    if(!empty($arResult["ORDER_PROPS"]))
    {
        foreach($arResult["ORDER_PROPS"] as $val)
        {
            ?>

            <dt><?echo $val["NAME"] ?>:</dt>
                <dd>
                    <?if ($val["TYPE"] == "CHECKBOX")
                    {
                        if ($val["VALUE"] == "Y")
                            echo GetMessage("SALE_YES");
                        else
                            echo GetMessage("SALE_NO");
                    }
                    else
                        echo $val["VALUE"];
                    ?>
                </dd>
            <?
        }
    }
    ?>
    </dl>

    <h2>Оплата</h2>
    <dl class="parameter_list">

        <dt><?=GetMessage("P_ORDER_PAY_SYSTEM")?>:</dt>
        <dd>
            <?
            if (IntVal($arResult["PAY_SYSTEM_ID"]) > 0)
                echo $arResult["PAY_SYSTEM"]["NAME"];
            else
                echo GetMessage("SPOD_NONE");
            ?>
        </dd>

        <dt><?echo GetMessage("P_ORDER_PAYED") ?>:</dt>
        <dd>
            <?
            echo (($arResult["PAYED"] == "Y") ? GetMessage("SALE_YES") : GetMessage("SALE_NO"));
            if ($arResult["PAYED"] == "Y")
                echo GetMessage("SPOD_ORDER_FROM").$arResult["DATE_PAYED"].")";
            ?>
        </dd>

    </dl>

    <h2><?= GetMessage("P_ORDER_DELIVERY")?></h2>
    <dl class="parameter_list">
        <dt><?=GetMessage("P_ORDER_DELIVERY")?>:</dt>
        <dd>
            <?
            if (strpos($arResult["DELIVERY_ID"], ":") !== false || IntVal($arResult["DELIVERY_ID"]) > 0)
            {
                echo $arResult["DELIVERY"]["NAME"];
            }
            else
            {
                echo GetMessage("SPOD_NONE");
            }
            ?>
        </dd>
    </dl>
    <?}?>
    <h2>Состав заказа</h2>

    <div class="basket_table <? if(CSite::InGroup(array(UG_OPT))){?>basket_table_opt<?}?>"><table>
        <thead>
            <tr>
                <th class="name">Название</th>
                <th class="count">Кол-во</th>
                <th class="price_">Цена</th>
            </tr>
        </thead>
        <tbody>
            <?foreach($arResult["BASKET"] as $val):?>
            <tr>
                <td class="name">
                    <div class="item">

                        <?
						if(!CSite::InGroup(array(UG_OPT))):
						
						if (empty($val['PICTURE']['SRC']))
							$val['PICTURE']['SRC'] = '/bitrix/templates/intercom2016/components/bitrix/catalog/catalog/bitrix/catalog.element/.default/images/no_photo.png';
						?>
                        <img class="preview" src="<?=$val['PICTURE']['SRC']?>" width="100" alt="<?=$val['NAME']?>">
                        <? endif?>
                        <? if(CSite::InGroup(array(UG_OPT))){?>
                        <? if($val['PICTURE']['SRC'] != '/bitrix/templates/interkoml/image/idefault1.png'){?>
                            <div class="img-prewiever">
                                <div class="bublegum">
                                    <img class="prewiev" src="<?=$val['PICTURE']['SRC']?>">
                                    <img class="arrow" src="<?=SITE_TEMPLATE_PATH?>/images/arrow-tr.png">
                                </div>
                                <img class="photo-ico" src="<?=SITE_TEMPLATE_PATH?>/images/photo-ico.png">
                            </div>
                        <?}?>
                        <?}?>
                        <?=$val['NAME']?>

                        <?if(!empty($val['ARTICLE'])):?>
                            <div class="detail">Артикул: <?=$val['ARTICLE']?></div>
                        <?endif;?>

                    </div>
                </td>
                <td class="count"><?=$val['QUANTITY']?></td>
                <td class="price_"><?=$val["PRICE_FORMATED"]?></td>
            </tr>
            <?endforeach;?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5">Всего <span class="num"><?=count($arResult["BASKET"])?></span> товаров на сумму <span class="num"><?=number_format($arResult['PRICE'], 0, '.', ' ')?></span> р.</td>
            </tr>
        </tfoot>
    </table></div>
    </div>

<?else:?>
    <?=ShowError($arResult["ERROR_MESSAGE"]);?>
<?endif;?>

<script type="text/javascript">
    // <![CDATA[
    var loginBox = document.getElementById('loginBox');
    if(loginBox) loginBox.style.display == 'none';
    // ]]>
</script>