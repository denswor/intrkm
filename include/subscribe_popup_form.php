<div id="subscribe_poup_form">
	 <?$APPLICATION->IncludeComponent(
	"bitrix:subscribe.form",
	"popup",
	Array(
		"CACHE_TIME" => "3600",
		"CACHE_TYPE" => "A",
		"PAGE" => "#SITE_DIR#subscribe/",
		"SHOW_HIDDEN" => "N",
		"USE_PERSONALIZATION" => "Y"
	)
);?>
</div>
<script>
function openPopupSubscribeForm()
{
	var type = 'Подписаться на новости';
	$('#subscribe_poup_form .title').html(type);
	
	var buyPopup = BX.PopupWindowManager.create("ByPopup", null, {
		autoHide: true,
		offsetLeft: 0,
		offsetTop: 0,
		overlay : true,
		draggable: {restrict:true},
		closeByEsc: true,
		closeIcon: {},
		content: BX("subscribe_poup_form")
	});

	buyPopup.show();
	
	return false;
}
</script>
<style>
#subscribe_poup_form {
	display:none;
}
</style>