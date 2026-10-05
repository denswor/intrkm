<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
<div class="cat_to_section">
<?
if (!empty($arResult['TREE'])) { ?>
	<div class="lm-catalogs-list-wrapper">
		<div class="hr-custom-light offset-b-20"></div>
		<div class="filter-block">
        	<div class="filter-block-left form-horizontal offset-b-10 offset-r-20">
				<span class="text-uppercase filter-block-left-title text-12 offset-r-20"><?= GetMessage('LM_CATALOGS_MILEAGE_TEXT') ?></span>
                <div class="input-select-block">
                	<input type="text" class="input-select-block-inp pull-left filter-count-to" placeholder="<?= GetMessage('LM_CATALOGS_TEXT_ALL') ?>"/> 
                    <div class="select-block">
                    	<div class="options"></div>
                    </div>
                    <div class="clearfix"></div>
                </div>
				<!--<select class="width-200 filter-count-to"></select>-->
			</div>
			<div class="filter-block-left form-horizontal offset-b-20">
				<span class="text-uppercase filter-block-left-title text-12 offset-r-20"><?= GetMessage('LM_CATALOGS_DELIVERY_TEXT') ?></span>
				<select class="width-200 filter-date-delivery">
                	<option value="all"><?= GetMessage('LM_CATALOGS_TEXT_ALL') ?></option>
					<option value="0"><?= GetMessage('LM_CATALOGS_TEXT_IN_STOCK') ?></option>
					<option value="48"><?= GetMessage('LM_CATALOGS_2_DAYS') ?></option>
					<option value="72"><?= GetMessage('LM_CATALOGS_3_DAYS') ?></option>
					<option value="120"><?= GetMessage('LM_CATALOGS_5_DAYS') ?></option>
				</select>
			</div>
			<div class="top-buy-block"></div>
		</div>
        
        <div class="percentage-filling">
            <div class="filling-line"></div>
           	<div class="text-wrapper">
           		<div class="text"><span class="percentage">0</span><?= GetMessage('LM_CATALOGS_PERSENTAGE_TEXT') ?></div>
            </div>
        </div>
		<form method="post" action="<?=$arParams['SEARCH_URL']?>" class="lm_cat_to_form">
			<input type="hidden" name="<?=$arParams['ACTION_VAR']?>" value="ADD2BASKET" />
    		<input type="hidden" name="MULTIPLY_BASKET" value="Y" />
   
		<table class="table catalog-to-result-table offset-b-20">
        	<thead></thead>
        	<tbody>
			<? foreach ($arResult['TREE'] as $section) { ?>
			
			<tr data-section-id="<?= $section['id'] ?>" class="section-part danger" data-r-period="<?= $section['recommended_period'] ?>" data-r-delta="<?= $section['recommended_period_delta'] ?>">
				<td class="check-bl">
					<input type="checkbox"  disabled="disabled" name="part_id[<?=$section['id']?>]" value=""/>
                    <input type="hidden" name="q[<?=$section['id']?>]" value="" />
                    <input type="hidden" name="supplier_id[<?=$section['id']?>]" value="" />
                    <input type="hidden" name="brand_title[<?=$section['id']?>]" value="" />
                    <input type="hidden" name="max_available_quantity[<?=$section['id']?>]" value="1" />
   				</td>
				<td class="title-bl">
                    <span><?= $section['title'] ?></span>
				</td>
				<td class="label-bl">
					<span class="label text-uppercase"><?= GetMessage('LM_CATALOGS_LABEL_TEXT_ADDITIONALLY') ?></span>
				</td>
				<td class="brand-bl">
					<span>
						<img src="<?= dirname($templateFile) ?>/images/loader.gif" />
					</span>
				</td>
				<td class="info-bl">
					<a href="#"><i class="autoleo-icon-info"></i></a>
				</td>
				<td class="price-bl"></td>
				<td class="analogs-bl">
						<a href="#popUp"><?= GetMessage('LM_CATALOGS_ANALOGS') ?></a>
				</td>
				<td class="delivery-bl"><span></span></td>
			</tr>
			<? } ?>
            </tbody>
            <tfoot></tfoot>
		</table>
	</div>
</form>
    

<div id="popUp" class="modal-popUp">
	<div class="close-popUp">&times;</div>
    <div class="modal-body">
    	<!--<img src="<?= dirname($templateFile) ?>/images/loader.gif" />-->
    </div>
</div>
<div class="popUp-overlay"></div>

<? } else { ?>
	<p>
		<?= GetMessage('LM_CATALOGS_NO_ITEMS') ?>
	</p>
<? } ?>
</div>
<script>

$(document).ready(function() {

    buildListTo(10000, <?= $arParams['TO_COUNT'] ?>);

    $('.catalog-to-result-table .analogs-bl > a').click(function(e) {
        e.preventDefault();
        $('.modal-popUp .modal-body').html("");
        var t = $(this),
            popUp = $('.modal-popUp .modal-body'),
            data_sect_id = t.closest('.section-part').data('section-id');

            var popUp_wrap = $('#popUp');
            var layout = popUp_wrap.next('.popUp-overlay');

            var firstClick = true;
                $(document).bind('click.myEvent', function(e) {
                    if (!firstClick && $(e.target).closest('#popUp').length == 0 || $(e.target).is('.close-popUp')) {
                        popUp_wrap.fadeOut('100');
                        layout.fadeOut('100');
                        $(document).unbind('click.myEvent');
                    }
                    firstClick = false;
                });

            if (popUp_wrap.is(":visible")) {
                popUp_wrap.fadeOut('100');
                layout.fadeOut('100');
            } else {
                popUp_wrap.fadeIn('100');
                layout.fadeIn('100');
            }

        $.ajax({
            'url': '<?= dirname($templateFile).'/analogs.php' ?>',
            'data': {
                'article': t.attr('data-article'),
                'brand': t.attr('data-brand'),
                'part_id' : t.closest('.section-part').find('input[name*="part_id"]').val(),
                'hash': t.closest('.section-part').find('input[name*="hash"]').val()
             },
            'type': 'post',
            beforeSend: function(){
                popUp.html('<img src="<?= dirname($templateFile) ?>/images/loader.gif" />');
            },
            'success': function(data) {
                if (data != null) {
                     popUp.html(data);
                     popUp.attr('data-section-id', data_sect_id);
                } else {

                }
            }
        });
    });


    $('.input-select-block .select-block').click(function(e) {
        var t = $(this), select_fake = t.find('.options');

        var firstClick = true;
        $(document).bind('click.myEvent', function(e) {
            if (!firstClick && $(e.target).closest('.select-block').length == 0) {
                select_fake.hide();
                $(document).unbind('click.myEvent');
            }
            firstClick = false;
        });

        if (select_fake.is(":visible")) {
            select_fake.hide();
        } else {
            select_fake.show();
        }
    });


    $('.input-select-block .select-block .opt').live('click', function(e) {
        $('.input-select-block .select-block .opt').removeClass('active');
        var t = $(this);
        t.addClass('active');
        t.closest('.input-select-block').find('.input-select-block-inp').val(t.text()).trigger('blur');

    });

    /*
     *
     */
    $('.input-select-block .input-select-block-inp').live('keyup', function(e) {
        var val = $(this).val();
         $(this).val(val.replace(/\D/g, ''));
    });

    /*
     * ???????? ??? ????? ??.
     */
    var delay = (function() {
      var timer = 0;
      return function(callback, ms){
        clearTimeout (timer);
        timer = setTimeout(callback, ms);
      };
    })();

    /*
     * ?????????? ????? ??.
     */
    $('.input-select-block .input-select-block-inp').keyup(function(e){
        delay(function(){
            sort_Date();
            sortTO();
            //sort_Date();
        }, 1000);
    });

    /*
     *
     */
    $('.input-select-block .input-select-block-inp').bind('blur change', function(e){
        sort_Date();
        sortTO();
        //sort_Date();
    });

    /*
     *
     */
    $('.filter-date-delivery').live('change', function() {
        sort_Date();
        sortTO();
        //sort_Date();
    });


    /*
     * ??????????? ??????? ? ???????? ???????.
     */
    $('.action_bl > a').live('click', function(e){
        e.preventDefault();
        var t = $(this),
        tr = t.closest('tr'),
        data_section_id = t.closest(".modal-body").attr('data-section-id'),
        filter_delivery = parseInt($('.filter-date-delivery option:selected').val()) / 24,
        section_part = $('.section-part[data-section-id='+data_section_id+']');

        section_part.find("input[name ^= extra]").remove();

        if (section_part.hasClass('danger')) {
            section_part.removeClass('danger').addClass('success');
        }

        section_part.find(".brand-bl").html('<span>' + tr.find(".article_bl").text() + ' [' + $.trim(tr.find(".brand_bl").text()) + ']</span>');
        section_part.find(".price-bl").text(tr.find(".price_bl").find("nobr").text());
        section_part.find(".delivery-bl").find('span').addClass('label label-orange').text(tr.find(".delivery_bl").find('span').text());

        var delivery_text = parseInt(section_part.find(".delivery-bl").find('span').text());
        var extra = tr.data('extra');
        var sectionId = section_part.data('section-id');

        if (extra) {
            for(prop in extra) {
             section_part.find('.check-bl').append('<input type="hidden" name="extra[' + sectionId +'][' + prop + ']" value="' + extra[prop] +'">');
            }
        }
        section_part.find("input[name ^= part_id]").val(tr.data('part_id'));
        section_part.find("input[name ^= brand_title]").val(tr.data('brand_title'));
        section_part.find("input[name ^= q]").val(tr.data('article'));
        section_part.find("input[name ^= quantity]").val(1);
        section_part.find("input[name ^= supplier_id]").val(tr.data('supplier_id'));

        section_part.find('.check-bl').find('input').removeAttr('disabled').prop('checked', 'checked').trigger('change');
        $('#popUp').hide();
        $('#popUp .modal-body').html("");
        $('#popUp + .popUp-overlay').hide();

        var delivery_item = $.trim(section_part.find(".delivery-bl").find('span').text());

            if(filter_delivery < parseInt(delivery_item.substr(2))){
                section_part.removeClass('danger success').addClass('warning');
            }else{
                section_part.removeClass('danger warning').addClass('success');
            }
    });

    /*
     *
     */
    $(".section-part .check-bl > input").live('change', function() {
        calculate_elem();
    });

    /*
     *
     */
    $('.top-buy-block .text-right button').live('click', function() {
        $(".lm_cat_to_form").submit();
    });

    /*
     * ?????? checkbox ?? ????? ?? ?????? ???????.
     */
    $('.catalog-to-result-table > tbody > tr').click(function(e) {
        if ($(e.target).is(".analogs-bl > a") || $(e.target).is(".check-bl > input[type=checkbox]")) {
            return;
        }
        var checkbox = $(this).find('input[type=checkbox]');
        if (checkbox.is(":checked")) {
            checkbox.prop('checked', false);
        } else {
            if (!checkbox.is(":disabled")) {
                checkbox.prop('checked', true);
            }
        }
        calculate_elem();
    });
});
	
function buildListTo($int, count)
{
	var opt = '<div class="opt" data-value="0"><?= GetMessage('LM_CATALOGS_TEXT_ALL') ?></div>';
	for (var i = 1; i < count; i++) {
		opt += '<div class="opt" data-value="' + (i * $int) + '">' + (i * $int) + '</div>';
	}
	$('.input-select-block .select-block .options').append(opt);
	return;
}

function sortTO()
{
	var mileage = parseInt($('.filter-count-to').val());
	if (isNaN(mileage) || mileage == 0) {
		$('.catalog-to-result-table tr .label-bl .label').removeClass('label-danger').text("<?= GetMessage('LM_CATALOGS_LABEL_TEXT_ADDITIONALLY') ?>");
		return;
	}
	$('.catalog-to-result-table tr').each(function() {
		var period = parseInt($(this).data('r-period'));
		var delta  = parseInt($(this).data('r-delta'));
		
		if(mileage <= delta && mileage != period){
			$(this).find('.label-bl').find('.label').removeClass('label-danger').text("<?= GetMessage('LM_CATALOGS_LABEL_TEXT_ADDITIONALLY') ?>");
			if($(this).hasClass('success')){
				$(this).appendTo('.catalog-to-result-table > thead');
			}
			else if ($(this).hasClass('danger')) {
				$(this).appendTo('.catalog-to-result-table > tfoot');
			}
			else if ($(this).hasClass('warning')) {
				$(this).appendTo('.catalog-to-result-table > tbody');
			}
			return;
		}
		
		if (Math.abs(period - mileage % period) > delta && (mileage % period) > delta) {
			$(this).find('.label-bl').find('.label').removeClass('label-danger').text("<?= GetMessage('LM_CATALOGS_LABEL_TEXT_ADDITIONALLY') ?>");
			if($(this).hasClass('success')){
				$(this).appendTo('.catalog-to-result-table > thead');
			}
			else if ($(this).hasClass('danger')) {
				$(this).appendTo('.catalog-to-result-table > tfoot');
			}
			else if ($(this).hasClass('warning')) {
				$(this).appendTo('.catalog-to-result-table > tbody');
			}
		} else {
			$(this).find('.label-bl').find('.label').addClass('label-danger').text("<?= GetMessage('LM_CATALOGS_LABEL_TEXT_RULES') ?>");
			if($(this).hasClass('success')){
				$(this).prependTo('.catalog-to-result-table > thead');
			}
			else if ($(this).hasClass('danger')) {
				$(this).prependTo('.catalog-to-result-table > tfoot');
			}
			else if ($(this).hasClass('warning')) {
				$(this).prependTo('.catalog-to-result-table > tbody');
			}
		}
	});
}


function sort_Date()
{
	var sel = parseInt($('.filter-date-delivery option:selected').val());
	
	$('.catalog-to-result-table tr').each(function() {
		var self = $(this);
		var price = self.find('.price-bl').text();
		var date_delivery = $.trim(self.find('.delivery-bl').find('span').text());
		
		if(self.find('.delivery-bl').find('span').text() != '' && parseInt(self.find('.delivery-bl').find('span').text()) != 0){
			date_delivery = parseInt(date_delivery.substr(2)) * 24;
		}else{
			date_delivery = 0;
		}
		if(isNaN(sel)){
			if(price && date_delivery){
				self.removeClass('danger warning').addClass('success').prependTo('.catalog-to-result-table > thead');
			}
		}
		if (price) {
			if (date_delivery) {
				if (date_delivery > sel) {
					self.removeClass('success');
					self.addClass('warning');
					self.prependTo('.catalog-to-result-table > tbody');
				} else {
					self.removeClass('warning danger');
					self.addClass('success');
					self.prependTo('.catalog-to-result-table > thead');
				}
			} else { 
				// ? ???????
				self.prependTo('.catalog-to-result-table > thead');
			}
		} else {
			if (!date_delivery) {
				self.appendTo('.catalog-to-result-table > tfoot');
			}
		}
	});	
}

function substitutionData(element, data)
{
	element.find("input[name ^= q]").val(data['article']);
	element.find("input[name ^= supplier_id]").val(data['supplier_id']);
	element.find("input[name ^= brand_title]").val(data['brand_title']);
	element.find("input[name ^= part_id]").val(data['id']);	
}

function evaluation_parts()
{
	var counter = 0;
	var count_section_tr = $('tr.section-part').length;
	var line_wrap = parseInt($('.percentage-filling').width());
	var line = 0;
	var	part = (line_wrap/count_section_tr);
	var for_text = (100/count_section_tr);

	$('.section-part').each(function() {
		var $that     = $(this);
		var sectionID = $that.data('section-id');

		$.ajax({
			'url': '<?= dirname($templateFile).'/prices.php' ?>',
			'data': {'code': '<?= $arParams['CATALOG'] ?>', 'section_id': sectionID, 'return' : 'one'},
			'type': 'post',
			'dataType': 'json',
			'success': function(response) {
				$that.find('input[type=checkbox]').prop('checked', false);
				// ??????? ? ????? ??? ?????? ????????.
				$that.find('.analogs-bl > a').attr('data-article', response['catalog-article']);
				$that.find('.analogs-bl > a').attr('data-brand', response['catalog-brand']);

				if (response['article'] != null) {
					substitutionData($that, response);
					$that.removeClass('danger');

					$that.find('.brand-bl').prop('title', response['title']);
					$that.find('.brand-bl span').html(response['article'] + ' [' + response['brand_title'] + ']');
					$that.find('.price-bl').html(response['price']);
					if (response['delivery_time'] != '' && parseInt(response['delivery_time']) != 0){
						//$that.addClass('warning');
						$that.find('.delivery-bl').find('span').addClass('label label-orange').html(response['delivery_time']);
					} else {
						//$that.removeClass('warning');
						$that.find('.delivery-bl').find('span').addClass('label label-orange').html(response['delivery_time']);
					}
					$that.find('input[type=checkbox]').prop('checked', true);
					$that.find('input[type=checkbox]').prop('disabled', false);
					$that.addClass('success');
					$that.prependTo('.catalog-to-result-table > thead');
					$that.find('input[type=checkbox]').trigger('change');
				} else {
					$that.find('.brand-bl span').html('<?= GetMessage('LM_CATALOGS_NO_ITEMS') ?>');
				}
			}
		}).done(function(){
			counter++;
			if(counter == count_section_tr){
				$('.filling-line').width(part*counter-2)
				setTimeout(function(){$('.percentage-filling').hide();},400);
			}else{
				$('.filling-line').width(part*counter);
			};
			$('.percentage-filling .text .percentage').text(parseInt(for_text*counter));
		}).fail(function( jqXHR, textStatus ) {
		  $that.find('.brand-bl span').html(textStatus);
		});
	});
}

function calculate_elem()
{
	var price = 0;
	var html = '';
	var date_delivery = [];
	$(".section-part .check-bl > input").each(function() {
	   if ($(this).is(":checked")) {
			date_d = $(this).closest('.section-part').find('.delivery-bl').find('span').text();
			if (isNaN(parseInt(($.trim(date_d)).substr(2)))) {
				date_delivery[date_delivery.length] = 0;
			} else {
				date_delivery[date_delivery.length] = parseInt(($.trim(date_d)).substr(2));
			}
			price += parseFloat($(this).closest('tr').find('.price-bl').text().replace(/\s+/g, ''));
		}
   });
	if (price != 0) {
		$(".catalog-to-result-table + .text-right").remove();
		$('.top-buy-block .text-right').remove();
		html = '<div class="text-right">' +
				'<p class="offset-b-10"><span class="bold size14"><?= GetMessage('LM_CATALOGS_TOTAL_TEXT') ?> </span>' +
				'<span class="text18 red">' + price.toFixed(2) + ' <?= GetMessage('LM_CATALOGS_CURRENCY') ?></span></p>' + 
				'<p class="offset-b-10"><?= GetMessage('LM_CATALOGS_DELIVERY_TEXT_BUY_BLOCK') ?> ' +
				'<span class="bold"><?= GetMessage('LM_CATALOGS_FROM') ?> ' +  Math.max.apply(0, date_delivery) + ' <?= GetMessage('LM_CATALOGS_DAY') ?> </span></p>' +
				'<button type="submit" class="btn btn-success btn-lg text-uppercase"><?= GetMessage('LM_CATALOGS_BUY_BUTTON_TEXT') ?></button>' +
				'</div>';	
		$(".catalog-to-result-table").after(html);
		$(".catalog-to-result-table + .text-right").clone().appendTo($(".top-buy-block"));
	} else {
		$(".catalog-to-result-table + .text-right").remove();
		$('.top-buy-block .text-right').remove();
	} 
}
</script>
