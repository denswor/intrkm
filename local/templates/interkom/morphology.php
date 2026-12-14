<?php
namespace Interkom;
use Bitrix\Main\Application;
use Bitrix\Main\Loader;
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

// Bitrix's Russian stemmer handles regular endings. These alternations need explicit aliases.
function stemAliases(): array {
    return ['масел'=>'масл','колец'=>'кольц','колодок'=>'колодк','ремн'=>'ремен'];
}
function searchFold(string $text): string {
    return str_replace('ё','е',mb_strtolower($text));
}
function russianStem(string $word): string {
    static $cache=[];
    $word=searchFold($word);
    if (isset($cache[$word])) return $cache[$word];
    static $ready=false;
    if (!$ready) {
        if (!Loader::includeModule('search')) throw new \RuntimeException('Search module unavailable');
        \stemming_init('ru');
        $ready=true;
    }
    $stem=searchFold(\stemming_ru(mb_strtoupper($word)));
    return $cache[$word]=stemAliases()[$stem] ?? $stem;
}
function morphologyTerms(string $query): array {
    $terms=[];
    foreach (searchWords($query) as $word) {
        $word=searchFold(preg_replace('/[^\pL\pN]/u','',$word));
        if ($word==='') continue;
        $stem=preg_match('/^[а-я]{4,}$/uD',$word) ? russianStem($word) : null;
        if ($stem!==null && mb_strlen($stem)<3) $stem=null;
        $needles=[$stem ?? $word];
        if ($stem!==null) {
            foreach (stemAliases() as $alias=>$normal) if ($normal===$stem) $needles[]=$alias;
        }
        $terms[]=['word'=>$word,'stem'=>$stem,'needles'=>array_unique($needles)];
    }
    return $terms;
}
function hasMorphology(array $terms): bool {
    return count(array_filter($terms,static fn($term)=>$term['stem']!==null))>0;
}
function foldedSql(string $column): string {
    return "REPLACE(LOWER($column),'ё','е')";
}
function candidateCondition(array $terms,bool $content): string {
    $helper=Application::getConnection()->getSqlHelper();
    $where='';
    foreach ($terms as $term) {
        $options=[];
        foreach ($term['needles'] as $needle) {
            $needle=$helper->forSql($needle);
            foreach($content ? ['e.NAME','e.PREVIEW_TEXT','e.DETAIL_TEXT'] : ['e.NAME'] as $column)
                $options[]="LOCATE('$needle',".compactSql(foldedSql($column)).")>0";
            if (!$content) $options[]="EXISTS(SELECT 1 FROM b_iblock_element_property a
                LEFT JOIN b_iblock_property_enum u ON u.ID=a.VALUE_ENUM AND a.IBLOCK_PROPERTY_ID=293
                WHERE a.IBLOCK_ELEMENT_ID=e.ID AND a.IBLOCK_PROPERTY_ID IN (281,293)
                AND LOCATE('$needle',".compactSql(foldedSql('COALESCE(u.VALUE,a.VALUE)')).")>0)";
        }
        $where.=' AND ('.implode(' OR ',$options).')';
    }
    return $where;
}
function searchPlainText(string $text): string {
    // Older content sometimes stores HTML as escaped text, including two levels of entities.
    for($i=0;$i<3;$i++) {
        $decoded=html_entity_decode($text,ENT_QUOTES|ENT_HTML5,'UTF-8');
        if($decoded===$text) break;
        $text=$decoded;
    }
    $text=preg_replace('~<(script|style)\b[^>]*>.*?</\1>~is',' ',$text);
    $text=preg_replace('~<!--.*?-->|</?[a-z][^>]*>~is',' ',$text);
    return trim(preg_replace('/\s+/u',' ',$text));
}
function morphologyResults(string $query,string $base,bool $content=false): array {
    static $cache=[];
    $key=hash('sha256',$query.$base.(int)$content);
    if(isset($cache[$key])) return $cache[$key];
    $terms=morphologyTerms($query);
    $fields=$content ? 'e.PREVIEW_TEXT,e.DETAIL_TEXT' : "(SELECT GROUP_CONCAT(COALESCE(u.VALUE,a.VALUE) SEPARATOR ' ')
        FROM b_iblock_element_property a LEFT JOIN b_iblock_property_enum u
        ON u.ID=a.VALUE_ENUM AND a.IBLOCK_PROPERTY_ID=293
        WHERE a.IBLOCK_ELEMENT_ID=e.ID AND a.IBLOCK_PROPERTY_ID IN (281,293)) ATTRIBUTES";
    $candidates=[];
    $known=array_fill(0,count($terms),false);
    foreach(rows("SELECT DISTINCT e.ID,e.NAME,$fields".$base.candidateCondition($terms,$content)) as $row) {
        $raw=$row['NAME'].' '.($content ? ($row['PREVIEW_TEXT'].' '.$row['DETAIL_TEXT']) : ($row['ATTRIBUTES'] ?? ''));
        $text=searchFold(searchPlainText($raw));
        $compact=preg_replace('/[^\pL\pN]/u','',$text);
        preg_match_all('/[а-я]+/u',$text,$words);
        $stems=[];
        foreach(array_unique($words[0]) as $word) $stems[russianStem($word)]=true;
        $matches=[];
        foreach($terms as $n=>$term) {
            if ($term['stem']===null) $matches[$n]=['exact'=>str_contains($compact,$term['word']),'prefix'=>false];
            else {
                $exact=isset($stems[$term['stem']]);
                $prefix=false;
                foreach($words[0] as $word) if(str_starts_with($word,$term['word'])) {$prefix=true;break;}
                $matches[$n]=compact('exact','prefix');
                $known[$n]=$known[$n] || $exact;
            }
        }
        $candidates[(int)$row['ID']]=$matches;
    }
    $ids=[];
    foreach($candidates as $id=>$matches) {
        foreach($matches as $n=>$match) {
            // Complete word forms use stem equality. Prefixes remain available for unfinished input.
            if (!$match['exact'] && ($known[$n] || !$match['prefix'])) continue 2;
        }
        $ids[]=$id;
    }
    return $cache[$key]=['ids'=>$ids,'known'=>$known];
}
function morphologyIds(string $query,string $base,bool $content=false): array {
    return morphologyResults($query,$base,$content)['ids'];
}
function morphologyStartRank(string $query): string {
    $terms=morphologyTerms($query);
    if (!$terms) return '0';
    $helper=Application::getConnection()->getSqlHelper();
    $options=[];
    foreach($terms[0]['needles'] as $needle) {
        $needle=$helper->forSql($needle);
        $options[]="LOCATE('$needle',".compactSql(foldedSql('e.NAME')).")=1";
    }
    return '('.implode(' OR ',$options).')';
}
