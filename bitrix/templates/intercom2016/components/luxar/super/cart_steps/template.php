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
$this->setFrameMode(false);

$links = [
    1 => '/order/',
    2 => '/order/make/',
];

if (isset($arParams['URL_1']))
	$links[1] = $arParams['URL_1'];
if (isset($arParams['URL_2']))
	$links[2] = $arParams['URL_2'];
?>
<div class="cart_steps_container">
	<ul>
		<li<? if ($arParams['STEP'] == 1):?> class="current"<? elseif ($arParams['STEP'] > 1):?> class="selected"<? endif?>>
			<span>1</span>
			Ваша корзина
			<a href="<?=$links[1]?>"></a>
		</li>
		<li<? if ($arParams['STEP'] == 2):?> class="current"<? elseif ($arParams['STEP'] > 2):?> class="selected"<? endif?>>
				<span>2</span>
				Оформление заказа
			<? if ($arParams['STEP'] >= 2):?><a href="<?=$links[2]?>"></a><? endif?>
		</li>
        <?if($arParams['HIDE_3_STEP'] != 'Y'):?>
		<li<? if ($arParams['STEP'] == 3):?> class="current"<? elseif ($arParams['STEP'] > 3):?> class="selected"<? endif?>>
			<span>3</span>
			Подтверждение заказа
		</li>
        <?endif?>
	</ul>
	<div class="clearfix"></div>
</div>