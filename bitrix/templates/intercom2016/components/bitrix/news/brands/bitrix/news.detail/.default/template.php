<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="polez_articles">
    <h1 class="block_title"><?=$arResult['NAME']?></h1>
	<div class="content_container">
    <?
	if(!empty($arResult['DETAIL_PICTURE']['SRC'])):
		$img = CFile::ResizeImageGet(
			$arResult['DETAIL_PICTURE']['ID'],
			array('width' => 200, 'height' => 200)
		);
	?>
    <div class="pic_art">
        <img src="<?=$img['src']?>" alt="<?=$arResult['NAME']?>"/>
    </div>
    <?endif;?>

    <p><?=$arResult['DETAIL_TEXT']?></p>

    <div class="clear"></div>
	</div>
</div>

