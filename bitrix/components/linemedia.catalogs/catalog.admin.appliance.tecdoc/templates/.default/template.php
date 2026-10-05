<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
?>
<? if($arParams['AJAX'] != 'Y') { ?>
<tr>
    <td>
        <? if(is_array($arResult['ERROR'])) {
            echo CAdminMessage::ShowMessage(Array("DETAILS"=>join('<br />', $arResult['ERROR']), "TYPE"=>"ERROR", "MESSAGE"=>GetMessage("CAR_DICT_ERROR"), "HTML"=>true));
        } ?>
        <? if(!$arParams['ENABLED']) {
            echo BeginNote();
            echo $arResult['DISABLED_MESSAGE'];
            echo EndNote();
        } ?>
        <!-- на юлмарте зачем то костыль сносит $("div.get-appliance").remove(); -->
        <div class="get-appliance-block">
            <input type="text" name="get-appliance[article]" id="get-appliance-article" value="<?=$arParams['ARTICLE']?>" />
            <input type="text" name="get-appliance[brand_title]" id="get-appliance-brand" value="<?=$arParams['BRAND']?>" />
            <input type="button" id="get-appliance-btn" value="<?= GetMessage('LM_CATALOGS_GET_APPLIANCE') ?>" title="<?= GetMessage('LM_CATALOGS_GET_APPLIANCE_TITLE') ?>"<?=($arParams['ENABLED'] ? '' : ' disabled="disabled"')?> />
        </div>
    </td>
</tr>
<tr>
    <td><hr /></td>
</tr>
<tr>
    <td>
        <table id="appl_table">
            <tr>
                <td id="appl_table_tecdoc">
<? } ?>
                    <ul id="">
                        <? foreach($arResult['APPLIANCE'] as $type => $items) { ?>
                            <? foreach($items as $key => $item) { ?>
                                <? if(!empty($item)) { ?>
                                    <li><?=$item?></li>
                                <? } ?>
                            <? } ?>
                        <? } ?>
                    </ul>
<? if($arParams['AJAX'] != 'Y') { ?>
                </td>
            </tr>
        </table>
        <? if($arParams['ENABLED']) { ?>
        <script>
            $(document).ready(function() {

                var article = $('#get-appliance-article').val();
                var brand_title = $('#get-appliance-brand').val();
                var id = $("input[name=ID]").val();
                var code = $("input[name=CODE]").val();

                $('#get-appliance-btn').on('click', function(e) {

                    $('#get-appliance-btn').prop('disabled', 'disabled');

                    $.ajax({
                        'url': '/bitrix/admin/linemedia.catalogs_ajax.php?action=get-appliance-by-article',
                        'data': {'article':article, 'brand_title':brand_title, 'element_id': id, 'code': code},
                        'type': 'post',
                        'success': function(response) {
                            if(response == 'OK') {
                                try {
                                    setAppliance();
                                } catch(e) {}
                            } else {
                                alert(response);
                            }
                            $('#get-appliance-btn').prop('disabled', false);
                        }
                    }).then(function(result) {
                        $.ajax({
                            'url': '/bitrix/components/linemedia.catalogs/catalog.admin.appliance.tecdoc/ajax.php',
                            'data': {'article':article, 'brand_title':brand_title, 'element_id': id, 'code': code},
                            'type': 'post',
                            'success': function(response) {

                                $("#appl_table_tecdoc").html(response);

                                $('#get-appliance-btn').prop('disabled', false);
                            }
                        });
                    });
                });
            });
        </script>
        <? } ?>
    </td>
</tr>
<? } ?>