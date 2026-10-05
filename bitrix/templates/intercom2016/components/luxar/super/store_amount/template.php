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
$this->setFrameMode(false);
?>
<?if ((is_array($arResult['AMOUNT']) && count($arResult['AMOUNT']) > 0) || (!empty($arResult['AMOUNTS']) && count($arResult['AMOUNTS'])) > 0):?>

<div class="store_amount">
    <div class="store_amount__container">

	    <?if(is_numeric($arParams['ELEMENT_ID'])):?>
            <table>
                <tr>
                    <th>Адрес магазина</th>
                    <th>Количество<br>в наличии</th>
                </tr>
                <?foreach ($arResult['AMOUNT'] as $STORE_ID => $AMOUNT):?>
                <tr>
                    <td><?=$arResult['STORES'][$STORE_ID]?></td>
                    <td class="count"><?=$AMOUNT?> шт.</td>
                </tr>
                <?endforeach;?>
            </table>
            <!--p>Доставка от 2 дней</p-->
	    <?elseif(is_array($arParams['ELEMENT_ID'])):?>

            <div class="store_cities">
                Выберите город:
                <? if($arParams['city_only']): ?>
                    <select name="amount_city" id="amount_city" onchange="storeChangecity();">
                        <option>г. Челябинск</option>
                    </select>
                <? else: ?>
                <select name="amount_city" id="amount_city" onchange="storeChangecity();">
                    <?foreach ($arResult['CITIES'] as $CITY):?>
                        <option><?=$CITY?></option>
                    <?endforeach;?>
                </select>
                <? endif; ?>
            </div>
        <script>
            $(document).ready(function () {
              storeChangecity();
            });
        </script>
            <div class="basket_container">
                <table>
                    <tr>
                        <th data-city="all">Наименование товара</th>
                        <?foreach ($arResult['STORES'] as $ADDRESS => $STORE):?>
                        <th data-city="<?=$STORE['city']?>"><?=$STORE['street']?></th>
                        <?endforeach;?>
                    </tr>
                    <?foreach ($arResult['AMOUNTS'] as $PRODUCT_ID => $arProduct):?>
                    <tr>
                        <td data-city="all"><?=$arResult['PRODUCTS'][$PRODUCT_ID]?></td>
                        <?foreach ($arResult['STORES'] as $ADDRESS => $STORE):?>
                        <td data-city="<?=$STORE['city']?>" class="count">
                            <?if(isset($arProduct[$ADDRESS])):?>
                                <?=$arProduct[$ADDRESS]['AMOUNT']?> шт.
                            <?else:?>
                            &nbsp;
                            <?endif?>
                        </td>
                        <?endforeach;?>
                    </tr>
                    <?endforeach;?>
                </table>
            </div>

	    <?endif?>
    </div>
</div>
<?elseif(isset($arParams['CAN_BUY']) && $arParams['CAN_BUY']): ?>
<div class="store_amount">
    <div class="store_amount__container">
		<!--p><span style="color: #ff0000;">Для заказа данного товара позвоните по телефону: +7 (351) 220-18-88 или напишите на почту: </span><a href="mailto:ishop@interkom-l.com"><span style="color: #ff0000;">ishop@interkom-l.com</span></a>
</p-->    
    </div>
</div>
<?endif?>