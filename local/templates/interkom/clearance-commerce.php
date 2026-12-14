<?php
namespace Interkom;
if (!defined('B_PROLOG_INCLUDED')) exit;

/** Local storefront purchasing projection. No section activation or external providers. */
function clearanceProducts(array $ids): array {
    if (strtolower(explode(':',$_SERVER['HTTP_HOST']??'')[0])!=='new.interkom.ddev.site'
        || (getenv('DDEV_SITENAME')!=='interkom' && getenv('DDEV_PROJECT')!=='interkom')) return [];
    $ids=array_values(array_unique(array_filter($ids,fn($id)=>is_int($id)&&$id>0)));
    if(!$ids || !\Bitrix\Main\Loader::includeModule('iblock') || !\Bitrix\Main\Loader::includeModule('catalog')
        || \CIBlock::GetPermission(102)<'R' || \CIBlock::GetArrayByID(102,'RIGHTS_MODE')!=='S')return [];
    $q=\Bitrix\Main\Application::getConnection()->query('SELECT e.ID,e.NAME,e.PREVIEW_PICTURE,e.DETAIL_PICTURE,MIN(p.PRICE) PRICE
        FROM b_iblock_element e JOIN b_catalog_price p ON p.PRODUCT_ID=e.ID AND p.CATALOG_GROUP_ID=3 AND p.PRICE>0
        WHERE e.IBLOCK_ID=102 AND e.ACTIVE=\'Y\' AND e.ID IN ('.implode(',',$ids).')
        AND (e.ACTIVE_FROM IS NULL OR e.ACTIVE_FROM<=NOW()) AND (e.ACTIVE_TO IS NULL OR e.ACTIVE_TO>=NOW())
        GROUP BY e.ID,e.NAME,e.PREVIEW_PICTURE,e.DETAIL_PICTURE');
    $result=[];
    while($r=$q->fetch()) {
        $id=(int)$r['ID'];$item=['id'=>$id,'name'=>$r['NAME'],'price'=>(float)$r['PRICE'],
            'photo'=>'','article'=>'','brand'=>'','volume'=>'','viscosity'=>'','stores'=>[],'emptyStores'=>[],
            'clearance'=>true,'defect'=>'','url'=>'/catalog/utsenennye-tovary/?id='.$id];
        $props=\CIBlockElement::GetProperty(102,$id,['sort'=>'asc'],['ACTIVE'=>'Y']);
        while($p=$props->Fetch()) {
            $v=is_scalar($p['VALUE'])?trim(html_entity_decode(strip_tags((string)$p['VALUE']),ENT_QUOTES,'UTF-8')):'';
            if($p['CODE']==='CML2_ARTICLE')$item['article']=$v;
            if($p['CODE']==='OPISANIEDEFEKTA')$item['defect']=$v;
            if(in_array($p['CODE'],['CML2_MANUFACTURER','PROIZVODITEL','PROIZVODITEL_1'],true)&&!$item['brand'])$item['brand']=(string)($p['VALUE_ENUM']?:$v);
        }
        if(!$item['defect'])$item['defect']='Причина уценки не указана — осмотрите товар в магазине';
        foreach([(int)$r['DETAIL_PICTURE'],(int)$r['PREVIEW_PICTURE']] as $photo) {
            $path=$photo?\CFile::GetPath($photo):'';
            if(str_starts_with($path,'/upload/iblock/') && is_file($_SERVER['DOCUMENT_ROOT'].$path)) {$item['photo']=$path;break;}
        }
        $result[$id]=$item;
    }
    return $result;
}
