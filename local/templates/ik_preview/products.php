<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
use Bitrix\Main\Loader;
use Bitrix\Catalog\StoreProductTable;
if (!Loader::includeModule('iblock') || !Loader::includeModule('catalog')) return [];

// Preview defaults to motor oils. Server pages explicitly pass the current page and cart IDs.
if (isset($ikIds) && !$ikIds) return [];
require_once dirname(__DIR__).'/interkom/clearance-commerce.php';
$clearance=isset($ikIds)?\Interkom\clearanceProducts($ikIds):[];
$scope = isset($ikIds) ? ['ID'=>$ikIds] : ['IBLOCK_SECTION_ID'=>2859];
$result = CIBlockElement::GetList(['SORT'=>'ASC','ID'=>'ASC'], [
    'IBLOCK_ID'=>33, 'ACTIVE'=>'Y', 'ACTIVE_DATE'=>'Y', 'CHECK_PERMISSIONS'=>'Y',
    '>CATALOG_PRICE_3'=>0,
] + $scope, false, false, [
    'ID','NAME','PREVIEW_PICTURE','DETAIL_PICTURE','PROPERTY_CML2_ARTICLE',
    'PROPERTY_MANUFACTURER','PROPERTY_OBYEM','PROPERTY_VYAZKOST_MASLA','CATALOG_GROUP_3'
]);
$items = $fileIds = [];
while ($row = $result->Fetch()) {
    $id = (int)$row['ID'];
    $preview = (int)$row['PREVIEW_PICTURE'];
    $detail = (int)$row['DETAIL_PICTURE'];
    if ($preview) $fileIds[$preview] = $preview;
    if ($detail) $fileIds[$detail] = $detail;
    $items[$id] = [
        'id'=>$id, 'name'=>$row['NAME'], 'article'=>(string)$row['PROPERTY_CML2_ARTICLE_VALUE'],
        'brand'=>(string)$row['PROPERTY_MANUFACTURER_VALUE'],
        'volume'=>(string)$row['PROPERTY_OBYEM_VALUE'],
        'viscosity'=>(string)$row['PROPERTY_VYAZKOST_MASLA_VALUE'],
        'price'=>(float)$row['CATALOG_PRICE_3'], 'photo'=>$preview, 'detail'=>$detail,
        'stores'=>[], 'emptyStores'=>[],
    ];
}
if (!$items) return array_values($clearance);
$paths = [];
if ($fileIds) {
    $files = \Bitrix\Main\FileTable::getList([
        'filter'=>['@ID'=>array_values($fileIds)], 'select'=>['ID','SUBDIR','FILE_NAME']
    ]);
    while ($file = $files->fetch()) {
        $path = '/upload/'.$file['SUBDIR'].'/'.$file['FILE_NAME'];
        if (preg_match('~^/upload/iblock/[a-z0-9_/-]+\.(?:png|jpe?g)$~iD', $path)
            && is_file($_SERVER['DOCUMENT_ROOT'].$path)) {
            $paths[(int)$file['ID']] = $path;
        }
    }
}
foreach ($items as &$item) {
    $detail = $paths[$item['detail']] ?? '';
    // Legacy preview files can show a different product. Prefer the same image everywhere.
    $item['photo'] = $detail ?: ($paths[$item['photo']] ?? '');
    unset($item['detail']);
}
unset($item);
$stocks = StoreProductTable::getList([
    'filter'=>['@PRODUCT_ID'=>array_keys($items), '@STORE_ID'=>[19,20,10,13], '=STORE.ACTIVE'=>'Y'],
    'select'=>['PRODUCT_ID','STORE_ID','AMOUNT']
]);
while ($stock = $stocks->fetch()) {
    if ($stock['AMOUNT'] === null) continue;
    $key = (float)$stock['AMOUNT'] > 0 ? 'stores' : 'emptyStores';
    $items[$stock['PRODUCT_ID']][$key][] = (int)$stock['STORE_ID'];
}
return array_values($items+$clearance);
