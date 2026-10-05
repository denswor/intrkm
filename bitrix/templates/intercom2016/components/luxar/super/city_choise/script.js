var cityChoiser = {
	
	cityChoisWindow: null,
	
	init: function() {
		$('#city_choiser .current_city a').click(function(){
			
			cityChoiser.openCityList();
			
			return false;
		});
	},
	
	openCityList: function() {
		
		var wait = BX.showWait('city_choiser');
		
		$.ajax({
			url: window.location,
			type: 'POST',
			dataType: 'json',
			data: {
				cityChoiserAction: 'getCityList',
				sessid: BX.bitrix_sessid()
			},
			success: function(data){
				
				BX.closeWait('city_choiser',wait);
				
				if (data.status == 'error')
				{
					alert(data.msg);
					return false;
				}
				else if (data.status == 'ok')
				{
					var html = '<div class="popup-form"><div class="popup-form-container">';
					html+= '<h2 class="title">Выберите Ваш город</h2>';
					html+= '<div class="form-text cityChoiser-city-list" id="cityChoisWindow">';
					
					$.each(data.data, function(i, dt){
						html+= '<ul>';
						$.each(dt, function(n, arCity) {
							
							var cityID = arCity.ID;
							
							html+= '<li>';
							
							if (cityID == data.current_city)
								html+= '<span class="current_city">'+ arCity.NAME +'</span>';
							else
								html+= '<a href="#" data-id="'+ cityID +'">'+ arCity.NAME +'</a>';
							
							html+= '</li>';
						});
						html+= '</ul>';
					});
				
					html+= '<div class="clearfix"></div></div></div>';
					
					cityChoiser.cityChoisWindow = BX.PopupWindowManager.create("cityChoisWindow", null, {
						autoHide: true,
						offsetLeft: 0,
						offsetTop: 0,
						overlay : true,
						draggable: {restrict:true},
						closeByEsc: true,
						closeIcon: {},
						content: html
					});
				
					cityChoiser.cityChoisWindow.show();
					
					$('.cityChoiser-city-list li a').click(function(){
						cityChoiser.setCurrentCity($(this).attr('data-id'));
						return false;
					});
				}
			}
		});
	},
	
	setCurrentCity: function(id){
		var wait = BX.showWait('cityChoisWindow');
		
		$.ajax({
			url: window.location,
			type: 'POST',
			dataType: 'json',
			data: {
				cityChoiserAction: 'setCurrentCity',
				id: id,
				sessid: BX.bitrix_sessid()
			},
			success: function(data){
				
				if (data.status == 'error')
				{
					BX.closeWait('cityChoisWindow',wait);
					alert(data.msg);
					return false;
				}
				else if (data.status == 'ok')
				{
					window.location = window.location;
				}
			}
		});
		
		return false;
	}
	
}

$(document).ready(function(e) {
	cityChoiser.init();
});
function array_chunk( input, size ) {
	for(var x, i = 0, c = -1, l = input.length, n = []; i < l; i++){
		(x = i % size) ? n[c][x] = input[i] : n[++c] = [input[i]];
	}
	return n;
}