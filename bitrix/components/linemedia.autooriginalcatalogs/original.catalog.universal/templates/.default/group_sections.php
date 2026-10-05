<?
include(dirname(__FILE__) . '/vin_frm.php');
include(dirname(__FILE__) . '/quicksearch.php');
?>
<div class="lm-auto-catalog-original kia group_sections">
    <?foreach($arResult['GROUP_SECTIONS'] AS $group_section){?>

	<?$imageExist = getimagesize(htmlspecialchars($group_section['Image']))?>
    <div class="group_section">
        <div class="group_sections_img<?=$imageExist == false ? ' blank_group_section' : ''?>">
			<a href="<?=$arParams['SEF_FOLDER'] . $arResult['BRAND'] . '/' . intval($arResult['MODEL']['ID_mod'])?>/<?=intval($arResult['GROUP_TYPE']['ID_typ'])?>/<?=intval($arResult['GROUP']['ID_grp'])?>/<?=$group_section['ID_sec']?>/<?=$arResult['ADDITIONAL_URL']?>">
                <img src="<?=$imageExist ? htmlspecialchars($group_section['Image']) . '?w=297':$templateFolder .'/images/nophoto.jpg'?>" alt="<?=htmlspecialchars($group_section['Name'])?> <?=htmlspecialchars($arResult['BRAND']['Name'])?> <?=htmlspecialchars($arResult['MODEL']['Name'])?>" />
            </a>
        </div>
                
        <div class="group_sections_title">
			<a href="<?=$arParams['SEF_FOLDER'] . $arResult['BRAND'] . '/' . intval($arResult['MODEL']['ID_mod'])?>/<?=intval($arResult['GROUP_TYPE']['ID_typ'])?>/<?=intval($arResult['GROUP']['ID_grp'])?>/<?=$group_section['ID_sec']?>/<?=$arResult['ADDITIONAL_URL']?>"><?=htmlspecialchars($group_section['Name'])?></a>
        </div>
        
        <!--div class="group_sections_desc"><?=nl2br(htmlspecialchars(str_replace('</br>',"\n",$group_section['Description'])))?></div-->
    </div>
    <?}?>

</div>
