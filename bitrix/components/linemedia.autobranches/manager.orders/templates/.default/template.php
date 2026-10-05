<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<script type="text/javascript" src="<?= $this->getFolder() ?>/js/datatable.js"></script>
<script type="text/javascript" src="<?= $this->getFolder() ?>/js/tablefilter.js"></script>
<script type="text/javascript" src="<?= $this->getFolder() ?>/js/main.js"></script>

<form method="post">
    <div class="filter_orders">
        <table width="100%">
            <tr>
                <td align="center" valign="top" width="100%" colspan="2">
                    <h4><?= GetMessage('MO_FILTER_BRANCH') ?></h4>
                    <table>
                        <tr>
                            <td>
                                <select name="BRANCH_ID[]" size="5" multiple="multiple">
                                    <? foreach ($arResult['BRANCHES'] as $branch) { ?>
                                        <option value="<?= $branch->getField('ID') ?>" <?= (in_array($branch->getField('ID'), $_REQUEST['BRANCH_ID'])) ? ('selected') : ('') ?>>
                                            <?= $branch->getField('NAME') ?>
                                        </option>
                                    <? } ?>
                                </select>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td valign="top" width="50%">
                    <h4><?= GetMessage('MO_FILTER_ORDER_ID') ?></h4>
                    <table>
                        <tr>
                            <td><input type="text" name="ORDER_ID" value="<?=(!empty($_REQUEST['ORDER_ID']) ? trim($_REQUEST['ORDER_ID']) : '')?>" /></td>
                        </tr>
                    </table>
                </td>
                <td valign="top">
                    <h4><?= GetMessage('MO_FILTER_NAME') ?></h4>
                    <table>
                        <tr>
                            <td><input type="text" name="NAME" value="<?=(!empty($_REQUEST['NAME']) ? trim($_REQUEST['NAME']) : '')?>" /></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td valign="top">
                    <h4><?= GetMessage('MO_FILTER_ARTICLE') ?></h4>
                    <table>
                        <tr>
                            <td><input type="text" name="ARTICLE" value="<?=(!empty($_REQUEST['ARTICLE']) ? trim($_REQUEST['ARTICLE']) : '')?>" /></td>
                        </tr>
                    </table>
                </td>
                <td valign="top">
                    <h4><?= GetMessage('MO_FILTER_BRAND') ?></h4>
                    <table>
                        <tr>
                            <td><input type="text" name="BRAND" value="<?=(!empty($_REQUEST['BRAND']) ? trim($_REQUEST['BRAND']) : '')?>" /></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <div class="filter_orders">
        <h4><?= GetMessage('MO_FILTER_STATUS') ?></h4>
        <table cellpadding="0" cellspacing="0" class="filter_orders">
            <tr>
                <? $i = 1 ?>
                <? foreach ($arResult['STATUSES'] as $status) { ?>
                <td>
                    <input
                        type="checkbox"
                        name="STATUS[<?= $status['ID'] ?>]"
                        id="status-<?= $status['ID'] ?>-id"
                        value="<?= $status['ID'] ?>"
                        <?= ($_REQUEST['STATUS'][$status['ID']]) ? ('checked') : ('') ?>
                    />
                    <label for="status-<?= $status['ID'] ?>-id">
                        <?= $status['NAME'] ?>
                    </label>
                </td>
                <?
                if ($i++ == 4) {
                    echo "</tr><tr>";
                    $i = 1;
                }
                ?>
                <? } ?>
            </tr>
        </table>
        <br/>
        <input type="submit" value="<?= GetMessage('MO_FILTER_SHOW') ?>" />
    </div>
</form>



<div style="clear: both;"></div>
<? if (empty($arResult['ORDERS'])) { ?>
    <center><?= GetMessage('STPOL_NO_ORDERS') ?></center>
<? } else { ?>
    <? if (!empty($arResult['ORDERS'])) { ?>
        <?
            $totalPrice = 0.0;
            $totalCount = 0;
        ?>
        <table class="table" cellpadding="0" cellspacing="0" border="0" id="orders_table_id">
            <thead>
                <tr align="center" valign="top">
                    <th filter="false">
                        <div class="tt" style="margin: 5px 5px;"><?= GetMessage('MO_HEAD_DATE') ?></div>
                        <div class="dcal"></div>
                    </th>
                    <th>
                        <div class="tt"><?= GetMessage('MO_ORDER') ?></div>
                    </th>
                    <th>
                        <div class="tt"><?= GetMessage('MO_FIRM') ?></div>
                    </th>
                    <th>
                        <div class="tt"><?= GetMessage('MO_ARTICLE') ?></div>
                    </th>
                    <th>
                        <div class="tt"><?= GetMessage('MO_DESCRIPTION') ?></div>
                    </th>
                    <th filter="false">
                        <div class="tt"><?= GetMessage('MO_QUANTITY') ?></div>
                    </th>
                    <th filter="false">
                        <div class="tt"><?= GetMessage('MO_PRICE') ?></div>
                    </th>
                    <th filter="false">
                        <div class="tt"><?= GetMessage('MO_AMOUNT') ?></div>
                    </th>
                    <th filter="false">
                        <div class="tt"><?= GetMessage('MO_BRANCH') ?></div>
                    </th>
                    <th filter="false">
                        <div class="tt"><?= GetMessage('MO_CHANGED') ?></div>
                        <div class="dcal"></div>
                    </th>
                    <th filter="false">
                        <div class="tt"><?= GetMessage('MO_STATE') ?></div>
                        <div class="dque"></div>
                    </th>
                </tr>
            </thead>
            <tbody>
                <? foreach ($arResult['ORDERS'] as $basket) { ?>
                <tr class="mleft <?= ($key == 'W') ? ('') : ('bag1') ?> tr"
                    align="center"<? if ($arParams["USE_STATUS_COLOR"] === 'Y' && isset($arResult['STATUS_COLOR'][$sStatusItem])) { ?>
                    bgcolor="<?= $arResult['STATUS_COLOR'][$sStatusItem] ?>"<? } ?>>
                    <td class="tda order_date">
                        <?= $basket['DATE_INSERT'] ?>
                    </td>
                    <td class="tdb order_id">
                        <?= $basket['ORDER_ID'] ?>
                    </td>
                    <td class="tdb order_brand">
                        <?= $basket['PROPS']['brand_title']['VALUE'] ?>
                    </td>
                    <td class="tdb order_art">
                        <?= $basket['PROPS']['article']['VALUE'] ?>
                    </td>
                    <td class="tdb order_name">
                        <span id="OrItemTitleID_<?= $basket['ID'] ?>"><?= $basket['NAME'] ?></span>
                    </td>
                    <td class="tdb order_quantity">
                        <span id="OrItemQuantityID_<?= $basket['ID'] ?>"><?= $basket['QUANTITY'] ?></span>
                    </td>
                    <td class="tdb order_currency">
                        <?= CurrencyFormat(CCurrencyRates::ConvertCurrency($basket['PRICE'], 'RUB', $basket['CURRENCY']), $basket['CURRENCY']) ?>
                        <br />
                    </td>
                    <td class="tdb order_sum">
                        <?
                            $price = CCurrencyRates::ConvertCurrency($basket['PRICE'], 'RUB', $basket['CURRENCY']);
                        
                            $totalCount += $basket['QUANTITY'];
                            $totalPrice += $basket['QUANTITY'] * $price;
                        ?>
                        <? $sum = (float) $basket['QUANTITY'] * $basket['PRICE']; ?>
                        <?= CurrencyFormat(CCurrencyRates::ConvertCurrency($sum, 'RUB', $basket['CURRENCY']), $basket['CURRENCY']) ?>
                        <br />
                    </td>
                    <td class="tdb  order_status">
                        <?= (!empty($basket['BRANCH'])) ? ($basket['BRANCH']['FIELDS']['NAME']) : ('-') ?>
                    </td>
                    <td class="tdbt order_update">
                        <?= $basket['DATE_UPDATE'] ?>
                    </td>
                    <td class="tdb order_status">
                        <? if ($arParams['USE_STATUS_COLOR']) { ?>
                            <span style="font-size: 16px; color: <?= $arResult['STATUS_COLOR'][$basket['PROPS']['status']['VALUE']] ?>;">&bull;</span>
                        <? } ?>
                        <?= $arResult['STATUSES'][$basket['PROPS']['status']['VALUE']]['NAME'] ?>
                    </td>
                </tr>
                <? } ?>
            </tbody>
            <tfoot>
                <tr class="tr" align="center" style="height: 40px; font-size: 18px;">
                    <td colspan="5">
                        <?= GetMessage('MO_TOTAL') ?>:
                    </td>
                    <td align="center">
                        <?= $totalCount ?>
                    </td>
                    <td></td>
                    <td colspan="4" align="right">
                        <?= CurrencyFormat($totalPrice, 'RUB') ?>
                    </td>
                </tr>
            </tfoot>
        </table>
        <? } ?>
        
        <? if (intval($arResult["NAVRECORDCOUNT"]) > $arResult['COUNT_ON_PAGE'][0] && !isset($_REQUEST['SHOWALL_1'])) { ?>
            <div class="pstr">
                <span><?= GetMessage('MO_SHOW_ROWS') ?>:</span>
                <? foreach ($arResult['COUNT_ON_PAGE'] as $countOnPage) { ?>
                    <? if ($countOnPage == $_SESSION['COUNT_ON_PAGE']) { ?>
                        <span class="vid"><?= $countOnPage ?></span> |
                    <? } else { ?>
                        <a href="?pagesize=<?= $countOnPage ?>"><?= $countOnPage ?></a> |
                    <? } ?>
                <? } ?>
            </div>
        <? } ?>
    <br />
    
    <?= $arResult['NAV_STRING'] ?>
      
<? } ?>