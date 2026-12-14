<?php
namespace Interkom;
use Bitrix\Main\Application;
use Bitrix\Main\Loader;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

// Only simple iblock permissions and one retail price are supported by this local projection.
function rows(string $sql): \Generator {
    $result = Application::getConnection()->query($sql);
    while ($row = $result->fetch()) yield $row;
}
function source(): string {
    if (!Loader::includeModule('iblock') || !Loader::includeModule('catalog')
        || \CIBlock::GetPermission(33) < 'R' || \CIBlock::GetArrayByID(33, 'RIGHTS_MODE') !== 'S') {
        throw new \RuntimeException('Каталог недоступен');
    }
    return " FROM b_iblock_element e
        JOIN b_catalog_price p ON p.PRODUCT_ID=e.ID AND p.CATALOG_GROUP_ID=3 AND p.PRICE>0
        JOIN b_iblock_section_element se ON se.IBLOCK_ELEMENT_ID=e.ID AND se.ADDITIONAL_PROPERTY_ID IS NULL
        JOIN b_iblock_section s ON s.ID=se.IBLOCK_SECTION_ID AND s.IBLOCK_ID=33 AND s.GLOBAL_ACTIVE='Y'
        WHERE e.IBLOCK_ID=33 AND e.ACTIVE='Y'
        AND (e.ACTIVE_FROM IS NULL OR e.ACTIVE_FROM<=NOW())
        AND (e.ACTIVE_TO IS NULL OR e.ACTIVE_TO>=NOW())";
}
function allowedCart(array $ids): array {
    $ids = array_unique(array_filter($ids, fn($v)=>is_int($v) && $v>0));
    if (!$ids) return [];
    $sql = 'SELECT DISTINCT e.ID'.source().' AND e.ID IN ('.implode(',', $ids).')
        AND NOT EXISTS (SELECT 1 FROM b_iblock_element_property v WHERE v.IBLOCK_ELEMENT_ID=e.ID
        AND v.IBLOCK_PROPERTY_ID=1092 AND v.VALUE_ENUM=226723)';
    require_once __DIR__.'/clearance-commerce.php';
    return array_values(array_unique(array_merge(array_map('intval',array_column(iterator_to_array(rows($sql)), 'ID')),array_keys(clearanceProducts($ids)))));
}
function tree(): array {
    $source = source();
    $counts = [];
    foreach (rows("SELECT s.ID,COUNT(DISTINCT e.ID) N $source GROUP BY s.ID") as $r)
        $counts[$r['ID']] = (int)$r['N'];
    $tree = [0=>['url'=>'/catalog/','name'=>'Каталог товаров','children'=>[],'parents'=>[]]];
    foreach (rows("SELECT ID,IBLOCK_SECTION_ID,CODE,NAME FROM b_iblock_section
        WHERE IBLOCK_ID=33 AND GLOBAL_ACTIVE='Y' ORDER BY LEFT_MARGIN") as $r) {
        $id=(int)$r['ID'];
        $parent=(int)$r['IBLOCK_SECTION_ID'];
        $tree[$id]=['name'=>$r['NAME'],'url'=>$tree[$parent]['url'].rawurlencode($r['CODE']).'/',
            'parents'=>array_merge($tree[$parent]['parents'],[$parent]),'children'=>[]];
    }
    foreach (array_reverse(array_keys($tree)) as $id) {
        if (!$id) continue;
        if (empty($counts[$id]) && !$tree[$id]['children']) { unset($tree[$id]); continue; }
        $parents=$tree[$id]['parents'];
        array_unshift($tree[end($parents)]['children'],$id);
    }
    return $tree;
}
function param(string $key): string {
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
}
function listing(array $tree): array {
    $path = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
    $code = str_ends_with($path,'.html') ? rawurldecode(substr(basename($path),0,-5)) : '';
    $url = $code!=='' ? dirname($path).'/' : rtrim($path,'/').'/';
    $section = array_search($url,array_map(fn($s)=>$s['url'],$tree),true);
    if ($section===false) return ['error'=>true];
    $node=$tree[$section];
    if (!$section && $code==='' && param('q')==='') {
        return ['section'=>0,'node'=>$node,'links'=>[],'groups'=>[],'selected'=>[],
            'total'=>0,'pages'=>1,'page'=>1,'size'=>12,'mode'=>'grid','code'=>'','directory'=>true];
    }
    $from=source();
    if ($section) {
        $branch = array_keys(array_filter($tree,fn($s)=>in_array($section,$s['parents'],true)));
        $branch[]=$section;
        $from.=' AND s.ID IN ('.implode(',',$branch).')';
    }
    $helper=Application::getConnection()->getSqlHelper();
    if ($code!=='') {
        $from.=" AND e.CODE='".$helper->forSql($code)."'";
    }
    $size = in_array(param('size'),['12','24','48'],true) ? (int)param('size') : 12;
    $sort = ['asc'=>'price ASC','desc'=>'price DESC','name'=>'title ASC'][param('sort')] ?? 'rank_no ASC';
    $mode=param('view')==='list'?'list':'grid';
    $filters=$groups=$selected=[];
    if ($code==='') {
        $query=mb_substr(param('q'),0,100);
        if ($query!=='') {
            $needle=$helper->forSql($query);
            $from.=" AND (LOCATE('$needle',e.NAME)>0 OR EXISTS (SELECT 1 FROM b_iblock_element_property a
                WHERE a.IBLOCK_ELEMENT_ID=e.ID AND a.IBLOCK_PROPERTY_ID=281 AND LOCATE('$needle',a.VALUE)>0))";
        }
        foreach (['min'=>'>=','max'=>'<='] as $key=>$op) {
            if (preg_match('/^\d{1,9}(\.\d{1,2})?$/D',param($key))) $from.=" AND p.PRICE $op ".param($key);
        }
        if (param('stock')==='1') $from.=' AND EXISTS (SELECT 1 FROM b_catalog_product cp WHERE cp.ID=e.ID AND cp.QUANTITY>0)';
        $parents=implode(',',array_merge($node['parents'],[$section]));
        foreach (rows("SELECT DISTINCT a.ID,a.NAME FROM b_iblock_property a
            LEFT JOIN b_iblock_section_property sp ON sp.PROPERTY_ID=a.ID AND sp.SMART_FILTER='Y'
            AND sp.SECTION_ID IN ($parents) WHERE a.IBLOCK_ID=33 AND a.ACTIVE='Y' AND a.PROPERTY_TYPE='L'
            AND (sp.PROPERTY_ID IS NOT NULL OR a.ID IN (293,316,1192)) ORDER BY a.ID=293 DESC,a.ID") as $property) {
            $id=(int)$property['ID'];
            $groups[$id]=['name'=>$property['NAME'],'values'=>[]];
            $values=$_GET['f'][$id] ?? [];
            if (!is_array($values)) continue;
            $values=array_unique(array_filter(array_slice($values,0,100),fn($v)=>is_string($v)&&ctype_digit($v)&&strlen($v)<10));
            if (!$values) continue;
            $selected[$id]=array_map('intval',$values);
            $filters[$id]=" AND EXISTS (SELECT 1 FROM b_iblock_element_property v WHERE v.IBLOCK_ELEMENT_ID=e.ID
                AND v.IBLOCK_PROPERTY_ID=$id AND v.VALUE_ENUM IN (".implode(',',$selected[$id]).'))';
        }
        // Count alternatives without restricting the current facet to its checked values.
        foreach (array_merge([0],array_keys($filters)) as $omit) {
            $ids=$omit ? [$omit] : array_diff(array_keys($groups),array_keys($filters));
            if (!$ids) continue;
            $scope=$from.implode('',array_diff_key($filters,[$omit=>true]));
            $sql="SELECT v.IBLOCK_PROPERTY_ID prop,u.ID val,u.VALUE label,COUNT(DISTINCT t.ID) n
                FROM (SELECT DISTINCT e.ID $scope) t JOIN b_iblock_element_property v ON v.IBLOCK_ELEMENT_ID=t.ID
                JOIN b_iblock_property_enum u ON u.ID=v.VALUE_ENUM AND u.PROPERTY_ID=v.IBLOCK_PROPERTY_ID
                WHERE v.IBLOCK_PROPERTY_ID IN (".implode(',',$ids).') GROUP BY prop,u.ID,u.VALUE ORDER BY n DESC,u.VALUE';
            foreach(rows($sql) as $v) $groups[$v['prop']]['values'][(int)$v['val']]=[$v['label'],(int)$v['n']];
        }
        $from.=implode('',$filters);
    }
    $total=(int)rows("SELECT COUNT(DISTINCT e.ID) N $from")->current()['N'];
    if (!$total && $code!=='') return ['error'=>true];
    $pages=max(1,(int)ceil($total/$size));
    $page=min($pages,max(1,(int)param('page')));
    $offset=($page-1)*$size;
    $links=[];
    foreach(rows("SELECT e.ID,e.CODE,e.NAME title,e.SORT rank_no,MIN(p.PRICE) price,MIN(s.ID) sid $from
        GROUP BY e.ID,e.CODE,e.NAME,e.SORT ORDER BY $sort,e.ID LIMIT $offset,$size") as $r)
        $links[(int)$r['ID']]=$tree[$r['sid']]['url'].rawurlencode($r['CODE']).'.html';
    return compact('section','node','links','groups','selected','total','pages','page','size','mode','code');
}

// Keep product links valid in the basket even when its rows come from other sections.
function productLinks(array $ids,array $tree): array {
    if (!$ids) return [];
    $sql='SELECT e.ID,e.CODE,MIN(s.ID) sid'.source().' AND e.ID IN ('.implode(',',array_map('intval',$ids)).') GROUP BY e.ID,e.CODE';
    $result=[];
    foreach (rows($sql) as $row) $result[$row['ID']]=$tree[$row['sid']]['url'].rawurlencode($row['CODE']).'.html';
    require_once __DIR__.'/clearance-commerce.php';
    foreach(clearanceProducts($ids) as $id=>$item)$result[$id]=$item['url'];
    return $result;
}
