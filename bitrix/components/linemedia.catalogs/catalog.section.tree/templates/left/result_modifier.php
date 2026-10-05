<?php

if (!empty($arResult['TREE'])) {
	if (!$arResult['CURRENT']) {
		return;
	}
	
	// ???? ?? ????? ?? ??????? ??????????.
	$path = $arResult['PARENTS'];
	
	$root = &$arResult['TREE'];
	while (!empty($path)) {
		$item = array_shift($path);
		
		foreach ($root as &$child) {
			if ($child['id'] == $item['id']) {
				$child['selected'] = true;
				$root = &$child['children'];
				break;
			}
		}
	}
}

?>