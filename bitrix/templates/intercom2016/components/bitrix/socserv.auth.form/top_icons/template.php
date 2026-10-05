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

<?foreach($arParams['AUTH_SERVICES'] as $arAuthService ):?>
        <? preg_match("/onclick=\"(.+?)\"/i", $arAuthService['FORM_HTML'], $match) ?>

    <a href="javascript:void(0)" onclick="<?=$match[1]?>"><img src="<?=$templateFolder?>/images/<?=$arAuthService['ICON']?>.png" alt="<?=$arAuthService['NAME']?>"></a>
<?endforeach;?>