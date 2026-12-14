<?php
namespace Interkom;
if (!defined('IK_CONTENT') || empty($ikContent)) exit;
function ch($v): string {return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function contentUrl(string $page,array $params=[]): string {
    if(defined('IK_CONTENT_REVIEW'))return ch('/preview/pages/?'.http_build_query(['page'=>$page]+$params));
    $routes=['shops'=>'/shops/','delivery'=>'/info/usloviya-dostavki.php','sale'=>'/catalog/rasprodazha/','clearance'=>'/catalog/utsenennye-tovary/','news'=>'/info/news/','actions'=>'/info/actions/'];
    return ch($routes[$page].($params?'?'.http_build_query($params):''));
}
$c=$ikContent;$page=$c['page'];
$icons=json_decode(file_get_contents(__DIR__.'/../ik_preview/frontend/src/icons.json'),true);
$ic=static fn($name)=>$icons[$name]??$icons['package'];
$money=static fn($value)=>number_format((float)$value,0,',',' ').' ₽';
$labels=['shops'=>'Магазины','delivery'=>'Доставка и оплата','sale'=>'Распродажа','clearance'=>'Уценка','actions'=>'Акции','news'=>'Новости'];
$itemMap=array_column($products,null,'id');
$paging=static function()use($c,$page){if(($c['pages']??1)<2)return;
    echo '<div class="ik-pages" role="navigation" aria-label="Страницы">';
    for($i=1;$i<=$c['pages'];$i++) {
        if($i>2&&$i<$c['pages']&&abs($i-$c['p'])>1){if($i===3||$i===$c['p']+2)echo '<span>…</span>';continue;}
        $args=array_intersect_key($_GET,array_flip(['year','mode','sections','stock','sort','size','layout','view']));$args['p']=$i;
        echo '<a href="'.contentUrl($page,$args).'" '.($i===$c['p']?'aria-current="page"':'').'>'.$i.'</a>';
    }echo '</div>';
};
?>
<div class="ik ik-content">
<?php if(defined('IK_CONTENT_REVIEW')):?><div class="content-review"><span>Предложение страниц · 01</span><div role="navigation" aria-label="Варианты страниц"><?php foreach($labels as $key=>$name):?><a href="<?=contentUrl($key)?>" <?=$page===$key?'aria-current="page"':''?>><?=ch($name)?></a><?php endforeach?></div></div><?php endif?>
<div class="crumb"><a href="/">Главная</a><?=$ic('chevron-right')?><?php if(!empty($c['article'])):?><a href="<?=contentUrl($page)?>"><?=ch($c['title'])?></a><?=$ic('chevron-right')?>Публикация<?php else:?><?=ch($c['title'])?><?php endif?></div>
<?php if(empty($c['article'])&&!in_array($page,['sale','clearance'],true)&&empty($c['detail'])):?><div class="content-heading"><div><h1><?=ch($c['title'])?></h1><p class="content-lead"><?=ch([
'shops'=>'Выберите магазин, в который удобно заехать.',
'delivery'=>'Как получить заказ и оплатить покупку.',
'sale'=>'Специальные предложения из нашего каталога.',
'clearance'=>'Товары с особенностями. Все важные детали — до покупки.',
'actions'=>'Предложения и события Интеркома.',
'news'=>'Что нового в Интеркоме и мире автокомпонентов.',
][$page])?></p></div><?php if($page==='shops'):?><a class="content-contact" href="tel:+73512201888"><?=$ic('phone')?>+7 (351) 220-18-88</a><?php endif?></div><?php endif?>

<?php if(!empty($c['contentError'])) {echo '<h1>Материал не найден</h1><a href="'.contentUrl($page).'">Все публикации</a></div>';return;} ?>
<?php require __DIR__.'/content/'.(['news'=>'publications','actions'=>'publications'][$page]??$page).'.php'; ?>

<div class="content-bottom-nav"><a href="/catalog/">Каталог товаров <?=$ic('arrow-right')?></a><?php if(defined('IK_CONTENT_REVIEW')):?><span>Макеты для согласования · локальная витрина</span><?php endif?></div>
</div>
