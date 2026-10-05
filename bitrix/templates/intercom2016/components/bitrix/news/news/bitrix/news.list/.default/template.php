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
?>
<div class="news-list">
<? if($arParams["DISPLAY_TOP_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?><br />
<? endif;?>
	<div class="news-list-container">
<? foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	
	//$date = strtotime($arItem["DISPLAY_ACTIVE_FROM"]);
	//$arItem["DISPLAY_ACTIVE_FROM"] = (int)date('d', $date).' '.strtolower(GetMessage('MONTH_'.(int)date('m', $date).'_S')).' '.date('Y в H:i', $date);
	?>
	<div class="news-item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
		
		<? if($arParams["DISPLAY_DATE"]!="N" && $arItem["DISPLAY_ACTIVE_FROM"]):?>
			<div class="news-date-time"><?=$arItem["DISPLAY_ACTIVE_FROM"]?></div>
		<? endif?>
		<div class="news-title"><a href="<?=$arItem["DETAIL_PAGE_URL"]?>"><?=$arItem["NAME"]?></a></div>
		<div class="news-image">
		<?
		if($arParams["DISPLAY_PICTURE"]!="N" && is_array($arItem["PREVIEW_PICTURE"])):
			$img = CFile::ResizeImageGet(
				$arItem["PREVIEW_PICTURE"]['ID'],
				array('width' => 200, 'height' => 400),
				BX_RESIZE_IMAGE_PROPORTIONAL_ALT
			);
		?>
			<a href="<?=$arItem["DETAIL_PAGE_URL"]?>">
				<img
					src="<?=$img["src"]?>"
					alt="<?=$arItem["PREVIEW_PICTURE"]["ALT"]?>"
					title="<?=$arItem["PREVIEW_PICTURE"]["TITLE"]?>"
				/>
			</a>
		<? endif?>
		</div>
		<div class="news-preview h_line">
			<?
			if($arParams["DISPLAY_PREVIEW_TEXT"]!="N"):
			if (empty($arItem["PREVIEW_TEXT"]) && $arParams["PREVIEW_TRUNCATE_LEN"] > 0)
			{
				$obParser = new CTextParser;
				$arItem["PREVIEW_TEXT"] = strip_tags($obParser->html_cut($arItem["DETAIL_TEXT"], $arParams["PREVIEW_TRUNCATE_LEN"]));
			}
			?>
				<div class="news-preview-text"><?=$arItem["PREVIEW_TEXT"]?></div>
			<? endif;?>
			
			<ul class="news-info">
				<li class="show_coutner"><span><?=(int)$arItem['SHOW_COUNTER']?></span> <?=getNumEnding((int)$arItem['SHOW_COUNTER'], array('просмотр', 'просмотра', 'просмотров'))?></li>
				<li class="comments"><span><?=(int)$arItem['DISPLAY_PROPERTIES']['FORUM_MESSAGE_CNT']['VALUE']?></span> <?=getNumEnding((int)$arItem['DISPLAY_PROPERTIES']['FORUM_MESSAGE_CNT']['VALUE'], array('комментарий', 'комментария', 'комментариев'))?></li>
				<li class="subscribe"><a href="#" onclick="return openPopupSubscribeForm();">Подписаться на новости</a></li>
			</ul>
			<div class="clearfix"></div>
			<div class="readmore"><a href="<?=$arItem["DETAIL_PAGE_URL"]?>">подробнее...</a></div>
		</div>
		<div class="clearfix"></div>
	</div>
<? endforeach;?>
</div>
<? if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<br /><?=$arResult["NAV_STRING"]?>
<? endif;?>
</div>
