<?php
use Bitrix\Main;
use Bitrix\Sale;

if ((getenv('DDEV_SITENAME') !== 'interkom' && getenv('DDEV_PROJECT') !== 'interkom')
    || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(404);
    exit;
}
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_CHECK', true);
define('DisableEventsCheck', true);
define('PUBLIC_AJAX_MODE', true);
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
$APPLICATION->RestartBuffer();
require_once __DIR__.'/phone.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}
function checked($result) {
    if ($result instanceof Main\Result && !$result->isSuccess()) {
        throw new RuntimeException('sale');
    }
    return $result;
}
function field($name, $limit, $optional = false) {
    $value = $_POST[$name] ?? '';
    if (!is_string($value) || (!$optional && trim($value) === '') || mb_strlen($value) > $limit
        || preg_match('/[<>\x00]/', $value)) {
        throw new InvalidArgumentException();
    }
    return trim($value);
}
if (!check_bitrix_sessid()) respond(['error'=>'session'],403);
// The client can detect a stale tab, but never chooses the order owner.
$customer = $USER->IsAuthorized() ? (int)$USER->GetID() : 0;
if (($_POST['customer'] ?? null) !== (string)$customer) respond(['error'=>'account'],409);
$state = $_SESSION['ik_sale'] ?? ['version'=>0];
if ((string)$state['version'] !== ($_POST['version'] ?? null)) respond(['error'=>'changed'],409);
$db = Main\Application::getConnection();
$transaction = false;
$stage = 'init';
try {
    if (!Main\Loader::includeModule('sale')) throw new RuntimeException();
    Sale\Notify::setNotifyDisable(true);
    // Suppress legacy mail, SMS bridges and marketing hooks for this request only.
    $events = Main\EventManager::getInstance();
    foreach (['main'=>['OnBeforeEventAdd'], 'sale'=>['OnBasketOrder','OnOrderSave','OnSaleStatusOrder']] as $module=>$names) {
        foreach ($names as $name) {
            foreach ($events->findEventHandlers($module,$name) as $key=>$handler) {
                if (in_array($handler['TO_MODULE_ID'] ?? '', ['seo','rarus.sms4b'], true)) {
                    $events->removeEventHandler($module,$name,$key);
                }
            }
        }
    }
    AddEventHandler('main','OnBeforeEventAdd',static function(){return false;},1);
    $orderMode = field('action',10) === 'order';
    if (!$orderMode && $_POST['action'] !== 'cart') throw new InvalidArgumentException();
    $rows = json_decode(field('rows',10000),true);
    if (!is_array($rows) || ($orderMode && !$rows)) throw new InvalidArgumentException();
    if (strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]) === 'new.interkom.ddev.site') {
        require_once $_SERVER['DOCUMENT_ROOT'].'/local/templates/interkom/catalog.php';
        $ikIds = \Interkom\allowedCart(array_keys($rows));
    }
    $products = array_column(require $_SERVER['DOCUMENT_ROOT'].'/local/templates/ik_preview/products.php',null,'id');
    $total = 0;
    foreach ($rows as $id=>$qty) {
        if (!isset($products[$id]) || !is_int($qty) || $qty < 1 || $qty > 999) throw new InvalidArgumentException();
        $total += $products[$id]['price'] * $qty;
    }
    $hasClearance=(bool)array_filter($products,static fn($p)=>!empty($p['clearance']) && isset($rows[$p['id']]));
    if($orderMode && $hasClearance && (($_POST['shipping']??'')!=='pickup' || ($_POST['clearanceAck']??'')!=='on')) {
        $stage='clearance';throw new InvalidArgumentException();
    }
    $stage = 'basket';
    $db->startTransaction();
    $transaction = true;
    if (empty($state['fuser'])) {
        if ($orderMode) throw new InvalidArgumentException();
        $now = new Main\Type\DateTime();
        $state['fuser'] = checked(Sale\Internals\FuserTable::add([
            'DATE_INSERT'=>$now,'DATE_UPDATE'=>$now,'CODE'=>bin2hex(random_bytes(16))
        ]))->getId();
    }
    $basket = Sale\Basket::loadItemsForFUser($state['fuser'],'lm');
    $existing = [];
    foreach ($basket as $item) {
        $id = $item->getProductId();
        $existing[$id] = $item;
        if (!$orderMode && !isset($rows[$id])) checked($item->delete());
    }
    if ($orderMode && count($existing)!==count($rows)) throw new InvalidArgumentException();
    foreach ($rows as $id=>$qty) {
        $p = $products[$id];
        $item = $existing[$id] ?? null;
        if ($orderMode && $item && !empty($p['clearance'])) checked($item->getPropertyCollection()->setProperty([
            ['NAME'=>'Уценка: оговорённая особенность','CODE'=>'CLEARANCE_CONDITION','VALUE'=>mb_substr($p['defect'],0,240),'SORT'=>100],
            ['NAME'=>'Получение и оплата только в магазине','CODE'=>'STORE_ONLY','VALUE'=>'Y','SORT'=>110],
        ]));
        if ($orderMode) {
            if (!$item || $item->getQuantity() != $qty || $item->getPrice() != $p['price']) throw new InvalidArgumentException();
            continue;
        }
        if (!$item) $item = $basket->createItem('catalog',$id);
        if (!empty($p['clearance'])) checked($item->getPropertyCollection()->setProperty([
            ['NAME'=>'Уценка: оговорённая особенность','CODE'=>'CLEARANCE_CONDITION','VALUE'=>mb_substr($p['defect'],0,240),'SORT'=>100],
            ['NAME'=>'Получение и оплата только в магазине','CODE'=>'STORE_ONLY','VALUE'=>'Y','SORT'=>110],
        ]));
        checked($item->setFields([
            'LID'=>'lm','NAME'=>$p['name'],'QUANTITY'=>$qty,'CURRENCY'=>'RUB',
            'CUSTOM_PRICE'=>'Y','PRICE'=>$p['price'],'BASE_PRICE'=>$p['price'],
            'CAN_BUY'=>'Y','DELAY'=>'N','PRODUCT_PROVIDER_CLASS'=>''
        ]));
    }
    $response = [];
    if (!$orderMode) {
        checked($basket->save());
    } else {
        $stage = 'fields';
        $courier = field('shipping',10) === 'courier';
        $cash = field('payment',10) === 'cash';
        $email = field('email',150);
        $phone = ikPhone(field('phone',40));
        if (!in_array($_POST['shipping'],['courier','pickup'],true)
            || !$cash
            || field('consent',5)!=='on' || !filter_var($email,FILTER_VALIDATE_EMAIL)
            || !$phone) throw new InvalidArgumentException();
        $destination = field('city',60).', '.field($courier?'address':'shop',200);
        $delivery = $courier ? 350 : 0;
        $total += $delivery;
        if (abs($total - (float)field('total',20)) > 0.001) throw new InvalidArgumentException();
        $stage = 'order';
        $user = $customer ?: (int)Main\Config\Option::get('sale','anonymous_user_id',0);
        if (!$user) throw new RuntimeException();
        $order = Sale\Order::create('lm',$user,'RUB');
        checked($order->setPersonTypeId(3));
        checked($order->setBasket($basket));
        $clearanceComment='';
        if($hasClearance)foreach($rows as $id=>$qty)if(!empty($products[$id]['clearance']))$clearanceComment.="\nУценка #".$id.': '.$products[$id]['defect'];
        $receivingComment=$hasClearance
            ? 'Самовывоз. Выбранный магазин — только пожелание покупателя: '.$destination.'. Фактическое место получения уценённого товара требует подтверждения.'
            : ($courier?'Курьер':'Самовывоз').' — '.$destination;
        checked($order->setFields(['COMMENTS'=>'[DDEV] Тестовый заказ. Не обрабатывать. '.$receivingComment.$clearanceComment,
            'USER_DESCRIPTION'=>field('comment',500,true)]));
        $stage = 'shipment';
        $shipment = $order->getShipmentCollection()->createItem(Sale\Delivery\Services\Manager::getObjectById($courier?8:5));
        foreach ($basket as $item) {
            checked($shipment->getShipmentItemCollection()->createItem($item)->setQuantity($item->getQuantity()));
        }
        checked($shipment->setBasePriceDelivery($delivery,true));
        checked($shipment->setFields(["CUSTOM_PRICE_DELIVERY"=>"Y","PRICE_DELIVERY"=>$delivery]));
        foreach (['FIO'=>field('buyer',100),'EMAIL'=>$email,'PHONE'=>$phone,'ADDRESS'=>$destination] as $code=>$value) {
            if ($code === 'ADDRESS' && !$courier) continue;
            $stage = $code;
            $prop = $order->getPropertyCollection()->getItemByOrderPropertyCode($code);
            if (!$prop) throw new RuntimeException();
            checked($prop->setValue($value));
        }
        $stage = 'payment';
        $payment = $order->getPaymentCollection()->createItem(Sale\PaySystem\Manager::getObjectById(1));
        checked($payment->setFields(['SUM'=>$total,'CURRENCY'=>'RUB','PAID'=>'N']));
        checked($order->doFinalAction(true));
        $stage = 'save';
        if (abs($order->getPrice()-$total)>0.001) throw new RuntimeException();
        checked($order->save());
        if (!$payment->getId() || !$order->getId() || $order->isPaid() || abs($order->getPrice()-$total)>0.001) throw new RuntimeException();
        $response = ['id'=>$order->getId(),'total'=>$order->getPrice()];
        unset($state['fuser']);
    }
    $db->commitTransaction();
    $transaction = false;
    $state['version']++;
    $_SESSION['ik_sale'] = $state;
    respond($response+['version'=>$state['version']]);
} catch (Throwable $e) {
    if ($transaction) $db->rollbackTransaction();
    respond(['error'=>$stage],422);
}
