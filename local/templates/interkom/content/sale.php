<?php
namespace Interkom;
if (!defined('IK_CONTENT')) exit;
$compareArgs=array_intersect_key($_GET,array_flip(['sections','stock','sort','size','p']));
?>
<?php if(defined('IK_CONTENT_REVIEW')):?><div class="sale-layout-switch" role="navigation" aria-label="Варианты распродажи">
<span>Сравнить макеты</span>
<a href="<?=contentUrl('sale',['layout'=>'dropdown']+$compareArgs)?>" <?=$c['layout']==='dropdown'?'aria-current="page"':''?>>А · Категории в дропдауне</a>
<a href="<?=contentUrl('sale',['layout'=>'sidebar']+$compareArgs)?>" <?=$c['layout']==='sidebar'?'aria-current="page"':''?>>Б · Категории слева</a>
</div><?php endif?>
<?php require __DIR__.($c['layout']==='sidebar'?'/sale-sidebar.php':'/sale-dropdown.php'); ?>
