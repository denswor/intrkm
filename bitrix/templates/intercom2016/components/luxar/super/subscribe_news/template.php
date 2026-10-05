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
<div class="subscribe-container">
	<div class="title">Подписаться на новости и акции</div>
	<div class="email-text-container">
		<input type="text" name="EMAIL" id="SUBSCRIBE_EMAIL" placeholder="Ваш e-mail" />&nbsp;&nbsp;
		<a href="#" class="btn btn-black" onclick="return sunbscribe();">Подписаться</a>
	</div>
	<div class="clearfix"></div>
</div>
		
