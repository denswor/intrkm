<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<? if ($arResult['TREE']) { ?>
	<h5>??????????</h5>
		
	<div class="section-background">
		<? 	$counter = 0;
			$elems = count($arResult['TREE']);
			foreach ($arResult['TREE'] as $arItem) { $counter++; ?>
	    	
			<div class="section <?= ($counter % 3 == 0) ? 'last' : '' ?>">
				<? if (is_readable($_SERVER['DOCUMENT_ROOT'].'/upload/catalogs/'.$arParams['CATALOG'].'/'.$arItem['UF_CODE'].'.png')) { ?>
					<a href="<?= $arItem['SECTION_URL'] ?>">
						<div class="photo">
							<img src="/timthumb.php?src=/upload/catalogs/<?= $arParams['CATALOG'] ?>/<?= $arItem['UF_CODE'] ?>.png&w=195&h=135&zc=2&q=90" title="<?= $arItem['NAME'] ?>" alt="<?= $arItem['NAME'] ?>" />
						</div>
					</a>
	            <? } elseif ($arParams['INCLUDE_FIRST_ELEMENT'] == 'Y' && !empty($arItem['ELEMENT']['UF_IMAGE'])) {
	                ?>
					<a href="<?= $arItem['SECTION_URL'] ?>">
	                    <div class="photo" style="background: url('<?= $arItem['PREVIEW_IMAGE'] ?>') no-repeat center;">                        
	                    </div>
	                </a>
				<? } ?>
				<span>
					<a href="<?= $arItem['SECTION_URL'] ?>"><?= $arItem['UF_TITLE'] ?></a>
				</span>
				
				<? if ($arItem['CHILDREN']) { 
						$counterSubPrev = 0;
						$counterSub = 0; 
						$liElem = count($arItem['CHILDREN']);
					?>
	                <ul class="subsections-prev">
	                	<? foreach ($arItem['CHILDREN'] as $arChild) { $counterSubPrev++ ?>
	                    	<? if($counterSubPrev == 3 && $liElem > $counterSubPrev){ ?>
	                            <li>
									<a href="<?= $arChild['SECTION_URL'] ?>"><?= $arChild['UF_TITLE'] ?></a>
								</li>
	                        <? 
								break;
							} ?>
							<li>
								<a href="<?= $arChild['SECTION_URL'] ?>"><?= $arChild['UF_TITLE'] ?></a>
							</li>
						<? } ?>
	                </ul>
					<ul class="subsections">
						<? foreach ($arItem['CHILDREN'] as $arChild) { $counterSub++ ?>
							<li>
								<a href="<?= $arChild['SECTION_URL'] ?>"><?= $arChild['UF_TITLE'] ?></a>
							</li>
						<? } ?>
					</ul>
	                <? if ($liElem > 3) { ?>
	                    <div class="more">
	                        ...
	                    </div>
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
			$(".section-background > .section").each(function(){
				console.log($(this).height());
	            $(this).css({"height" : $(this).height()});
	        });
		});
			
	</script>
<? } ?>