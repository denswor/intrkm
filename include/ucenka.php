<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");


if (check_bitrix_sessid() && isset($_POST['action'])) {

	if ($_POST['action'] == 'add') {

		$id = (int)$_POST['id'];

		if ($id < 1) {
			echo json_encode([
				'status' => 'error',
				'msg' => 'Ошибка добавления в корзину',
			]);
			die();
		}


		ucenka::add($id);

		/*
		$fields = ['PRODUCT_ID' => $id,'QUANTITY' => 1];
		$result = Bitrix\Catalog\Product\Basket::addProduct($fields);

		if (!$result->isSuccess()) {
		    var_dump($result->getErrorMessages());
		}
		*/
		echo json_encode([
			'status' => 'ok',
			'cart' => ucenka::getData(),
		]);
		die();
	}

}
?>
