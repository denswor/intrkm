<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
// условие сессии не должно быть внутри кешируемого компонента

if(is_array($_SESSION['LM_AUTO_APPLIANCE']) && count($_SESSION['LM_AUTO_APPLIANCE']) > 0) { 
?>
<script>
	$(document).ready(function() {
		evaluation_parts();
	});
</script>
<? 
}

