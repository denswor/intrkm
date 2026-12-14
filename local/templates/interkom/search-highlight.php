<?php
namespace Interkom;
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

// Use the same exact-stem / unfinished-prefix decision as the search, within its actual corpus.
function highlightTerms(string $query,string $base,bool $content=false): array {
    $terms=morphologyTerms($query);
    $known=hasMorphology($terms) ? morphologyResults($query,$base,$content)['known'] : [];
    foreach($terms as $i=>&$term) $term['prefixAllowed']=empty($known[$i]);
    unset($term);
    return $terms;
}
function searchRanges(string $text,array $terms): array {
    $ranges=[];
    preg_match_all('/[а-яё]+/iu',$text,$words,PREG_OFFSET_CAPTURE);
    $literalTerms=[];
    foreach($terms as $term) {
        if ($term['stem']===null) {$literalTerms[]=$term['word'];continue;}
        foreach($words[0] as [$word,$offset]) {
            if(russianStem($word)===$term['stem'] || ($term['prefixAllowed'] && str_starts_with(searchFold($word),$term['word'])))
                $ranges[]=[$offset,$offset+strlen($word)];
        }
    }
    // Preserve punctuation in articles/specifications, e.g. query 5w40 highlights the original 5W-40.
    if($literalTerms) {
        $normalized='';
        $starts=$ends=[];
        preg_match_all('/[\pL\pN]/u',$text,$chars,PREG_OFFSET_CAPTURE);
        foreach($chars[0] as [$char,$offset]) {
            $fold=searchFold($char);
            $pos=strlen($normalized);
            $starts[$pos]=$offset;
            $normalized.=$fold;
            $ends[strlen($normalized)]=$offset+strlen($char);
        }
        foreach($literalTerms as $needle) {
            $cursor=0;
            while(($at=strpos($normalized,$needle,$cursor))!==false) {
                $end=$at+strlen($needle);
                if(isset($starts[$at],$ends[$end])) $ranges[]=[$starts[$at],$ends[$end]];
                $cursor=$end;
            }
        }
    }
    usort($ranges,static fn($a,$b)=>$a[0]<=>$b[0]);
    $merged=[];
    foreach($ranges as [$start,$end]) {
        $last=count($merged)-1;
        if($last>=0 && $merged[$last][1]>=$start) $merged[$last][1]=max($merged[$last][1],$end);
        else $merged[]=[$start,$end];
    }
    return $merged;
}
function searchParts(string $text,array $terms): array {
    $parts=[];
    $position=0;
    foreach(searchRanges($text,$terms) as [$start,$end]) {
        if($start>$position) $parts[]=['text'=>substr($text,$position,$start-$position),'match'=>false];
        $parts[]=['text'=>substr($text,$start,$end-$start),'match'=>true];
        $position=$end;
    }
    if($position<strlen($text)) $parts[]=['text'=>substr($text,$position),'match'=>false];
    return $parts;
}
function highlighted(string $text,array $terms): string {
    $html='';
    foreach(searchParts($text,$terms) as $part) {
        $safe=htmlspecialchars($part['text'],ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
        $html.=$part['match'] ? '<mark class="search-match">'.$safe.'</mark>' : $safe;
    }
    return $html;
}
function hasSearchMatch(string $text,array $terms): bool {
    return searchRanges($text,$terms)!==[];
}
function searchExcerpt(string $preview,string $detail,array $terms,int $length=240): string {
    $text=searchPlainText($preview.' '.$detail);
    if(mb_strlen($text)<=$length) return $text;
    $ranges=searchRanges($text,$terms);
    $match=$ranges ? mb_strlen(substr($text,0,$ranges[0][0])) : 0;
    $start=max(0,$match-64);
    $snippet=mb_substr($text,$start,$length);
    if($start>0) $snippet=preg_replace('/^\S*\s+/u','',$snippet);
    $hasTail=$start+$length<mb_strlen($text);
    if($hasTail) $snippet=preg_replace('/\s+\S*$/u','',$snippet);
    return ($start>0?'… ':'').trim($snippet).($hasTail?' …':'');
}
