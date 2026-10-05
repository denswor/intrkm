<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>


<? if (!empty($arResult['CATALOGS'])) { ?>
	<div class="lm-hl-catalogs-list">
		<? foreach ($arResult['CATALOGS'] as $catalog) { ?>
			<div class="lm-hl-catalogs-list-item" onclick="location.href='<?= $catalog['URL'] ?>'">
            	<div class="item_img-block">
                    <a class="link" href="<?= $catalog['URL'] ?>">
                        <img class="item_img" itemprop="image" src="<?=$catalog['IMAGE']?>" width="130" height="" alt="<?= $title ?>" />
                    </a>
                </div>
				<? $title = htmlspecialchars($catalog['TITLE']) ?>
    			<h4>
    				<a href="<?= $catalog['URL'] ?>" class="item_title" title="<?= $title ?>">
    					<?= $title ?>
    				</a>
    				<? if ($arParams['SHOW_ELEMENTS_QUANTITY']) { ?>
    					<div class="quantity">
    						<?= GetMessage('LM_CATALOG_ELEMENTS') ?>: <?= intval($catalog['ELEMENTS_QUANTITY']) ?>
    					</div>
    				<? } ?>
    			</h4>
            </div>
		<? } ?>
	</div>
<? } ?>
