<?php
namespace Interkom;
if (!defined('IK_CONTENT')) exit;
?>

<?php if($c['article']):$a=$c['article'];?>
<article class="content-article"><div class="article-heading"><span class="content-eyebrow"><?=$page==='news'?'Новости компании':'Предложение Интеркома'?></span><h1><?=ch($a['name'])?></h1><div class="article-meta"><time><?=ch($a['date'])?></time><?php if($page==='actions'):?><span class="content-badge <?=$a['expired']?'neutral':'outline'?>"><?=$a['expired']?'Акция завершена':($a['end']?'До '.$a['end']:'Срок требует подтверждения')?></span><?php endif?></div></div>
<?php if($a['photo']):?><div class="article-cover"><img src="<?=ch($a['photo'])?>" alt=""></div><?php endif?>
<div class="article-body"><?php foreach(preg_split('/\n+/',$a['body']) as $paragraph):if(trim($paragraph)==='')continue;?><p><?=ch($paragraph)?></p><?php endforeach?></div>
<?php if($page==='actions'):?><div class="article-note"><?=$ic('info')?><p>Материал из существующего сайта. Текущие условия и участие товаров в акции нужно подтвердить. Связанные товары появятся после проверки привязок.</p></div><?php endif?>
<div class="article-bottom"><a href="<?=contentUrl($page)?>"><?=$ic('arrow-left')?><?= $page==='news'?'Все новости':'Все акции'?></a><a href="/catalog/">Перейти в каталог <?=$ic('arrow-right')?></a></div></article>
<?php else:?>
<?php if($page==='actions'):?><div class="content-review-note">Показываем реальные материалы из базы. Отсутствие даты окончания не означает, что акция действует сегодня; такие предложения отмечены отдельно.</div><?php endif?>
<div class="editorial-tools"><div class="content-tabs" role="navigation" aria-label="Материалы"><?php if($page==='actions'):foreach([''=>'Все предложения','dated'=>'С указанным сроком','archive'=>'Завершённые'] as $key=>$name):?><a href="<?=contentUrl($page,['mode'=>$key])?>" <?=$c['mode']===$key?'aria-current="page"':''?>><?=ch($name)?></a><?php endforeach;else:?><span><?=ch($c['count'])?> публикаций</span><?php endif?></div>
<form method="get"><input type="hidden" name="page" value="<?=$page?>"><?php if($page==='actions'):?><input type="hidden" name="mode" value="<?=ch($c['mode'])?>"><?php endif?><label>Год <select name="year" aria-label="Год публикации"><option value="">Все годы</option><?php foreach($c['years'] as $year):?><option value="<?=$year?>" <?=$c['year']===$year?'selected':''?>><?=$year?></option><?php endforeach?></select></label><button class="secondary">Показать</button></form></div>
<div class="editorial-grid <?=$page==='actions'?'action-grid':''?>">
<?php $n=0;foreach($c['entries'] as $a):$n++;?><a class="editorial-card" href="<?=contentUrl($page,['id'=>$a['id']])?>"><div class="editorial-image"><?php if($a['photo']):?><img src="<?=ch($a['photo'])?>" alt="" loading="<?=$n<3?'eager':'lazy'?>"><?php else:?><?=$ic($page==='news'?'file-text':'tag')?><?php endif?><?php if($page==='actions'):?><span class="content-badge <?=$a['expired']?'neutral':'outline'?>"><?=$a['expired']?'Завершена':($a['end']?'До '.$a['end']:'Срок не указан')?></span><?php endif?></div><div class="editorial-copy"><time><?=ch($a['date'])?></time><h2><?=ch($a['name'])?></h2><p><?=ch($a['excerpt'])?><?=mb_strlen($a['excerpt'])===180?'…':''?></p><?php if($page==='actions'):?><span class="content-inline">Условия предложения <?=$ic('arrow-right')?></span><?php endif?></div></a><?php endforeach?></div>
<?php if(!$c['entries']):?><div class="content-empty"><?=$ic('calendar')?><h2>Здесь пока нет публикаций</h2><p>Попробуйте выбрать другой год или посмотреть все предложения.</p><a class="secondary" href="<?=contentUrl($page)?>">Сбросить выбор</a></div><?php endif?>
<?php $paging();endif?>
