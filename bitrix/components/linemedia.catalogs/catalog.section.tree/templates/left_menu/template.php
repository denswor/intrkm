<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>


<? function showtree($list) {?>
	<? if (!empty($list)) {?>
			<ul>
				<? foreach ($list as $arItem) { ?>
					<li class="lm-catalogs-section <?=($arItem['SELECTED'])?'active':''?>">
						<a href="<?= $arItem['SECTION_URL'] ?>">
							<? if ($arItem['SELECTED']) { ?>
								<b><?= $arItem['UF_TITLE'] ?></b>
							<? } else { ?>
								<?= $arItem['UF_TITLE'] ?>
							<? } ?>
						</a>
						<?  if (!empty($arItem['CHILDREN'])) { ?>
							<? showtree($arItem['CHILDREN']) ?>
						<? } ?>
					</li>
				<? } ?>
			</ul>
        <? } ?>
<? } ?>

<div class="lm-catalogs-sections-wrapper">
	<h5><a href="/catalogs/tuning/">??????? ???????</a></h5>

    <div class="lm-catalogs-sections-list">
        <? if ($arResult['TREE']) { ?>
			<? showtree($arResult['TREE']) ?>
        <? } ?>
    </div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		 var active = $('.lm-catalogs-sections-list').find('.active');
		 
		 	/*activeSection = active.closest('ul').addClass("active_section");
			activeSection.children('li:not(.active)').hide();
			
			activeWrapSection = activeSection.closest('li').addClass('no_close');
			activeWrapSection.closest('ul').addClass("active_section").children('li:not(.no_close)').hide();*/
			
			/*liWrapUlActive = ulActive.closest('li').addClass('no_close');
			liWrapUlActive.closest('ul').addClass("active_p_section").children('li:not(.no_close)').hide();
			
			activePSection = $('ul.active_p_section').closest("li").addClass('no_close');
			activePSection.closest('ul').children('li:not(.no_close)').hide();*/
			
				
	});
</script>