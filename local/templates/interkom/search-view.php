<?php
namespace Interkom;
if (!defined('IK_STOREFRONT') || empty($ikSearch)) exit;
function searchEscape($value): string {return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function searchLink(array $changes=[]): string {
    $query=array_intersect_key($_GET,array_flip(['q','tab','stock','sort','size','page','brand','section']));
    foreach($query as $key=>$value) if(!is_scalar($value)) unset($query[$key]);
    return searchEscape('/search/?'.http_build_query(array_replace($query,$changes)));
}
$state=$ikSearch;
$icons=json_decode(file_get_contents(__DIR__.'/../ik_preview/frontend/src/icons.json'),true);
$items=array_column($products,null,'id');
$selected=$state['tab'];
$words=$state['query'];
$highlightTerms=$state['highlightTerms'];
$label='Поиск';
if($words!=='') $label='Результаты поиска «'.$words.'»';
if($state['brand']) $label.=' · '.$state['brand']['name'];
if($state['category']) $label.=' · '.$state['category']['name'];
?>
<div class="ik ik-search" data-total="<?=$state['total']?>">
<div class="crumb"><a href="/">Главная</a><?=$icons['chevron-right']?>Поиск</div>
<h1><?=searchEscape($label)?></h1>
<p class="count">Всего найдено <?=$state['total']?></p>
<div class="toolbar">
<div class="tabs" aria-label="Категории результатов">
<?php foreach($state['groups'] as $key=>$group):?>
<a href="<?=searchLink(['tab'=>$key,'page'=>null])?>" <?=$key===$selected?'aria-current="page"':''?>><?=$group['label']?> <span><?=$state['counts'][$key]?></span></a>
<?php endforeach?></div>
<form method="get" action="/search/" id="ik-search-controls" class="controls ik-tools">
<?php foreach(['q','tab','brand','section'] as $key): $value=param($key);if($value==='') continue;?>
<input type="hidden" name="<?=$key?>" value="<?=searchEscape($value)?>">
<?php endforeach?>
<?php if($selected==='products'):?>
<label class="switch"><input type="checkbox" role="switch" name="stock" value="1" <?=param('stock')==='1'?'checked':''?>>В наличии</label>
<?php else:?>
<?php foreach(['sort','stock'] as $key):if(param($key)==='') continue;?>
<input type="hidden" name="<?=$key?>" value="<?=searchEscape(param($key))?>"><?php endforeach?>
<?php endif?>
<?php foreach(['sort'=>[''=>'По релевантности','asc'=>'Сначала дешевле','desc'=>'Сначала дороже'],'size'=>[10=>'По 10',20=>'По 20',50=>'По 50']] as $key=>$options):
if($key==='sort' && $selected!=='products') continue;?>
<div class="ik-choice"><select name="<?=$key?>" aria-label="<?=$key==='sort'?'Сортировка':'На странице'?>">
<?php foreach($options as $value=>$name):?>
<option value="<?=$value?>" <?=param($key)===(string)$value?'selected':''?>><?=$name?></option>
<?php endforeach?>
</select></div>
<?php endforeach?>
<noscript><button class="primary">Применить</button></noscript>
</form>
</div>
<div class="ik-search-applied" aria-label="Уточнения поиска">
<?php foreach(['brand','category'] as $key):if(!$state[$key]) continue;?>
<a href="<?=searchLink([$key==='category'?'section':'brand'=>null,'page'=>null])?>" aria-label="Убрать уточнение <?=searchEscape($state[$key]['name'])?>"><?=searchEscape($state[$key]['name'])?><?=$icons['x']?></a>
<?php endforeach?></div>
<div class="layout <?=$selected==='products'?'':'full'?>">
<?php if($selected==='products'):?><aside>
<?php if($state['categories']):?><h3>В каталоге</h3>
<?php foreach($state['categories'] as $category):?>
<a href="<?=searchLink(['section'=>$category['id'],'page'=>null])?>" <?=($state['category']['id']??null)===$category['id']?'aria-current="true"':''?>><span><?=highlighted($category['name'],$highlightTerms)?></span><small><?=$category['count']?></small></a>
<?php endforeach;endif?>
<?php if($state['brands']):?><h3>Бренды</h3>
<?php foreach($state['brands'] as $brand):?>
<a href="<?=searchLink(['brand'=>$brand['id'],'page'=>null])?>" <?=($state['brand']['id']??null)===$brand['id']?'aria-current="true"':''?>><span><?=highlighted($brand['name'],$highlightTerms)?></span><small><?=$brand['count']?></small></a>
<?php endforeach;endif?>
</aside><?php endif?>
<section class="ik-search-results">
<?php if($selected==='products'):?>
<?php foreach($state['links'] as $id=>$url):$item=$items[$id]??null;if(!$item) continue;?>
<article class="product" data-search-product="<?=$id?>">
<a class="ik-search-picture" href="<?=searchEscape($url)?>" aria-label="<?=searchEscape($item['name'])?>">
<?php if($item['photo']):?><img loading="lazy" src="<?=searchEscape($item['photo'])?>" alt=""><?php else:?><span class="no-photo"><?=$icons['package']?>Фото пока нет</span><?php endif?></a>
<div><strong><a href="<?=searchEscape($url)?>"><?=highlighted($item['name'],$highlightTerms)?></a></strong>
<?php if($item['article']):?><small>Артикул <?=highlighted($item['article'],$highlightTerms)?></small><?php endif?>
<?php if($item['brand'] && hasSearchMatch($item['brand'],$highlightTerms)):?><small class="ik-search-brand">Бренд <?=highlighted($item['brand'],$highlightTerms)?></small><?php endif?>
<button class="ik-search-stock" data-stores="<?=$id?>"><?=$icons['box']?>Наличие в магазинах<?=$icons['chevron-down']?></button>
</div><div class="ik-search-purchase"><b class="price"><?=number_format($item['price'],fmod($item['price'],1)?2:0,',',' ')?> ₽</b>
<?php if(in_array($id,$ikBuy,true)):?>
<button class="primary" data-search-add="<?=$id?>"><?=$icons['shopping-cart']?>В корзину</button>
<?php else:?><span class="ik-search-unavailable">Недоступно для заказа</span><?php endif?>
</div>
</article>
<?php endforeach?>
<?php else:?>
<?php foreach($state['content'] as $entry):?>
<article><small><?=searchEscape($entry['kind'])?></small><strong><a href="<?=searchEscape($entry['url'])?>"><?=highlighted($entry['name'],$highlightTerms)?></a></strong>
<?php if($entry['snippet']):?><p><?=highlighted($entry['snippet'],$highlightTerms)?></p><?php endif?>
</article>
<?php endforeach?>
<?php endif?>
<?php if(!$state['counts'][$selected]):?>
<div class="empty"><h2><?=$words===''?'Что будем искать?':'Ничего не нашли'?></h2><p><?=$words===''?'Введите название товара или артикул в строке поиска.':'Попробуйте другое название, проверьте артикул или уберите уточнения.'?></p><a class="secondary" href="/catalog/">Перейти в каталог</a></div>
<?php endif?>
<?php if($state['counts'][$selected]):?><div class="pages"><span><?=($state['page']-1)*$state['size']+1?>–<?=min($state['page']*$state['size'],$state['counts'][$selected])?> из <?=$state['counts'][$selected]?></span>
<nav aria-label="Страницы поиска">
<?php $prev=0;for($n=1;$n<=$state['pages'];$n++):
if($n!==1 && $n!==$state['pages'] && abs($state['page']-$n)>2) continue;
if($prev+1<$n) echo '<span>…</span>';$prev=$n;?>
<a href="<?=searchLink(['page'=>$n])?>" <?=$state['page']===$n?'aria-current="page"':''?>><?=$n?></a>
<?php endfor?>
</nav></div><?php endif?>
</section></div></div>
