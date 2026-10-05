<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<div id="sel_brances_block" class="sel_brances_block">
    <p><?=GetMessage('BRANCH');?>
        <? if($arResult['DIALOG_SHOW']) { ?>
            <a href="javascript:void(0);" data-toggle="modal" data-target="#sel_branch_modal"><?=$arResult['BRANCH_NAME']?></a>
        <? } else { ?>
            <?=$arResult['BRANCH_NAME']?>
        <? } ?>
    </p>
    <? if($arResult['DIALOG_SHOW']) { ?>
        <div id="sel_branch_modal" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel"><?=GetMessage('SELECT_BRANCH')?></h4>
                    </div>
                    <div class="modal-body">
                        <select id="branches_list">
                            <? foreach($arResult['ITEMS'] as $id => $branch) { ?>
                                <option value="<?=$id?>"<?=($arResult['BRANCH_ID'] == $id ? ' selected="selected"' : '')?>><?=$branch->getField('NAME')?></option>
                            <? } ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button id="set_branch" type="button" class="btn btn-default" data-dismiss="modal"><?=GetMessage('SET_BRANCH')?></button>
                    </div>
                </div>
            </div>
        </div>
        <? if(intval($arResult['BRANCH_ID']) < 1 && $arResult['DIALOG_SHOW_ONLOAD']) { ?>
            <script>

                    $('#sel_branch_modal').modal('show');

            </script>
        <? } ?>
    <? } ?>
</div>
