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
<div class="subsection_title">

    <?php
    if (isset($arResult["SECTION"]["PATH"]) && is_array($arResult["SECTION"]["PATH"]) && count($arResult["SECTION"]["PATH"]) > 1) {
        $sectionName = $arResult["SECTION"]["PATH"][count($arResult["SECTION"]["PATH"]) - 2]["NAME"];
        echo '<h1 class="block_title">' . $sectionName . '</h1>';
    } else {
        echo '<h1 class="block_title">Заголовок по умолчанию</h1>';
    }
    ?>
	<h2><?=$arResult["SECTION"]['NAME']?></h2>
</div>