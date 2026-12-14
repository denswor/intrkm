<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$base = '/local/templates/ik_preview/dist/';
?>
<!doctype html>
<html lang="ru"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Интерком-Л · <?=htmlspecialchars($pageTitle)?></title>
<link rel="stylesheet" href="<?=$base?>main.css?v=<?=filemtime(__DIR__.'/dist/main.css')?>">
</head><body>
<div class="preview-note">Локальный Битрикс · <?=$storefront ? "Витрина" : count($products)." товаров"?> · Цены «Интернет магазин» · Заказы сохраняются локально · Без оплаты и уведомлений · <a href="<?=$storefront ? 'https://interkom.ddev.site/' : '/'?>">Текущий сайт</a></div>
<?php if ($products || $storefront):
?>
<script type="application/json" id="sale-state"><?=json_encode(['customer'=>(int)$USER->GetID(),'profile'=>$profile,'cart'=>(object)$cart,'version'=>$state['version'],'sessid'=>bitrix_sessid()],JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE)?></script>
<?php if (!$storefront): ?>
<script type="application/json" id="departments"><?=json_encode(require __DIR__."/sections.php", JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)?></script>
<?php endif; ?>
<script type="application/json" id="catalog-data"><?=json_encode($products, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)?></script>
<?php if ($storefront): ?>
<script type="application/json" id="ik-tree"><?=json_encode($ikTree,JSON_HEX_TAG|JSON_INVALID_UTF8_SUBSTITUTE)?></script>
<?php endif; ?>
<header></header><main class="wrap store"<?= ($ikListing || !empty($ikSearch) || !empty($ikContent)) ? ' data-server' : '' ?>><?php
if (!empty($ikContent)) require dirname(__DIR__).'/interkom/content-view.php';
elseif (!empty($ikSearch)) require dirname(__DIR__).'/interkom/search-view.php';
elseif ($ikListing) require dirname(__DIR__).'/interkom/view.php';
?></main><footer></footer><dialog></dialog>
<script type="module" src="<?=$base?>shop.js?v=<?=filemtime(__DIR__.'/dist/shop.js')?>"></script>
<?php else: ?>
<p>Нет доступных позиций для предпросмотра.</p>
<?php endif; ?>
