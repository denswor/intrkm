<?php
namespace Interkom;
if (!defined('IK_CONTENT')) exit;

// Explicit local review of inactive category data. This query does not activate sections; purchasing uses a separate server projection.
function clearanceReviewData(): array {
    $empty=['clearanceItems'=>[],'categories'=>[],'categoryCounts'=>[],'sections'=>[],
        'count'=>0,'pages'=>1,'p'=>1,'size'=>12,'view'=>'grid','detail'=>null];
    if (\CIBlock::GetPermission(102)<'R' || \CIBlock::GetArrayByID(102,'RIGHTS_MODE')!=='S')
        return $empty+['reviewError'=>'Нет доступа к данным уценки'];
    $categories=[];$scopes=[];
    foreach(rows('SELECT ID,NAME,LEFT_MARGIN,RIGHT_MARGIN FROM b_iblock_section WHERE IBLOCK_ID=102 AND DEPTH_LEVEL=1 ORDER BY SORT,LEFT_MARGIN') as $r) {
        $id=(int)$r['ID'];
        $categories[$id]=contentPlain($id===5704?'Прочие товары':$r['NAME']);
        $scopes[$id]='s.LEFT_MARGIN>='.(int)$r['LEFT_MARGIN'].' AND s.RIGHT_MARGIN<='.(int)$r['RIGHT_MARGIN'];
    }
    $raw=$_GET['sections']??[];if(!is_array($raw))$raw=[];
    $sections=array_values(array_intersect(array_keys($categories),array_map('intval',array_filter(array_slice($raw,0,30),fn($v)=>is_string($v)&&ctype_digit($v)))));
    $from=" FROM b_iblock_element e JOIN b_catalog_price p ON p.PRODUCT_ID=e.ID AND p.CATALOG_GROUP_ID=3 AND p.PRICE>0
        JOIN b_iblock_section_element se ON se.IBLOCK_ELEMENT_ID=e.ID AND se.ADDITIONAL_PROPERTY_ID IS NULL
        JOIN b_iblock_section s ON s.ID=se.IBLOCK_SECTION_ID AND s.IBLOCK_ID=102
        WHERE e.IBLOCK_ID=102 AND e.ACTIVE='Y'
        AND (e.ACTIVE_FROM IS NULL OR e.ACTIVE_FROM<=NOW()) AND (e.ACTIVE_TO IS NULL OR e.ACTIVE_TO>=NOW())";
    if(param('stock')==='1')$from.=' AND EXISTS (SELECT 1 FROM b_catalog_product cp WHERE cp.ID=e.ID AND cp.QUANTITY>0)';
    $cases=[];foreach($scopes as $id=>$scope)$cases[]='WHEN '.$scope.' THEN '.$id;
    $categoryCounts=array_fill_keys(array_keys($categories),0);
    foreach(rows('SELECT CASE '.implode(' ',$cases).' END root,COUNT(DISTINCT e.ID) N'.$from.' GROUP BY root') as $r)
        if(isset($categoryCounts[(int)$r['root']]))$categoryCounts[(int)$r['root']]=(int)$r['N'];
    if($sections) {
        $filters=[];foreach($sections as $id)$filters[]='('.$scopes[$id].')';
        $from.=' AND ('.implode(' OR ',$filters).')';
    }
    $count=(int)rows('SELECT COUNT(DISTINCT e.ID) N'.$from)->current()['N'];
    $size=in_array(param('size'),['12','24','48'],true)?(int)param('size'):12;
    $pages=max(1,(int)ceil($count/$size));$p=min($pages,max(1,(int)param('p')));$offset=($p-1)*$size;
    $view=param('view')==='list'?'list':'grid';$detail=null;
    $order=['asc'=>'price ASC','desc'=>'price DESC','name'=>'title ASC'][param('sort')]??'e.SORT,e.ID';
    $detailId=ctype_digit(param('id'))?(int)param('id'):0;
    $scope=$detailId?' AND e.ID='.$detailId:'';
    $limit=$detailId?' LIMIT 1':' LIMIT '.$offset.','.$size;
    $clearanceItems=[];
    foreach(rows('SELECT e.ID,e.NAME title,e.SORT,e.PREVIEW_PICTURE,e.DETAIL_PICTURE,MIN(p.PRICE) price'.$from.$scope.' GROUP BY e.ID,e.NAME,e.SORT,e.PREVIEW_PICTURE,e.DETAIL_PICTURE ORDER BY '.$order.',e.ID'.$limit) as $r) {
        $id=(int)$r['ID'];$item=['id'=>$id,'name'=>contentPlain($r['title']),'price'=>(float)$r['price'],
            'photo'=>contentImage($r['DETAIL_PICTURE']?:$r['PREVIEW_PICTURE']),
            'article'=>'','brand'=>'','volume'=>'','viscosity'=>'','reason'=>'','gallery'=>[]];
        $photos=[(int)$r['DETAIL_PICTURE'],(int)$r['PREVIEW_PICTURE']];
        $properties=\CIBlockElement::GetProperty(102,$id,['sort'=>'asc'],['ACTIVE'=>'Y']);
        while($prop=$properties->Fetch()) {
            $v=contentPlain(is_array($prop['VALUE'])?'':$prop['VALUE']);
            if($prop['CODE']==='CML2_ARTICLE')$item['article']=$v;
            if(in_array($prop['CODE'],['CML2_MANUFACTURER','PROIZVODITEL','PROIZVODITEL_1'],true)&&!$item['brand'])$item['brand']=contentPlain($prop['VALUE_ENUM']?:$v);
            if($prop['CODE']==='OPISANIEDEFEKTA')$item['reason']=$v;
            if($detailId&&$prop['CODE']==='MORE_PHOTO'&&$prop['VALUE'])$photos[]=(int)$prop['VALUE'];
        }
        if(!$item['reason'])$item['reason']='Причина уценки не указана';
        foreach(array_unique($photos) as $photo)if($path=contentImage($photo))$item['gallery'][]=$path;
        if(!$item['photo']&&$item['gallery'])$item['photo']=$item['gallery'][0];
        $clearanceItems[$id]=$item;
        if($detailId)$detail=$item;
    }
    if($detailId&&!$detail) $reviewError='Товар не найден в выбранной подборке';
    return compact('clearanceItems','categories','categoryCounts','sections','count','pages','p','size','view','detail')+['reviewError'=>$reviewError??''];
}
