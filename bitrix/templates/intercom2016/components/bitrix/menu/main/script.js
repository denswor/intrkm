$(document).ready(function(e) {
	$('li.main-menu-item')
		.bind('mouseenter', function(){
			
			if ($(this).has('.top-menu-sections').length == 0)
				return ;
			
			var $sections = $(this).find('.top-menu-sections');
			$sections.show();
			
			var maxHeight = 0;
			var uls = $sections.find('ul li ul');
			$.each($(uls), function(ind, val) {
				var $li = $(this).find('li')
				
				if ($li.length > maxHeight)
					maxHeight = $li.length;
			});
			if (maxHeight > 0)
			{
				if (maxHeight == 6)
					maxHeight++;
				
				var h = maxHeight * 14;
					
				$sections.find('ul li ul').height(h);
			}
			
			$('#top_menu_container_bcg').height($sections.outerHeight(true));
			$('#top_menu_container_bcg').show();			
		})
		.bind('mouseleave', function(){
			$(this).find('.top-menu-sections').hide();
			$('#top_menu_container_bcg').hide();
		});
});