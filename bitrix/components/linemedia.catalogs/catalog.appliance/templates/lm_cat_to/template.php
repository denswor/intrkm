<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>

<?	// ??????????? ???? ????????????.
	switch ($arResult['CONFIG']['type']) {
		case 'lm_cars_dictionary':
			include($_SERVER['DOCUMENT_ROOT'].dirname($this->getFile()).'/views/tecdoc.php');
			break;
		case 'self_fields':
			include($_SERVER['DOCUMENT_ROOT'].dirname($this->getFile()).'/views/catalog.php');
			break;
	}
?>