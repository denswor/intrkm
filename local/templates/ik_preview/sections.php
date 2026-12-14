<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

// Only customer-facing departments. The same iblock contains import metadata.
$departments = [
    2848=>'droplet', 2835=>'refresh-cw', 3028=>'sliders',
    2866=>'disc', 3081=>'shield', 2907=>'settings',
    3003=>'repeat', 3050=>'compass', 2845=>'layers',
    2864=>'battery', 2812=>'sun', 2889=>'zap',
    2880=>'wind', 2886=>'tool', 2989=>'briefcase',
    2899=>'truck', 2819=>'speaker', 2842=>'activity', 4930=>'tag',
];
if (!\Bitrix\Main\Loader::includeModule('iblock')) return [];
$query = CIBlockSection::GetList(['SORT'=>'ASC','ID'=>'ASC'], [
    'IBLOCK_ID'=>33, 'GLOBAL_ACTIVE'=>'Y', '<=DEPTH_LEVEL'=>2, 'CHECK_PERMISSIONS'=>'Y',
], false, ['ID','CODE','NAME','IBLOCK_SECTION_ID']);
$sections = $children = [];
while ($section = $query->Fetch()) {
    $id = (int)$section['ID'];
    $parent = (int)$section['IBLOCK_SECTION_ID'];
    $item = ['id'=>$id, 'name'=>$section['NAME'], 'slug'=>rawurlencode($section['CODE'])];
    if (isset($departments[$id])) $sections[$id] = $item;
    elseif (isset($departments[$parent])) $children[$parent][] = $item;
}
$directory = [];
foreach ($departments as $id=>$icon) {
    if (isset($sections[$id])) {
        $directory[] = $sections[$id] + ['icon'=>$icon, 'children'=>$children[$id] ?? []];
    }
}
return $directory;
