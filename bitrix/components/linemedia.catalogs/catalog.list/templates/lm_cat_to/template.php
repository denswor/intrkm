<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<pre><? //print_r($arResult['ITEMS']);?></pre>
<? if (!empty($arResult['ITEMS'])) { ?>
<div class="lm-catalogs-list-wrapper">
	<div class="hr-custom-light offset-b-20"></div>
	<div class="filter-block">
		<div class="filter-block-left pull-left form-horizontal offset-r-20">
			<span class="text-uppercase text-12 offset-r-20">C??? ???????? ?? ?????:</span>
			<select class="width-200">
				<option>? ???????</option>
				<option>2</option>
			</select>
		</div>
		<div class="filter-block-left pull-left form-horizontal offset-b-20">
			<span class="text-uppercase text-12 offset-r-20">??????:</span>
			<select class="width-200 count-to"></select>
		</div>
		<div class="clearfix"></div>
	</div>

	<table class="table catalog-to-result-table offset-b-20">
		<? foreach ($arResult['ITEMS'] as $item) { ?>
		<tr>
			<td class="check-bl">
				<input type="checkbox"/>
			</td>
			<td class="title-bl">
				<a href="<?= $item['DETAIL_URL'] ?>"><?= $item['fields']['title']['value'] ?></a>
			</td>
			<td class="label-bl">
				<span title="?????? 10 ????? +-" class="label label-more text-uppercase">?????????????</span>
			</td>
			<td class="brand-bl">
				<span><?= $item['fields']['brand_title']['value'] ?></span>
			</td>
			<td class="info-bl">
				<a href="#"><i class="autoleo-icon-info"></i></a>
			</td>
			<td class="price-bl">
				<?
				if ($item['PRICES']) {
					if ($item['PRICES']['min'] == $item['PRICES']['max']) {
						if($item['PRICES']['max'] > 0) {
							?><span><?= $item['PRICES']['min_formatted'] ?></span><?
						}
					} else {
						?><span><?= $item['PRICES']['min_formatted'] ?> - <?= $item['PRICES']['max_formatted'] ?></span><?
					}
				}
				?>
			</td>
			<td class="analogs-bl">
				<div class="catalog-to-result-table-pop-up-block">
					<a href="#">???????</a>

					<div class="popup-outer">

						<table class="table">
							<tr>
								<th class="brand_bl">?????</th>
								<th class="info_bl">????</th>
								<th class="price_bl">????</th>
								<th class="supplier_bl">?????????</th>
								<th class="delivery_bl">????????</th>
								<th class="stat_bl">?????????? ??????? ??????????</th>
								<th class="action_bl">&nbsp;</th>
							</tr>
							<tr>
								<td class="brand_bl">LUKAS</td>
								<td class="info_bl">
									<a href="#"><i class="autoleo-icon-info"></i></a>
								</td>
								<td class="price_bl">700 ???.</td>
								<td class="supplier_bl">?????? 1</td>
								<td class="delivery_bl">~2 ?.</td>
								<td class="stat_bl"></td>
								<td class="action_bl">
									<a href="#" class="btn btn-red btn-sm">???????</a>
								</td>
							</tr>
						</table>
					</div>
				</div>
			</td>
			<td class="delivery-bl">

			</td>
		</tr>
		<? } ?>
	</table>
</div>

	<div class="lm-catalogs-catalog-nav">
		<hr />
		<?= $arResult['NAV_STRING'] ?>
	</div>
<? } else { ?>
	<p>
		<?= GetMessage('LM_CATALOGS_NO_ITEMS') ?>
	</p>
<? } ?>

<script>
	$(document).ready(function(){

		$('.catalog-to-result-table .catalog-to-result-table-pop-up-block > a').click(function(e){
			e.preventDefault();
			$('.popup-outer').hide();
			var t = $(this),
				popUp = t.next('.popup-outer');

			var firstClick = true;
			$(document).bind('click.myEvent', function(e) {
				if (!firstClick && $(e.target).closest('.popup-outer').length == 0) {
					popUp.fadeOut('100');
					$(document).unbind('click.myEvent');
				}
				firstClick = false;
			});

			if(popUp.is(":visible")){
				popUp.fadeOut('100');
			}else{
				popUp.fadeIn('100');

			}
		});


		function buildListTo($int, count){
			var $int = parseInt($int),
				count = parseInt(count),
				select = $('.count-to'),
				opt = '',
				maxTo = $int * count,
				newInt = $int;

				while(newInt <= maxTo){
					if(newInt == $int){
						opt += '<option>???</option>';
					}
					opt += '<option>' + newInt + '</option>';
					newInt += $int;
				}

				select.append(opt);
			//console.log($int);
		}

		buildListTo(10,15);

	});

</script>