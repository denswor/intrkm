<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
//_d($arResult['FILTER']);
?>
<!--td>&nbsp;</td>
                <td>КПП:</td>
                <td>
                    <select class="reload_brands" id="gearbox" name="gearbox">
                        <option value="">все</option>
                        <?/*
foreach($arResult['FILTER']['gearbox'] as $item) {
    if(empty($item)) continue;
    $msg_key = 'CAR_DICT_GEARBOX_' . ToUpper($item);
    $name = GetMessage($msg_key);
    if(empty($name)) $name = ToUpper($item);
    if($_REQUEST['gearbox'] == $item) {
        ?><option value="<?=$item?>" selected="selected"><?=$name?></option><?
    } else {
        ?><option value="<?=$item?>"><?=$name?></option><?
    }
}
*/?>
                    </select>
                </td-->
<!--td>Привод:</td>
                <td><select class="reload_brands" id="car_drive_type" name="car_drive_type">
                        <option value="">все</option>
                        <?/*
                        foreach($arResult['FILTER']['car_drive_type'] as $item) {
                            if(empty($item)) continue;
                            $msg_key = 'CAR_DICT_DRIVE_TYPE_' . ToUpper($item);
                            $name = GetMessage($msg_key);
                            if(empty($name)) $name = ToUpper($item);
                            if($_REQUEST['car_drive_type'] == $item) {
                                ?><option value="<?=$item?>" selected="selected"><?=$name?></option><?
                            } else {
                                ?><option value="<?=$item?>"><?=$name?></option><?
                            }
                        }
                        */?>
                </select></td-->
<tr>
    <td>
        <? if(is_array($arResult['ERROR'])) {
            echo CAdminMessage::ShowMessage(Array("DETAILS"=>join('<br />', $arResult['ERROR']), "TYPE"=>"ERROR", "MESSAGE"=>GetMessage("CAR_DICT_ERROR"), "HTML"=>true));
        } ?>
        <table>
            <tr>
                <td colspan="2"><label><?=GetMessage('CAR_DICT_BURN_YEAR')?>:</label>
                    <select class="reload_brands" id="year_start" name="year_start">
                        <option value=""><?=GetMessage('CAR_DICT_ALL')?></option>
                        <?
                        foreach($arResult['FILTER']['year_start'] as $item) {
                            if(empty($item)) continue;
                            if($_REQUEST['year_start'] == $item) {
                                ?><option value="<?=$item?>" selected="selected"><?=$item?></option><?
                            } else {
                                ?><option value="<?=$item?>"><?=$item?></option><?
                            }
                        }
                        ?>
                    </select>
                    &mdash;
                    <select class="reload_brands" id="year_end" name="year_end">
                        <option value=""><?=GetMessage('CAR_DICT_ALL')?></option>
                        <?
                        foreach($arResult['FILTER']['year_end'] as $item) {
                            if(empty($item)) continue;
                            if($_REQUEST['year_end'] == $item) {
                                ?><option value="<?=$item?>" selected="selected"><?=$item?></option><?
                            } else {
                                ?><option value="<?=$item?>"><?=$item?></option><?
                            }
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="car_body_type"><?=GetMessage('CAR_DICT_BODY_TYPE')?>:</label>
                    <select class="reload_brands" id="car_body_type" name="car_body_type">
                        <option value=""><?=GetMessage('CAR_DICT_ALL')?></option>
                        <?
                        foreach($arResult['FILTER']['body'] as $item) {
                            if(empty($item)) continue;
                            $msg_key = 'CAR_DICT_BODY_TYPE_' . ToUpper($item);
                            $name = GetMessage($msg_key);
                            if(empty($name)) $name = ToUpper($item);
                            if($_REQUEST['body'] == $item) {
                                ?><option value="<?=$item?>" selected="selected"><?=$name?></option><?
                            } else {
                                ?><option value="<?=$item?>"><?=$name?></option><?
                            }
                        }
                        ?>
                </select></td>
                <td><label for="car_engine_type"><?=GetMessage('CAR_DICT_ENGINE_TYPE')?>:</label>
                    <select class="reload_brands" id="car_engine_type" name="car_engine_type">
                        <option value=""><?=GetMessage('CAR_DICT_ALL')?></option>
                        <?
                        foreach($arResult['FILTER']['fuel'] as $item) {
                            if(empty($item)) continue;
                            $msg_key = 'CAR_DICT_ENGINE_TYPE_' . ToUpper($item);
                            $name = GetMessage($msg_key);
                            if(empty($name)) $name = ToUpper($item);
                            if($_REQUEST['fuel'] == $item) {
                                ?><option value="<?=$item?>" selected="selected"><?=$name?></option><?
                            } else {
                                ?><option value="<?=$item?>"><?=$name?></option><?
                            }
                        }
                        ?>
                </select></td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="button" name="reload_brands" id="reload_brands" value="<?=GetMessage('CAR_DICT_SEARCH')?>" />
                </td>
            </tr>
        </table>
    </td>
</tr>
<?/* ?>
<tr>
    <td>
        <div class="get-appliance">
            <input type="text" name="get-appliance[article]" id="get-appliance-article" value="<?=$arParams['ARTICLE']?>" />
            <input type="text" name="get-appliance[brand_title]" id="get-appliance-brand" value="<?=$arParams['BRAND']?>" />
            <input type="button" id="get-appliance-btn" value="<?= GetMessage('LM_CATALOGS_GET_APPLIANCE') ?>" title="<?= GetMessage('LM_CATALOGS_GET_APPLIANCE_TITLE') ?>"  />
        </div>
    </td>
</tr>
<tr>
    <td><hr /></td>
</tr>
<? */ ?>
<tr>
    <td>
        <? if(!$arParams['ENABLED']) {
            echo BeginNote();
            echo $arResult['DISABLED_MESSAGE'];
            echo EndNote();
        } ?>
        <table id="appl_table">
            <tr>
                <td><input type="text" class="inp_filter" id="brand_find" name="brand_find" value="" placeholder="<?=GetMessage('CAR_DICT_BRAND_ID')?>" /></td>
                <td><input type="text" class="inp_filter" id="model_find" name="model_find" value="" placeholder="<?=GetMessage('CAR_DICT_MODEL_ID')?>" /></td>
                <td><input type="text" class="inp_filter" id="modification_find" name="modification_find" value="" placeholder="<?=GetMessage('CAR_DICT_MODIFICATION_ID')?>" /></td>
            </tr>
            <tr>
                <td>
                    <div id="brand_container">
                        <ul id="brand_list">

                        </ul>
                    </div>
                </td>
                <td>
                    <div id="model_container">
                        <ul id="model_list">

                        </ul>
                    </div>
                </td>
                <td>
                    <div id="modification_container">
                        <ul id="modification_list">

                        </ul>
                    </div>
                </td>
            </tr>
        </table>
        <? if($arParams['ENABLED']) { ?>
        <div id="appl_save">

        </div>
        <? } ?>
    </td>
</tr>