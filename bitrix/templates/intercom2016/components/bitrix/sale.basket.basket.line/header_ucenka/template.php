<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$cartStyle = 'bx-basket';
$cartId = "bx_basket".$component->getNextNumber();
$arParams['cartId'] = $cartId;

if ($arParams['POSITION_FIXED'] == 'Y')
{
	$cartStyle .= "-fixed {$arParams['POSITION_HORIZONTAL']} {$arParams['POSITION_VERTICAL']}";
	if ($arParams['SHOW_PRODUCTS'] == 'Y')
		$cartStyle .= ' bx-closed';
}
else
{
	$cartStyle .= ' bx-opener';
}
?>

<script>
	var <?=$cartId?> = new BitrixSmallCart;
</script>

<div class="bx-basket__container">
    <div class="bx-basket__item">
        <div class="bx-basket__item_title">Каталог:</div>
        <div id="<?=$cartId?>" class="<?=$cartStyle?>">
            <?
            $frame = $this->createFrame('bx_cart_block', false)->begin();
                require(realpath(dirname(__FILE__)).'/ajax_template.php');
            $frame->beginStub();

                require(realpath(dirname(__FILE__)).'/top_template.php');
            $frame->end();
            ?>
        </div>
    </div>
		<?$cartData = ucenka::getCartData()?>
    <div class="bx-basket__item">
        <div class="bx-basket__item_title">Уценка:</div>
        <div id="cart_ucenka" class="<?=$cartStyle?>">
            <div class="bx-hdr-profile">
                <div class="bx-basket-block">
                    <a href="/catalog/utsenennye-tovary/order/">
                        <?if ($cartData['count'] > 0):?><span class="num-poducts"><?=$cartData['count']?></span><?endif?>
	                    <?if ($cartData['sum'] > 0):?><span><strong><?=number_format($cartData['sum'], 0, '', ' ')?> <span class="currency">руб</span></strong></span><?endif?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
	<?=$cartId?>.siteId       = '<?=SITE_ID?>';
	<?=$cartId?>.cartId       = '<?=$cartId?>';
	<?=$cartId?>.ajaxPath     = '<?=$componentPath?>/ajax.php';
	<?=$cartId?>.templateName = '<?=$templateName?>';
	<?=$cartId?>.arParams     =  <?=CUtil::PhpToJSObject ($arParams)?>;
	<?=$cartId?>.closeMessage = '<?=GetMessage('TSB1_COLLAPSE')?>';
	<?=$cartId?>.openMessage  = '<?=GetMessage('TSB1_EXPAND')?>';
	<?=$cartId?>.activate();
</script>
