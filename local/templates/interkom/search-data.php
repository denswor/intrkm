<?php
namespace Interkom;
use Bitrix\Main\Application;
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
require_once __DIR__.'/morphology.php';
require_once __DIR__.'/search-highlight.php';

function searchWords(string $query): array {
    $query=mb_substr(trim($query),0,100);
    return array_slice(array_values(array_filter(preg_split('/\s+/u',$query) ?: [],static fn($word)=>(bool)preg_match('/[\pL\pN]/u',$word))),0,8);
}
function compactSql(string $column): string {
    return "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE($column,'-',''),' ',''),'/',''),'.',''),'—','')";
}
function productMatches(string $query): string {
    if (hasMorphology(morphologyTerms($query))) {
        $ids=morphologyIds($query,source());
        return $ids ? ' AND e.ID IN ('.implode(',',$ids).')' : ' AND 1=0';
    }
    $helper=Application::getConnection()->getSqlHelper();
    $where='';
    foreach(searchWords($query) as $word) {
        $word=preg_replace('/[^\pL\pN]/u','',$word);
        if ($word==='') continue;
        $needle=$helper->forSql($word);
        $where.=" AND (LOCATE('$needle',".compactSql('e.NAME').")>0 OR EXISTS (
            SELECT 1 FROM b_iblock_element_property a
            LEFT JOIN b_iblock_property_enum u ON u.ID=a.VALUE_ENUM AND a.IBLOCK_PROPERTY_ID=293
            WHERE a.IBLOCK_ELEMENT_ID=e.ID AND a.IBLOCK_PROPERTY_ID IN (281,293)
            AND LOCATE('$needle',".compactSql('COALESCE(u.VALUE,a.VALUE)').")>0))";
    }
    return $where;
}
function publicContentBase(array $blocks): string {
    $allowed=[];
    foreach($blocks as $id) {
        if (\CIBlock::GetPermission($id)>='R' && \CIBlock::GetArrayByID($id,'RIGHTS_MODE')==='S') $allowed[]=$id;
    }
    if (!$allowed) return ' FROM b_iblock_element e WHERE 1=0';
    $where=" FROM b_iblock_element e WHERE e.IBLOCK_ID IN (".implode(',',$allowed).")
        AND e.ACTIVE='Y' AND (e.ACTIVE_FROM IS NULL OR e.ACTIVE_FROM<=NOW())
        AND (e.ACTIVE_TO IS NULL OR e.ACTIVE_TO>=NOW())";
    return $where;
}
function publicContent(string $query,array $blocks): string {
    $where=publicContentBase($blocks);
    if (hasMorphology(morphologyTerms($query))) {
        $ids=morphologyIds($query,$where,true);
        return $where.($ids ? ' AND e.ID IN ('.implode(',',$ids).')' : ' AND 1=0');
    }
    $helper=Application::getConnection()->getSqlHelper();
    foreach(searchWords($query) as $word) {
        $needle=$helper->forSql($word);
        $where.=" AND (LOCATE('$needle',e.NAME)>0 OR LOCATE('$needle',e.PREVIEW_TEXT)>0 OR LOCATE('$needle',e.DETAIL_TEXT)>0)";
    }
    return $where;
}
function searchData(array $tree,bool $suggest=false): array {
    $query=mb_substr(param('q'),0,100);
    $tab=in_array(param('tab'),['products','news','articles','questions'],true)?param('tab'):'products';
    $size=in_array(param('size'),['10','20','50'],true)?(int)param('size'):10;
    if ($suggest) $size=3;
    $groups=[
        'products'=>['label'=>'Товары','blocks'=>[]],
        'news'=>['label'=>'Новости','blocks'=>[1]],
        'articles'=>['label'=>'Статьи и видео','blocks'=>[11,43]],
        'questions'=>['label'=>'Ответы на вопросы','blocks'=>[13]],
    ];
    $empty=['query'=>$query,'tab'=>$tab,'groups'=>$groups,'counts'=>array_fill_keys(array_keys($groups),0),'total'=>0,'page'=>1,'pages'=>1,'size'=>$size,'links'=>[],'content'=>[],'brands'=>[],'categories'=>[],'brand'=>null,'category'=>null,'highlightTerms'=>[]];
    if (count(searchWords($query))===0) return $empty;
    $scope=source().productMatches($query);
    $base=$scope;
    $brand=param('brand');
    $chosenBrand=null;
    if (ctype_digit($brand) && strlen($brand)<10) {
        $enum=\CIBlockPropertyEnum::GetByID((int)$brand);
        if ($enum && (int)$enum['PROPERTY_ID']===293) {
            $chosenBrand=['id'=>(int)$brand,'name'=>$enum['VALUE']];
            $scope.=" AND EXISTS (SELECT 1 FROM b_iblock_element_property br WHERE br.IBLOCK_ELEMENT_ID=e.ID AND br.IBLOCK_PROPERTY_ID=293 AND br.VALUE_ENUM=".(int)$brand.')';
        }
    }
    $category=null;
    $section=param('section');
    if(ctype_digit($section) && strlen($section)<10 && isset($tree[(int)$section]) && (int)$section>0) {
        $category=$tree[(int)$section]+['id'=>(int)$section];
        $section=(int)$section;
        $ids=array_keys(array_filter($tree,fn($node)=>in_array($section,$node['parents'],true)));
        $ids[]=$section;
        $scope.=' AND s.ID IN ('.implode(',',$ids).')';
    }
    if(param('stock')==='1') $scope.=' AND EXISTS(SELECT 1 FROM b_catalog_product cp WHERE cp.ID=e.ID AND cp.QUANTITY>0)';
    $counts=['products'=>(int)rows("SELECT COUNT(DISTINCT e.ID) N $scope")->current()['N']];
    foreach($groups as $key=>$group) {
        if ($key==='products') continue;
        $counts[$key]=(int)rows('SELECT COUNT(*) N'.publicContent($query,$group['blocks']))->current()['N'];
    }
    $highlightTerms=highlightTerms($query,$tab==='products' || $suggest ? source() : publicContentBase($groups[$tab]['blocks']),$tab!=='products' && !$suggest);
    $count=$counts[$tab];
    $pages=max(1,(int)ceil($count/$size));
    $page=$suggest?1:min($pages,max(1,(int)param('page')));
    $offset=($page-1)*$size;
    $links=$content=[];
    if($tab==='products' || $suggest) {
        $sort=['asc'=>'price ASC','desc'=>'price DESC','name'=>'title ASC'][param('sort')] ?? 'exact_match DESC,name_start DESC,rank_no ASC';
        $plain=preg_replace('/[^\pL\pN]/u','',$query);
        $exact=Application::getConnection()->getSqlHelper()->forSql($plain);
        $start=morphologyStartRank($query);
        $rank="EXISTS(SELECT 1 FROM b_iblock_element_property ar WHERE ar.IBLOCK_ELEMENT_ID=e.ID AND ar.IBLOCK_PROPERTY_ID=281 AND ".compactSql('ar.VALUE')."='$exact')";
        foreach(rows("SELECT e.ID,e.CODE,e.NAME title,e.SORT rank_no,MIN(p.PRICE) price,MIN(s.ID) sid,$rank exact_match,$start name_start $scope GROUP BY e.ID,e.CODE,e.NAME,e.SORT ORDER BY $sort,e.ID LIMIT $offset,$size") as $row)
            $links[(int)$row['ID']]=$tree[$row['sid']]['url'].rawurlencode($row['CODE']).'.html';
    } else {
        $ids=array_column(iterator_to_array(rows('SELECT e.ID'.publicContent($query,$groups[$tab]['blocks'])." ORDER BY e.SORT,e.ID DESC LIMIT $offset,$size")),'ID');
        if($ids) {
            $result=\CIBlockElement::GetList(['ID'=>'DESC'],['ID'=>$ids,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'],false,false,
                ['ID','IBLOCK_ID','NAME','PREVIEW_TEXT','DETAIL_TEXT','DETAIL_PAGE_URL','IBLOCK_SECTION_ID','CODE']);
            while($row=$result->GetNext(false,false)) {
                $url=$row['DETAIL_PAGE_URL'];
                if (!str_starts_with($url,'/') || str_starts_with($url,'//') || str_contains($url,'#')) continue;
                $snippet=searchExcerpt($row['PREVIEW_TEXT'] ?? '',$row['DETAIL_TEXT'] ?? '',$highlightTerms);
                $content[]=['id'=>(int)$row['ID'],'name'=>$row['NAME'],'url'=>$url,'kind'=>[1=>'Новость',11=>'Статья',43=>'Видео',13=>'Ответ на вопрос'][(int)$row['IBLOCK_ID']],'snippet'=>$snippet];

            }
        }
    }
    $brands=$categories=[];
    if (!$suggest) {
        foreach(rows("SELECT u.ID,u.VALUE,COUNT(DISTINCT t.ID) N FROM (SELECT DISTINCT e.ID $base) t
            JOIN b_iblock_element_property v ON v.IBLOCK_ELEMENT_ID=t.ID AND v.IBLOCK_PROPERTY_ID=293
            JOIN b_iblock_property_enum u ON u.ID=v.VALUE_ENUM GROUP BY u.ID,u.VALUE ORDER BY N DESC,u.VALUE LIMIT 7") as $row)
            $brands[]=['id'=>(int)$row['ID'],'name'=>$row['VALUE'],'count'=>(int)$row['N']];
    }
    foreach(rows("SELECT s.ID,COUNT(DISTINCT e.ID) N $base GROUP BY s.ID ORDER BY N DESC,s.ID LIMIT 5") as $row) {
        if(isset($tree[$row['ID']])) $categories[]=$tree[$row['ID']]+['id'=>(int)$row['ID'],'count'=>(int)$row['N']];
    }
    return ['query'=>$query,'tab'=>$tab,'groups'=>$groups,'counts'=>$counts,'total'=>array_sum($counts),'page'=>$page,'pages'=>$pages,'size'=>$size,
        'links'=>$links,'content'=>$content,'brands'=>$brands,'categories'=>$categories,'brand'=>$chosenBrand,'category'=>$category,'highlightTerms'=>$highlightTerms];
}
