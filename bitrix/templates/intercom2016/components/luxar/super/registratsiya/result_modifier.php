<?
$arResult['ERROR'] = [];

if (isset($_POST['action']) && $_POST['action'] == 'do') {
	if (isset($_POST['type'])) {

		if($_POST['type'] == 'ur') {
			LocalRedirect('/registratsiya/ur/');
			die();
		}
		elseif($_POST['type'] == 'fiz') {
			LocalRedirect('/registratsiya/fiz/');
			die();
		}

	}
	else {
		$arResult['ERROR'][] = 'Выберите один из вариантов';
	}
}