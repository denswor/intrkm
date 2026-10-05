<?
\Bitrix\Main\Loader::includeModule('iblock');
\Bitrix\Main\Loader::includeModule('catalog');

if (check_bitrix_sessid() && isset($_REQUEST['action'])) {

	if($_REQUEST['action'] == 'delete') {

		$id = (int)$_REQUEST['id'];
		if ($id > 0)
			ucenka::delete($id);

		LocalRedirect('/catalog/utsenennye-tovary/order/');
		die();
	}
	elseif($_REQUEST['action'] == 'update') {

		if (count($_REQUEST['items']) > 0) {
			$data = [];

			foreach ($_REQUEST['items'] as $ID) {

				if ($_REQUEST['QUANTITY_'.$ID] > 0) {
					$data[$ID] = (int)$_REQUEST['QUANTITY_'.$ID];
				}

			}

			ucenka::update($data);
		}
		else {
			ucenka::clear();
		}

		LocalRedirect('/catalog/utsenennye-tovary/order/');
		die();
	}
}

$arResult['ITEMS'] = [];
$arResult['SUM'] = 0;

$cart = ucenka::getCart();


foreach ($cart as $ID => $count) {

	$arItem = CIBlockElement::GetList(
		[],
		[
			'ID' => $ID,
			'ACTIVE' => 'Y',
		],
		false, false,
		['ID', 'NAME', 'DETAIL_PICTURE', 'DETAIL_PAGE_URL', 'PROPERTY_MESTO_KHRANENIYA']
	)->GetNext();
	if (!$arItem)
		continue;

	if (!empty($arItem['DETAIL_PICTURE'])) {
		$arItem['PREVIEW_PICTURE'] = CFile::ResizeImageGet(
			$arItem['DETAIL_PICTURE'],
			['width' => 160, 'height' => 160]
		);
	}

	$prc = CPrice::GetList(
		array(),
		array(
			'PRODUCT_ID' => $arItem['ID'],
			'CATALOG_GROUP_ID' => 3,
		)
	)->Fetch();
	$arPrice = CCatalogProduct::GetOptimalPrice(
		$arItem['ID'],
		1, array(2), 'N',
		array($prc),
		SITE_ID
	);

	$arItem['PRICE'] = $arPrice['DISCOUNT_PRICE'];
	$arItem['SUM'] = $arPrice['DISCOUNT_PRICE'] * $count;
	$arItem['COUNT'] = $count;

	$arResult['SUM']+= $arItem['SUM'];

	$arResult['ITEMS'][] = $arItem;
}