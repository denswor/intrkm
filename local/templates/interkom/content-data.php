<?php
namespace Interkom;
if (!defined('IK_CONTENT')) exit;

function contentPlain($value): string {
    $value=preg_replace('~<(script|style)\b[^>]*>.*?</\1>~is','',(string)$value);
    $value=preg_replace('~<(?:br\s*/?|/p|/div|/li|/h[1-6])>~i',"\n",$value);
    return trim(preg_replace('/[\t ]+/u',' ',html_entity_decode(strip_tags($value),ENT_QUOTES|ENT_HTML5,'UTF-8')));
}
function contentImage($id): string {
    if (!$id) return '';
    $file=\CFile::GetFileArray((int)$id);
    $path=$file['SRC']??'';
    return str_starts_with($path,'/upload/') && is_file($_SERVER['DOCUMENT_ROOT'].$path) ? $path : '';
}
function contentData(array $tree): array {
    $titles=['shops'=>'Магазины','delivery'=>'Доставка и оплата','sale'=>'Распродажа',
        'clearance'=>'Уценка','actions'=>'Акции','news'=>'Новости'];
    $requested=defined('IK_CONTENT_PAGE')?IK_CONTENT_PAGE:param('page');
    $page=isset($titles[$requested]) ? $requested : 'shops';
    $result=['page'=>$page,'title'=>$titles[$page],'ids'=>[],'links'=>[]];
    if ($page==='shops') {
        $cities=[109=>'Челябинск',114=>'Копейск',113=>'Троицк',115=>'Пермь'];
        $city=isset($cities[(int)param('city')]) ? (int)param('city') : 109;
        $shops=[];
        $query=\CIBlockElement::GetList(['SORT'=>'ASC','ID'=>'ASC'],[
            'IBLOCK_ID'=>8,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y',
        ],false,false,['ID','IBLOCK_ID','NAME','PREVIEW_PICTURE','DETAIL_PICTURE','DETAIL_TEXT']);
        while ($object=$query->GetNextElement()) {
            $fields=$object->GetFields(); $props=$object->GetProperties();
            $town=(int)($props['CITY']['VALUE']??0);
            if ($town!==$city) continue;
            $values=static function($key) use($props) {
                $v=$props[$key]['VALUE']??'';
                return contentPlain(is_array($v)?implode(' · ',$v):$v);
            };
            $id=(int)$fields['ID'];
            $shops[$id]=['id'=>$id,'name'=>contentPlain($fields['~NAME']??$fields['NAME']),
                'address'=>$values('ADDRESS'),'hours'=>implode(' · ',array_filter([$values('WORKING_HOURS'),$values('WORKING_HOURS_2'),$values('WORKING_HOURS_3')])),
                'phone'=>$values('PHONE'),'coords'=>$values('LOCATION'),
                'photo'=>contentImage($fields['DETAIL_PICTURE']?:$fields['PREVIEW_PICTURE']),
                'services'=>$values('SERVICES')];
        }
        $selected=isset($shops[(int)param('shop')]) ? (int)param('shop') : (int)array_key_first($shops);
        return $result+compact('cities','city','shops','selected');
    }
    if ($page==='news' || $page==='actions') {
        $block=$page==='news'?1:35;
        $filter=['IBLOCK_ID'=>$block,'ACTIVE'=>'Y','CHECK_PERMISSIONS'=>'Y'];
        if ($page==='news') $filter['ACTIVE_DATE']='Y';
        $records=[];$years=[];
        $q=\CIBlockElement::GetList(['ACTIVE_FROM'=>'DESC','ID'=>'DESC'],$filter,false,false,
            ['ID','NAME','CODE','ACTIVE_FROM','ACTIVE_TO','DATE_CREATE','PREVIEW_TEXT','DETAIL_TEXT','PREVIEW_PICTURE','DETAIL_PICTURE']);
        while($row=$q->Fetch()) {
            $start=strtotime($row['ACTIVE_FROM']?:$row['DATE_CREATE']);
            $end=$row['ACTIVE_TO']?strtotime($row['ACTIVE_TO']):0;
            if ($start>time()) continue;
            $year=date('Y',$start);$years[$year]=$year;
            $record=['id'=>(int)$row['ID'],'code'=>(string)$row['CODE'],'name'=>contentPlain($row['NAME']),
                'date'=>date('d.m.Y',$start),'year'=>$year,'end'=>$end?date('d.m.Y',$end):'',
                'expired'=>$end && $end<time(),'unconfirmed'=>!$end,
                'excerpt'=>mb_substr(contentPlain($row['PREVIEW_TEXT']?:$row['DETAIL_TEXT']),0,180),
                'body'=>contentPlain($row['DETAIL_TEXT']?:$row['PREVIEW_TEXT']),
                'photo'=>contentImage($row['PREVIEW_PICTURE']?:$row['DETAIL_PICTURE'])];
            $records[$record['id']]=$record;
        }
        $article=$records[(int)param('id')]??null;
        $articleCode='';
        if(defined('IK_CONTENT_PAGE')) {
            $path=rtrim(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),'/');
            if($path!=='/info/'.$page && $path!=='/info/'.$page.'/index.php')$articleCode=rawurldecode(basename($path));
            if($articleCode)foreach($records as $record)if($record['code']===$articleCode){$article=$record;break;}
        }
        $contentError=($articleCode||param('id')!=='')&&!$article;
        $year=isset($years[param('year')])?param('year'):'';
        $mode=in_array(param('mode'),['archive','dated'],true)?param('mode'):'';
        $filtered=array_filter($records,static fn($r)=>(!$year||$r['year']===$year)
            && (!$mode || ($mode==='archive'?$r['expired']:(!$r['expired']&&!$r['unconfirmed']))));
        $count=count($filtered);$pages=max(1,(int)ceil($count/9));
        $p=min($pages,max(1,(int)param('p')));
        $entries=array_slice($filtered,($p-1)*9,9,true);
        return $result+compact('article','entries','years','year','mode','count','pages','p','contentError');
    }
    if ($page==='sale') {
        $layout=param('layout')==='dropdown'?'dropdown':'sidebar';
        $from=source()." AND EXISTS (SELECT 1 FROM b_iblock_element_property v WHERE v.IBLOCK_ELEMENT_ID=e.ID AND v.IBLOCK_PROPERTY_ID=1079 AND v.VALUE_ENUM=226298)";
        $roots=$tree[0]['children'];
        $raw=$_GET['sections']??(param('section')!==''?[param('section')]:[]);
        if(!is_array($raw)) $raw=[];
        $sections=array_values(array_intersect($roots,array_map('intval',array_filter(array_slice($raw,0,18),static fn($v)=>is_string($v)&&ctype_digit($v)))));
        if(param('stock')==='1') $from.=' AND EXISTS (SELECT 1 FROM b_catalog_product c WHERE c.ID=e.ID AND c.QUANTITY>0)';
        $scopes=[];$cases=[];
        foreach($roots as $root) {
            $scopes[$root]=array_keys(array_filter($tree,fn($s)=>in_array($root,$s['parents'],true)));
            $scopes[$root][]=$root;
            $cases[]='WHEN s.ID IN ('.implode(',',$scopes[$root]).') THEN '.$root;
        }
        $categoryCounts=array_fill_keys($roots,0);
        foreach(rows('SELECT CASE '.implode(' ',$cases).' END root,COUNT(DISTINCT e.ID) N'.$from.' GROUP BY root') as $r) {
            if(isset($categoryCounts[(int)$r['root']])) $categoryCounts[(int)$r['root']]=(int)$r['N'];
        }
        if($sections) {
            $scope=[];foreach($sections as $id) $scope=array_merge($scope,$scopes[$id]);
            $from.=' AND s.ID IN ('.implode(',',array_unique($scope)).')';
        }
        $count=(int)rows('SELECT COUNT(DISTINCT e.ID) N'.$from)->current()['N'];
        $size=in_array(param('size'),['12','24','48'],true)?(int)param('size'):12;
        $pages=max(1,(int)ceil($count/$size));$p=min($pages,max(1,(int)param('p')));$offset=($p-1)*$size;
        $sort=['asc'=>'price ASC','desc'=>'price DESC','name'=>'title ASC'][param('sort')]??'e.SORT,e.ID';
        $ids=[];
        foreach(rows('SELECT e.ID,e.NAME title,e.SORT,MIN(p.PRICE) price'.$from.' GROUP BY e.ID,e.NAME,e.SORT ORDER BY '.$sort.',e.ID LIMIT '.$offset.','.$size) as $r) $ids[]=(int)$r['ID'];
        return array_replace($result,compact('ids','count','pages','p','sections','categoryCounts','size','layout'));
    }
    if ($page==='clearance') {
        require_once __DIR__.'/clearance-data.php';
        return array_replace($result,clearanceReviewData());
    }
    return $result;
}
