<?php
if ((getenv('DDEV_SITENAME') !== 'interkom' && getenv('DDEV_PROJECT') !== 'interkom')
    || strtolower(explode(':',$_SERVER['HTTP_HOST'] ?? '')[0])!=='new.interkom.ddev.site'
    || ($_SERVER['REQUEST_METHOD'] ?? '')!=='GET') {
    http_response_code(404);
    exit;
}
define('SITE_ID','lm');
define('NO_KEEP_STATISTIC',true);
define('NO_AGENT_CHECK',true);
define('DisableEventsCheck',true);
define('PUBLIC_AJAX_MODE',true);
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
$APPLICATION->RestartBuffer();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
try {
    require_once __DIR__.'/catalog.php';
    require_once __DIR__.'/search-data.php';
    $query=\Interkom\param('q');
    if (mb_strlen($query)<2 || mb_strlen($query)>100) {
        echo json_encode(['products'=>[],'categories'=>[],'counts'=>[]]);
        exit;
    }
    // Predictive results always begin with products, irrespective of the page's selected tab.
    $_GET=array_intersect_key($_GET,['q'=>true]);
    $tree=\Interkom\tree();
    $state=\Interkom\searchData($tree,true);
    $ikIds=array_keys($state['links']);
    $products=require dirname(__DIR__).'/ik_preview/products.php';
    $terms=$state['highlightTerms'];
    $byId=array_column($products,null,'id');
    $products=[];
    foreach($state['links'] as $id=>$url) {
        if (!isset($byId[$id])) continue;
        $p=$byId[$id];
        $products[]=['id'=>$id,'name'=>$p['name'],'article'=>$p['article'],'price'=>$p['price'],'photo'=>$p['photo'],'url'=>$url,
            'nameParts'=>\Interkom\searchParts($p['name'],$terms),
            'articleParts'=>\Interkom\searchParts($p['article'],$terms),
            'brand'=>$p['brand'],'brandParts'=>\Interkom\searchParts($p['brand'],$terms)];
    }
    foreach($state['categories'] as &$category) $category['nameParts']=\Interkom\searchParts($category['name'],$terms);
    unset($category);
    echo json_encode(['query'=>$state['query'],'products'=>$products,'counts'=>$state['counts'],'categories'=>$state['categories']],JSON_HEX_TAG|JSON_INVALID_UTF8_SUBSTITUTE);
} catch (\Throwable $error) {
    http_response_code(503);
    echo json_encode(['error'=>'unavailable']);
}
exit;
