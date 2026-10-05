$(document).ready(function(e) {
	intercom.init();
	/*if (isAdmin) {
		intercom.initPhoneMask2($('input[type="tel"]'));
		intercom.initPhoneMask2($('input[name="REGISTER[PHONE_NUMBER]"]'));
	}
	else {*/
		intercom.initPhoneMask($('input[type="tel"]'));
		intercom.initPhoneMask($('input[name="REGISTER[PHONE_NUMBER]"]'));
	//}

});
var is_mobile = false;
var intercom =  {
	
	init: function() {
		"use strict";
		$('#scroll_top').click(function(){
		
			$('body, html').animate( { scrollTop: $('#top').offset().top }, 200 );
			return false;
		});
		
		this.initMenu();
	},
	
	correctHeight: function()
	{
		"use strict";
		
		$('#page-wrapper').css('min-height', 
			$(window).outerHeight(true) 
			- $('#panel').outerHeight(true) 
			- $('#footer-container').outerHeight(true) 
			- 140
		);
		console.log($(window).width())
		if ($(window).width() < 1024) {
			is_mobile = true;
		}
	},
	
	initMenu: function() {
		"use strict";
		
		$('#showHideSidebar, #sidebar .close_btn').click(function(){
			$('#sidebar').toggleClass('active');
			return false;
		});
	},
	
	errorPhones: 0,
	initPhoneMask: function(obj) {
		if($(window).width() < 1024) {
			// $(obj).inputmask('+7 (999) 999-99-99', {placeholder: "+7 (___) ___-__-__"});

			//исключаем 7-8 в поле ввода первого символа
			$(obj).inputmask({
				mask: '+7 (*{1}99) 999-99-99',
				placeholder: "+7 (___) ___-__-__",
				definitions: {
					'*': {
						validator: "[0-6,9]"
					}
				}
			});

			// $(obj).mask("+7 (999) 999-9999", {placeholder: "+7 (___) ___-____"});
			// $('input[name="REGISTER[PERSONAL_PHONE]"]').mask("+7 (999) 999-9999", {placeholder: "+7 (___) ___-____"});
			// $('input[name="ORDER_PROP_70"]').mask("+7 (999) 999-9999", {placeholder: "+7 (___) ___-____"});
			// $('input[name="ORDER_PROP_85"]').mask("+7 (999) 999-9999", {placeholder: "+7 (___) ___-____"});
			// $('input[type="tel"]').mask("+7 (999) 999-9999", {placeholder: "+7 (___) ___-____"});
		}
        /* перенес проверку мобильного устройства, что бы не вызвать маску телефона для устройств меньше 1024 px*/
		if ($(window).width() < 1024) return false;

		"use strict";

		if (!is_mobile) {
			// $(obj).inputmask('+7 (999) 999-99-99', {placeholder: "+7 (___) ___-__-__", androidHack: "rtfm"});

			//исключаем 7-8 в поле ввода первого символа
			$(obj).inputmask({
				mask: '+7 (*{1}99) 999-99-99',
				placeholder: "+7 (___) ___-__-__",
				androidHack: "rtfm",
				definitions: {
					'*': {
						validator: "[0-6,9]"
					}
				}
			});

          $(obj).on('focus', function () {
            intercom.errorPhones = 0;
            if ($(obj).hasClass('input-error')) {
              $(obj).removeClass('input-error');
            }
          });

			$(obj).bind('blur', function () {

				var value = $(this).val();
				var validate_phone_mask = '^[+][0-9] [(][0-9]{3}[)] [0-9]{3}[-][0-9]{2}[-][0-9]{2}$';
				var reg = new RegExp(validate_phone_mask);

				if (!reg.test(value)) {
					$(obj).addClass('input-error');
					intercom.errorPhones++;
				}
				else {
                  intercom.errorPhones = 0;
                  $(obj).removeClass('input-error');
				}
				/*else if ($(obj).hasClass('input-error')) {
					$(obj).removeClass('input-error');
					intercom.errorPhones++;
				}*/
			});
		}
	},

	initPhoneMask2: function (obj) {
		$.mask.definitions['~']='[78]';
		$(obj).mask("+~ (999) 999-99-99");
		$(obj).setCursorPosition(3);
	},
	
	checkPhones: function(form) {
		
		if (form !== undefined)
		{
			if ($(form).has('.input-error').length > 0)
			{
				alert('Укажите телефон в правильном формате');
				return false;
			}
		}
		else if (intercom.errorPhones > 0)
		{
			alert('Укажите телефон в правильном формате');
			return false;
		}
		
		return true;
	}
}

if (window.intercom === undefined)
	window.intercom = intercom;

function checkPrivancy(obj, id)
{
	if ($(obj).is(':checked'))
		$('#'+ id).show();
	else
		$('#'+ id).hide();
}

$.fn.setCursorPosition = function(pos) {
	if ($(this).get(0).setSelectionRange) {
		$(this).get(0).setSelectionRange(pos, pos);
	} else if ($(this).get(0).createTextRange) {
		var range = $(this).get(0).createTextRange();
		range.collapse(true);
		range.moveEnd('character', pos);
		range.moveStart('character', pos);
		range.select();
	}
};