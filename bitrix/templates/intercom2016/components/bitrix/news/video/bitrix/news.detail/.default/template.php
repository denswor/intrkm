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
$this->setFrameMode(true);

$show_array = array('просмотр', 'просмотра', 'просмотров');
$comment_array = array('комментарий', 'комментария', 'комментариев');

$CountComment = (int)$arResult['DISPLAY_PROPERTIES']['FORUM_MESSAGE_CNT']['VALUE'];
?>
<div class="news-detail">
	<? if($arParams["DISPLAY_DATE"]!="N" && $arResult["DISPLAY_ACTIVE_FROM"]):?>
		<div class="news-date-time"><?=$arResult["DISPLAY_ACTIVE_FROM"]?></div>
	<? endif;?>
	<? if($arParams["DISPLAY_NAME"]!="N" && $arResult["NAME"]):?>
		<h1><?=$arResult["NAME"]?></h1>
	<? endif;?>
	<ul class="actions">
		<li class="views"><?=(int)$arResult['SHOW_COUNTER']?> <?=getNumEnding((int)$arResult['SHOW_COUNTER'], $show_array)?></li>
		<li class="comments"><?=$CountComment?> <?=getNumEnding($CountComment, $comment_array)?></li>
	</ul>
	<div class="clearfix"></div>

	<div class="video">
		<iframe width="700" height="394" src="//www.youtube.com/embed/<?=$arResult['DISPLAY_PROPERTIES']['VIDEO_LINK']['VALUE']?>?rel=1&autoplay=1&showinfo=0" frameborder="0" allowfullscreen></iframe>
	</div>
	
	
	<? if($arParams["DISPLAY_PREVIEW_TEXT"]!="N" && $arResult["FIELDS"]["PREVIEW_TEXT"]):?>
		<p><?=$arResult["FIELDS"]["PREVIEW_TEXT"];unset($arResult["FIELDS"]["PREVIEW_TEXT"]);?></p>
	<? endif;?>
	<? if($arResult["NAV_RESULT"]):?>
		<? if($arParams["DISPLAY_TOP_PAGER"]):?><?=$arResult["NAV_STRING"]?><br /><?endif;?>
		<?=$arResult["NAV_TEXT"];?>
		<? if($arParams["DISPLAY_BOTTOM_PAGER"]):?><br /><?=$arResult["NAV_STRING"]?><?endif;?>
	<? elseif(strlen($arResult["DETAIL_TEXT"])>0):?>
		<?=$arResult["DETAIL_TEXT"];?>
	<? else:?>
		<?=$arResult["PREVIEW_TEXT"];?>
	<? endif?>
	<div class="clearfix"></div>
</div>