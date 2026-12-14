<?php
namespace Interkom;
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

function imagePath(int $id): string {
    if (!$id) return '';
    $file=\CFile::GetFileArray($id);
    $url=$file['SRC'] ?? '';
    if (!preg_match('~^/upload/(?:iblock|medialibrary)/[a-z0-9_/-]+\.(?:png|jpe?g|webp|gif)$~iD',$url)) return '';
    $root=realpath($_SERVER['DOCUMENT_ROOT'].'/upload');
    $path=realpath($_SERVER['DOCUMENT_ROOT'].$url);
    return $root && $path && str_starts_with($path,$root.'/') && is_file($path) ? $url : '';
}

function productDetail(int $id,int $section): array {
    $record=\CIBlockElement::GetList([],[
        'ID'=>$id,'IBLOCK_ID'=>33,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'
    ],false,false,['ID','NAME','PREVIEW_PICTURE','DETAIL_PICTURE','DETAIL_TEXT','DETAIL_TEXT_TYPE','PREVIEW_TEXT','PREVIEW_TEXT_TYPE'])->Fetch();
    if (!$record) return [];
    // Customer-facing properties from the existing catalog. Integration flags remain private.
    $codes=explode(' ','CML2_ARTICLE MANUFACTURER TIP COUNTRY KOMLEKTNOST OBYEM VYAZKOST_MASLA KLASSIFIKASIAPOSAE GROUP_API SOSTAV MATERIAL MODEL MARKA NAZNACHENIE OBLASTPRIMENENIA KATEGORIYA EMKOST PUSKOVOITOK POLYARNOST VYSOTA_PODEMA VISOTAPROFILIA DIAMETR DIAMETR_RASPOLOZHENIYA_OTVERSTIY KOL_VO_KREPEZHNYKH_OTVERSTIY MAKSIMALNOE_DAVLENIE MAKSIMALNOE_RAZRESHENIE PODDERZHKA SHIPYI SHIRINAPROFILIA BRELOKSZHKDISPLEEM GRUPPA TIP_DISKA TURBOTAYMER SHIRINA_OBODA EKRAN ENROUTE_STATUS VYKHODNOE_NAPRYAZHENIE MAKSIMALNYY_TOK VYSOTA_PODKHVATA ZAPAKH ZAPUSKDVIGATELIA FUNKSIAOBRATNOISVIAS GRUZOPODEMNOST TIPZOKOLIA KONSTRUKTSIYA KUZOV RAZMER_2 RAZMER VIBROOPOVESCHENIE ZVETOVAIATEMPERATURA TUNING SEZONNOST DVIGATEL RAZMER_SHCHETKI');
    $facts=[];
    $pictures=[(int)$record['DETAIL_PICTURE'],(int)$record['PREVIEW_PICTURE']];
    $props=\CIBlockElement::GetProperty(33,$id,['sort'=>'asc','id'=>'asc'],['ACTIVE'=>'Y']);
    while ($prop=$props->Fetch()) {
        if ($prop['CODE']==='MORE_PHOTO') {
            $pictures[]=(int)$prop['VALUE'];
            continue;
        }
        if (!in_array($prop['CODE'],$codes,true) || !in_array($prop['PROPERTY_TYPE'],['S','N','L'],true)) continue;
        $value=$prop['PROPERTY_TYPE']==='L' ? $prop['VALUE_ENUM'] : $prop['VALUE'];
        if (!is_scalar($value) || trim((string)$value)==='') continue;
        $facts[$prop['CODE']]['name']=$prop['NAME'];
        $facts[$prop['CODE']]['values'][]=trim(strip_tags((string)$value));
    }
    $table=[];
    // Put the familiar key specifications before category-specific ones.
    foreach (array_unique(array_merge(['CML2_ARTICLE','MANUFACTURER','OBYEM','VYAZKOST_MASLA'],array_keys($facts))) as $key) {
        if (isset($facts[$key])) $table[]=[$facts[$key]['name'],implode(', ',array_unique($facts[$key]['values']))];
    }
    $gallery=[];
    foreach (array_unique($pictures) as $picture) {
        $path=imagePath($picture);
        if ($path && !in_array($path,$gallery,true)) $gallery[]=$path;
    }
    $description=$record['DETAIL_TEXT'] ?: $record['PREVIEW_TEXT'];
    $type=$record['DETAIL_TEXT'] ? $record['DETAIL_TEXT_TYPE'] : $record['PREVIEW_TEXT_TYPE'];
    // Legacy HTML may contain scripts or embedded external assets. Render its text safely.
    if ($type==='html') {
        $description=preg_replace('~<(script|style)\b[^>]*>.*?</\1>~is','',$description);
        $description=preg_replace('~<(?:br\s*/?|/p|/div|/li|/h[1-6])\s*>~i',"\n",$description);
        $description=html_entity_decode(strip_tags($description),ENT_QUOTES|ENT_HTML5,'UTF-8');
    }
    $related=[];
    foreach(rows('SELECT DISTINCT e.ID,e.SORT'.source().' AND s.ID='.$section.' AND e.ID<>'.$id.' ORDER BY e.SORT,e.ID LIMIT 3') as $row)
        $related[]=(int)$row['ID'];
    return ['id'=>$id,'facts'=>$table,'gallery'=>$gallery,'description'=>trim($description),'related'=>$related];
}
