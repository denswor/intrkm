<?php

foreach ($arResult['AJAXPARAMS'] as $key => $param) {
	if (strpos($key, '~') === 0 || strpos($key, 'CACHE') === 0) {
		unset($arResult['AJAXPARAMS'][$key]);
	}
}

unset($arResult['AJAXPARAMS']['HEADER']);
unset($arResult['AJAXPARAMS']['SUBHEADER']);
unset($arResult['AJAXPARAMS']['UNIQID']);
unset($arResult['AJAXPARAMS']['AJAX']);