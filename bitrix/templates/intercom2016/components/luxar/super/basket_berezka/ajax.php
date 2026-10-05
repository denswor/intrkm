<?
define("NO_KEEP_STATISTIC", true);
define("NOT_CHECK_PERMISSIONS", true);
set_time_limit(0);
define("BX_BUFFER_USED", true);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Sale;

while (ob_get_level()) {
    ob_end_flush();
}
CModule::IncludeModule("iblock");
CModule::IncludeModule("catalog");

if (check_bitrix_sessid() && $_POST['action']) {

    if ($_POST['action'] == 'updateCart') {

        $products = $_POST['products'];

        \Bitrix\Main\Loader::includeModule('luxar.berezka');

        $current = \Luxar\Berezka\Basket::get();

        foreach ($products as &$product) {
            unset($product['PRODUCT']);
        }

        $current['BASKET'] = $products;
        \Luxar\Berezka\Basket::update($current);

        echo json_encode(['status' => 'ok']);
        die();
    }
    elseif ($_POST['action'] == 'delete') {

        $id = (int)$_POST['id'];

        if ($id < 1) {
            echo json_encode(['status' => 'error']);
            die();
        }

        \Bitrix\Main\Loader::includeModule('luxar.berezka');
        \Bitrix\Main\Loader::includeModule('sale');

        $current = \Luxar\Berezka\Basket::get();

        unset($current['BASKET'][$id]);

        \Luxar\Berezka\Basket::update($current);

        $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
        $basket->getItemById($id)->delete();
        $basket->save();

        echo json_encode(['status' => 'ok']);
        die();
    }
    elseif ($_POST['action'] == 'doOrder') {

        $products = $_POST['products'];

        \Bitrix\Main\Loader::includeModule('luxar.berezka');

        $current = \Luxar\Berezka\Basket::get();

        foreach ($products as &$product) {
            unset($product['PRODUCT']);
        }

        $current['BASKET'] = $products;
        \Luxar\Berezka\Basket::update($current);

        $data = [
            'seller' => 'intercom',
            'artlist' => [

            ]
        ];

        foreach ($current['BASKET'] as $k => &$item) {

            $arElement = CIBlockElement::GetList(
                [],
                ['ID' => $item['PRODUCT_ID'], 'ACTIVE' => 'Y'],
                false, false,
                ['ID', 'PROPERTY_ID']
            )->GetNext();
            if (!$arElement || $item['IS_DEL'] == 'Y') {
                unset($current['BASKET'][$k]);
                continue;
            }

            $data['artlist'][] = [
                'art' => $arElement['PROPERTY_ID_VALUE'],
                'cnt' => $item['QUANTITY'],
                'price' => $item['PRICE'],
            ];
        }


        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://ectru.ru/data/eatcart");
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Accept: application/json',
            'Content-Type: application/json'
        ));

        $result = curl_exec($ch);

        $json = json_decode($result, true);

        curl_close($ch);

        if (isset($json['error'])) {
            echo json_encode(['status' => 'error', 'msg' => $json['error']]);
            die();
        }

        echo json_encode(['status' => 'ok', 'result' => $json]);
        die();
    }

}