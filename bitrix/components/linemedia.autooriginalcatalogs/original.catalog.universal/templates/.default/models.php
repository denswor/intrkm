<?
include(dirname(__FILE__) . '/vin_frm.php');
include(dirname(__FILE__) . '/quicksearch.php');
?>

<div class="lm_car_type_filter">
    <span class="lm-active lm-filter-button show-all"><?=GetMessage('LM_AUTO_ORIG_ALL_FILTER')?></span>

</div>

<table class="lm-auto-catalog-original models">
    <thead>
        <tr>
            <th><?//=GetMessage('LM_AUTO_ORIG_IMAGE')?></th>
            <th><?=GetMessage('LM_AUTO_ORIG_MODEL')?></th>
            <th><?=GetMessage('LM_AUTO_ORIG_YEARS')?></th>
            <th><?=GetMessage('LM_AUTO_ORIG_REGION')?></th>
            <th><?=GetMessage('LM_AUTO_ORIG_TYPE')?></th>
            <th><?=GetMessage('LM_AUTO_ORIG_ADDITIONAL')?></th>

        </tr>
    </thead>
    <tbody>
        <?foreach($arResult['MODELS'] AS $model){?>
        <tr onclick="javascript:document.location.href='<?=$arParams['SEF_FOLDER'] . $arResult['BRAND'] . '/' . intval($model['ID_mod'])?>/'">
            <td class="car_img">
                <?if($model['Image']) {?>
                    <img src="<?=htmlspecialchars($model['Image'])?>?w=120&h=90" alt="<?=htmlspecialchars($model['Name'])?>" />
                <?}?>
            </td>

            <td>
                <a href="<?=$arParams['SEF_FOLDER'] . $arResult['BRAND'] . '/' . intval($model['ID_mod'])?>/"><?=htmlspecialchars($model['Name'])?></a>
            </td>
            <td>
                <?=$model['DateStart']?> - <?=($model['DateEnd'] != '') ? $model['DateEnd'] : GetMessage('LM_AUTO_ORIG_PRODUCED')?>
            </td>
            <td>
                <?=$model['Region']?>
            </td>
            <td class="lm-car-type">
                <?=$model['Type']?>
            </td>
			<td class="additional">
                <?if($model['Code']){?>
                	<?=$model['Code']?><?if($model['Description']){?>,<?}?>
                <?}?>
                
                <?if($model['Description']){?>
                	<?=$model['Description']?>
                <?}?>
            </td>

        </tr>
        <?}?>
    </tbody>
</table>