<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
/*if(!InGroup(UG_OPT)){?>
<?if(empty($arResult['CNT']) && empty($arResult['CNT_DELAYED']) ):?>

    <div class="basket_block basket_block_empty">
        <div class="h"><a href="/order/">КОРЗИНА</a></div>
        <span class="basket_in"></span>
    </div>

<?else:?>

    <div class="basket_block <?if($arResult['CNT_DELAYED'] > 0):?>basket_block_with_delayed<?endif;?>">
        <div class="h"><a href="/order/">КОРЗИНА</a></div>

        <?if(InGroup(UG_OPT)){?>

        <div class="h_opt"><a href="/order/">Оформить<br /> заказ</a></div>

        <?}else{?>

        <span class="basket_in">

            <a class="in_cart" href="/order/"><?=intval($arResult['CNT'])?> в корзине</a>

            <?if($arResult['CNT_DELAYED'] > 0):?>
            <span class="delayed"><?=$arResult['CNT_DELAYED']?> отложено</span>
            <?endif;?>
        </span>

        <?}?>
    </div>
<?endif;?>
<?} */
?>

<?//if(InGroup(UG_OPT)){?>

    <div class="basket_block basket_block_empty">
        <div class="h h-opt">
        </div>
        <span class="basket_in"></span>
        <div class="basket-opt-one">
			<nowrap><?=intval($arResult['CNT'])?> поз.</nowrap>
            <!-- a href="/order/" class="basket-a">в корзине</a -->
        </div>
        <div class="basket-opt-two">
            <p><nowrap>На сумму:</nowrap></p>
            <span id="cart"><?=intval($arResult['GROSS_PRICE'])?></span> руб.

            <?
       
            if (intval($arResult['GROSS_PRICE']) > 0)
                echo "<a href='/order/'><div class='offer-basket'></div></a>";
            ?>


        </div>
    </div>

<?//}?>