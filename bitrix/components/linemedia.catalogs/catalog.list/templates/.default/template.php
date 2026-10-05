<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if (!empty($arResult['ITEMS'])) { ?>
    <div class="lm-catalogs-list-wrapper">
        <? foreach ($arResult['ITEMS'] as $item) { ?>
            <div class="lm-catalogs-list-element" onclick="document.location.href = '<?= $item['DETAIL_URL'] ?>'">
                <div class="lm-catalogs-list-element-picture <?= ($item['NOIMAGE']) ? 'noimage' : '' ?>">
                    <a href="<?= $item['DETAIL_URL'] ?>">
                        <img src="<?= $item['PREVIEW_IMAGE'] ?>" title="<?= $item['fields']['title']['value'] ?>" />
                    </a>
                </div> 
                <div class="lm-catalogs-list-element-media">
                    <a class="lm-catalogs-list-element-name" href="<?= $item['DETAIL_URL'] ?>"><?= $item['fields']['title']['value'] ?></a>
                    <span class="lm-catalogs-list-element-brand"><?= $item['fields']['brand_title']['value'] ?></span>
                    <span class="lm-catalogs-list-element-article"><?= $item['fields']['article']['value'] ?></span>
                    <div class="lm-catalogs-list-element-price">
                        <? if ($item['fields']['price']['value'] > 0) { ?>
                        	<? if (CModule::IncludeModule('catalog')) { ?>
                        		<span><?= CCurrencyLang::CurrencyFormat($item['fields']['price']['value'], CCurrency::getBaseCurrency(), true) ?></span>
                        	<? } else { ?>
                        		<span><?= $item['fields']['price']['value'] ?> <?= GetMessage('LM_CATALOGS_RUB') ?></span>
                        	<? } ?>
                        <? } ?>
                    </div>
                </div>
            </div> 
        <? } ?>
        <div class="lm-catalogs-catalog-nav">
            <hr />
            <?= $arResult['NAV_STRING'] ?>
        </div>
    </div>
<? } else { ?>
    <p>
        <?= GetMessage('LM_CATALOGS_NO_ITEMS') ?>
    </p>
<? } ?>
