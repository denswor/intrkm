<?
include(dirname(__FILE__) . '/vin_frm.php');

include(dirname(__FILE__) . '/quicksearch.php');
?>

<table class="lm-auto-catalog-original modifications">
	<thead>
		<tr>
			<th><?=GetMessage('LM_AUTO_ORIG_GROUP_TYPE')?></th>
		</tr>
	</thead>
	<tbody>
        <?foreach($arResult['MODIFICATIONS'] AS $modification){
            $url = $arParams['SEF_FOLDER'] . $arResult['BRAND'] . '/' . intval($arResult['MODEL']['ID_mod']) . '/' . $modification['ID_typ'] . '/';	       
        ?>
	    <tr onclick="javascript:document.location.href='<?=$url?>'">
	        <td>
	        	<a href="<?=$url?>"><?=htmlspecialchars($modification['NameTyp'])?></a>	        
	        </td>
	    </tr>
	    <?}?>
	</tbody>
</table>


<script>
	<?if($_GET['engine_code']){?>
		$(document).ready(function(){
			$('#quick_search').val(<?=json_encode($_GET['engine_code'])?>).trigger('keyup');
			<?if($_GET['body_code']){?>
				$('#quick_search').val($('#quick_search').val() + ' ' + <?=json_encode($_GET['body_code'])?>).trigger('keyup');
			<?}?>
		})
	<?}?>
</script>