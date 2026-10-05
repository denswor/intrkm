<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<style>
.letter_link {
	text-decoration: none;
	border-bottom: 1px dashed;
	width: 10px;
	display: inline-block;
	text-align: center;
	margin: 0 3px;
}

.letter_block {
	width: 100%;
	text-align: center;
}

.bold_letter {
	font-weight: bold;
}
</style> 
<div class="letter_block">
	<?foreach($arResult["ALPHABET"] as $letter=>$arLetterInfo):?>
	<?$url = $APPLICATION->GetCurPageParam("PAGEN_1=".$arLetterInfo["START_PAGE"]."&ROW_1=".$arLetterInfo["ROWS"]."&END_PAGE=".$arLetterInfo["END_PAGE"], array("PAGEN_1", "ROW_1", "END_PAGE"));?>
	<a href="<?=$url?>" class="letter_link <?if($arLetterInfo["SELECTED"]=="Y"):?>bold_letter<?endif;?>"><?=$letter?></a>	
	<?endforeach;?>
</div>
