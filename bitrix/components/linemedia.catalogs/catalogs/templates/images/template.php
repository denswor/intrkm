<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if (!empty($arResult['CATALOGS'])) { ?>
	<div class="lm-hl-catalogs-list">
		<? foreach ($arResult['CATALOGS'] as $catalog) { ?>
			<div class="lm-hl-catalogs-list-item" onclick="location.href='<?= $catalog['URL'] ?>'">
				<? $title = htmlspecialchars($catalog['TITLE']) ?>
    			<h4>
    				<a href="<?= $catalog['URL'] ?>" class="item_title" title="<?= $title ?>">
    					<?= $title ?>
    				</a>
    			</h4>
				<a class="link" href="<?= $catalog['URL'] ?>">
					<img class="item_img" itemprop="image" src="http://api.auto-expert.info/data/catalogs/images/<?= $catalog['CODE'] ?>.jpg" width="130" height="" alt="<?= $title ?>" />
    			</a>
            </div>
		<? } ?>
	</div>
<? } ?>
