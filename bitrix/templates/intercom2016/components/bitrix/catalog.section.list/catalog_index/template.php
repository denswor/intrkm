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
<?
if ($arResult["SECTIONS_COUNT"] < 1)
	return '';
?>
<div class="index-sections">
	<div class="page_container">
		<ul>
<?
$intCurrentDepth = 1;
$boolFirst = true;
foreach ($arResult['SECTIONS'] as &$arSection)
{
	$this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
	$this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);

	if ($intCurrentDepth < $arSection['RELATIVE_DEPTH_LEVEL'])
	{
		if (0 < $intCurrentDepth)
			echo "\n",str_repeat("\t", $arSection['RELATIVE_DEPTH_LEVEL']),'<ul>';
	}
	elseif ($intCurrentDepth == $arSection['RELATIVE_DEPTH_LEVEL'])
	{
		if (!$boolFirst)
			echo '</li>';
	}
	else
	{
		while ($intCurrentDepth > $arSection['RELATIVE_DEPTH_LEVEL'])
		{
			echo '</li>',"\n",str_repeat("\t", $intCurrentDepth),'</ul>',"\n",str_repeat("\t", $intCurrentDepth-1);
			$intCurrentDepth--;
		}
		echo str_repeat("\t", $intCurrentDepth-1),'</li>';
	}

	echo (!$boolFirst ? "\n" : ''),str_repeat("\t", $arSection['RELATIVE_DEPTH_LEVEL']);

	if($arSection['ELEMENT_CNT'] > 0) :
	?>
		<? if ($arSection['RELATIVE_DEPTH_LEVEL'] == 1):?>
		<li id="<?=$this->GetEditAreaId($arSection['ID']);?>" class="DEPTH_LEVEL_1">	
			<a href="<?=$arSection["SECTION_PAGE_URL"]?>" class="title">
				<span style="background-image:url(<?=$arSection['PICTURE']['SRC']?>);"></span>
				<?=$arSection["NAME"];?>
			</a>
		<?
			$last_url = $arSection["SECTION_PAGE_URL"];
			$num = 0;
		else:
			$num++;
		
			if ($num > 6):
				continue;
			elseif ($num == 6):
			?>
				<li class="readmore"><a href="<?=$last_url?>">Показать все &raquo;</a>
			<?
			else:
		?>
		<li id="<?=$this->GetEditAreaId($arSection['ID']);?>"><a href="<?=$arSection["SECTION_PAGE_URL"]; ?>" title="<?=$arSection["NAME"];?>"><?=$arSection["NAME"];?></a>
		<? endif; endif?>
		<?
    endif;
	$intCurrentDepth = $arSection['RELATIVE_DEPTH_LEVEL'];
	$boolFirst = false;
}
while ($intCurrentDepth > 1)
{
	echo '</li>',"\n",str_repeat("\t", $intCurrentDepth),'</ul>',"\n",str_repeat("\t", $intCurrentDepth-1);
	$intCurrentDepth--;
}
if ($intCurrentDepth > 0)
{
	echo '</li>',"\n";
}
?>
		</ul>
		<div class="clearfix"></div>
	</div>
</div>