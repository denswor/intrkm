<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if ($arResult['TREE']) { ?>
	<h5><?= GetMessage('LM_CATALOGS_SECTIONS') ?></h5>
		
	<div class="section-background">
		<? $counter = 0; ?>
		<? $elems = count($arResult['TREE']); ?>
		<? foreach ($arResult['TREE'] as $arItem) { $counter++; ?>
			<div class="section <?= ($counter % 3 == 0) ? 'last' : '' ?>">
				<? if (!empty($arItem['image'])) { ?>
					<a href="<?= $arItem['url'] ?>">
						<div class="photo">
							<img src="<?= $arItem['element-image'] ?>" title="<?= $arItem['title'] ?>" alt="<?= $arItem['title'] ?>" />
						</div>
					</a>
				<? } else { ?>
					<? if ($arParams['INCLUDE_ELEMENT'] == 'Y' && !empty($arItem['element']['image'])) { ?>
						<a href="<?= $arItem['url'] ?>">
		                    <div class="photo" style="background: url('<?= $arItem['element-image'] ?>') no-repeat center;"></div>
		                </a>
					<? } ?>
				<? } ?>
				
				<span>
					<a href="<?= $arItem['url'] ?>"><?= $arItem['title'] ?></a>
				</span>
				
				<? if ($arItem['children']) { ?>
					<?
						$counterSubPrev = 0;
						$counterSub = 0; 
						$liElem = count($arItem['children']);
					?>
	                <ul class="subsections-prev">
	                	<? foreach ($arItem['children'] as $arChild) { $counterSubPrev++ ?>
	                    	<? if ($counterSubPrev == 3 && $liElem > $counterSubPrev){ ?>
	                            <li>
	                            	<?= $arChild['empty'] ?>
									<a href="<?= $arChild['url'] ?>"><?= $arChild['title'] ?></a>
								</li>
	                        	<? break; ?>
							<? } ?>
							<li>
								<a href="<?= $arChild['url'] ?>"><?= $arChild['title'] ?></a>
							</li>
						<? } ?>
	                </ul>
					<ul class="subsections">
						<? foreach ($arItem['children'] as $arChild) { $counterSub++ ?>
							<li>
								<a href="<?= $arChild['url'] ?>"><?= $arChild['title'] ?></a>
							</li>
						<? } ?>
					</ul>
	                <? if ($liElem > 3) { ?>
	                    <div class="more">...</div>
	                <? } ?>
				<? } ?>
			</div>
	        <? if (($counter % 3 == 0) || ($elems == $counter)) { ?>
				<div class="clearfix"></div>
	            <hr class="divider"/>
			<? } ?>
		<? } ?>
	</div>
	<script type="text/javascript">
		$(document).ready(function(){
			$(".section-background > .section").each(function() {
	            $(this).css({"height" : $(this).height()});
	        });
		});
	</script>
<? } ?>