<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
if (!defined('IK_STOREFRONT')) exit;
require_once __DIR__.'/catalog.php';
require dirname(__DIR__).'/ik_preview/state.php';
$storefront=true;
$ikListing=null;
$ikSearch=null;
$ikContent=null;
$ikTree = \Interkom\tree();
if (defined('IK_CONTENT')) {
    require_once __DIR__.'/content-data.php';
    $ikContent=\Interkom\contentData($ikTree);
    if(!empty($ikContent['contentError']))\CHTTP::SetStatus('404 Not Found');
    $ikIds=$ikContent['page']==='clearance'?array_keys($ikContent['clearanceItems']):$ikContent['ids'];
} elseif (defined('IK_SEARCH') || (defined('IK_CATALOG') && \Interkom\param('q')!=='')) {
    require_once __DIR__.'/search-data.php';
    $ikSearch=\Interkom\searchData($ikTree);
    $ikIds=array_keys($ikSearch['links']);
} elseif (defined('IK_CATALOG')) {
    $ikListing = \Interkom\listing($ikTree);
    if (!empty($ikListing['error'])) \CHTTP::SetStatus('404 Not Found');
    $ikIds = array_keys($ikListing['links'] ?? []);
} else {
    $ikIds = [];
    foreach (\Interkom\rows('SELECT DISTINCT e.ID,e.SORT'.\Interkom\source().' AND s.ID=2859 ORDER BY e.SORT,e.ID LIMIT 12') as $featured) $ikIds[]=(int)$featured['ID'];
}
$ikDetail=null;
if (!empty($ikListing['code']) && $ikIds) {
    require_once __DIR__.'/product.php';
    $ikDetail=\Interkom\productDetail($ikIds[0],$ikListing['section']);
    $ikIds=array_unique(array_merge($ikIds,$ikDetail['related'] ?? []));
}
$ikBuy = \Interkom\allowedCart($ikIds);
$ikIds = array_unique(array_merge($ikIds,array_keys($cart)));
$products=require dirname(__DIR__).'/ik_preview/products.php';
$productLinks=\Interkom\productLinks($ikIds,$ikTree);
foreach ($products as &$product) $product['url']=$productLinks[$product['id']] ?? '/catalog/';
unset($product);
if ($ikDetail) {
    foreach ($products as &$product) {
        if ($product['id']===$ikDetail['id'] && $ikDetail['gallery']) $product['photo']=$ikDetail['gallery'][0];
    }
    unset($product);
}
$pageTitle=$ikListing['node']['name'] ?? 'Автокомпоненты';
if (!empty($ikListing['code'])) $pageTitle=array_column($products,'name','id')[array_key_first($ikListing['links'])] ?? $pageTitle;
if (!empty($ikListing['error'])) $pageTitle='Страница не найдена';
if ($ikContent) $pageTitle=$ikContent['title'];
if ($ikSearch) $pageTitle='Поиск «'.$ikSearch['query'].'»';
require dirname(__DIR__).'/ik_preview/shell.php';
