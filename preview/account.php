<?php
use Bitrix\Main;
use Bitrix\Sale;

if (!defined('IK_ACCOUNT_REQUEST')) {
    http_response_code(404);
    exit;
}
$uid = (int)$USER->GetID();
if (!$USER->IsAuthorized() || !$uid || $uid === (int)Main\Config\Option::get('sale','anonymous_user_id',0)
    || ($_POST['customer'] ?? '') !== (string)$uid) {
    authReply('Войдите в свой аккаунт и обновите страницу.');
}
if ($action === 'orders') {
    if (!Main\Loader::includeModule('sale')) authReply('История временно недоступна.');
    $filter = ['=USER_ID'=>$uid,'=LID'=>'lm'];
    $before = (int)($_POST['before'] ?? 0);
    if ($before > 0) $filter['<ID'] = $before;
    $result = Sale\Internals\OrderTable::getList([
        'filter'=>$filter,'order'=>['ID'=>'DESC'],'limit'=>11,
        'select'=>['ID','ACCOUNT_NUMBER','DATE_INSERT','STATUS_ID','CANCELED','PAYED','PRICE','CURRENCY','PRICE_DELIVERY','DELIVERY_ID']
    ]);
    $statuses = Sale\OrderStatus::getAllStatusesNames('ru');
    $orders = [];
    $more = false;
    while ($row = $result->fetch()) {
        if (count($orders) === 10) { $more = true; break; }
        $id = (int)$row['ID'];
        $orders[$id] = [
            'id'=>$id, 'number'=>(string)($row['ACCOUNT_NUMBER'] ?: $id),
            'date'=>$row['DATE_INSERT']->format('d.m.Y'),
            'statusId'=>$row['STATUS_ID'], 'canceled'=>$row['CANCELED']==='Y',
            'deliveryId'=>(int)$row['DELIVERY_ID'],
            'status'=>$row['CANCELED']==='Y' ? 'Отменён' : ($statuses[$row['STATUS_ID']] ?? $row['STATUS_ID']),
            'paid'=>$row['PAYED']==='Y','total'=>(float)$row['PRICE'],'currency'=>$row['CURRENCY'],
            'delivery'=>(float)$row['PRICE_DELIVERY'],
            'method'=>[5=>'Самовывоз',8=>'Курьерская доставка'][(int)$row['DELIVERY_ID']] ?? 'Получение',
            'lines'=>[]
        ];
    }
    if ($orders) {
        $items = Sale\Internals\BasketTable::getList([
            'filter'=>['@ORDER_ID'=>array_keys($orders)],'order'=>['ID'=>'ASC'],
            'select'=>['ORDER_ID','NAME','PRODUCT_ID','PRICE','QUANTITY']
        ]);
        while ($item = $items->fetch()) {
            $orders[$item['ORDER_ID']]['lines'][] = [
                'product'=>(int)$item['PRODUCT_ID'],'name'=>$item['NAME'],
                'price'=>(float)$item['PRICE'],'qty'=>(float)$item['QUANTITY']
            ];
        }
    }
    echo json_encode(['orders'=>array_values($orders),'more'=>$more],JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

$current = CUser::GetByID($uid)->Fetch();
if (!$current || $current['EXTERNAL_AUTH_ID']) authReply('Изменение профиля недоступно.');
$login = $current['LOGIN'];
if ($action === 'profile') {
    $first = authText('first',50);
    $last = authText('last',50);
    $email = authText('email',150);
    $phone = ikPhone(authText('phone',40));
    if (!$first || !filter_var($email,FILTER_VALIDATE_EMAIL)
        || !$phone) {
        authReply('Проверьте имя, электронную почту и номер телефона.');
    }
}
if ($action === 'password' || $email !== $current['EMAIL']) {
    $failures = array_filter($_SESSION['ik_contact_failures'] ?? [],static function($time) {
        return $time > time() - 300;
    });
    if (count($failures) >= 5) authReply('Повторите попытку через пять минут.');
    $password = $_POST['current'] ?? '';
    if (!is_string($password) || !$password || strlen($password)>256
        || !Main\Security\Password::equals($current['PASSWORD'],$password)) {
        $failures[] = time();
        $_SESSION['ik_contact_failures'] = $failures;
        authReply('Проверьте текущий пароль.');
    }
    unset($_SESSION['ik_contact_failures']);
}
if ($action === 'profile' && $email !== $current['EMAIL']) {
    if (Main\UserTable::getList(['filter'=>['!=ID'=>$uid,
        ['LOGIC'=>'OR','=EMAIL'=>$email,'=LOGIN'=>$email]],'select'=>['ID'],'limit'=>1])->fetch()) {
        authReply('Этот адрес нельзя использовать. Выберите другой.');
    }
    if (strcasecmp($login,$current['EMAIL']) === 0) $login = $email;
}
// The site's Luxar handler forces LOGIN=EMAIL. Keep independent legacy logins.
AddEventHandler('main','OnBeforeUserUpdate',static function(&$fields) use ($uid,$login) {
    if ((int)$fields['ID'] === $uid) $fields['LOGIN'] = $login;
},1000);
$editor = new CUser();
if ($action === 'password') {
    $next=ikNewPassword();
    if ($next === $password) authReply('Новый пароль должен отличаться от текущего.');
    if (!$editor->Update($uid,['LOGIN'=>$login,'EMAIL'=>$current['EMAIL'],'PASSWORD'=>$next,'CONFIRM_PASSWORD'=>$next])) {
        authReply('Битрикс не принял пароль. Используйте более длинный пароль с буквами и цифрами.');
    }
    $USER->Logout();
    authReply();
}
if (!$editor->Update($uid,['NAME'=>$first,'LAST_NAME'=>$last,'EMAIL'=>$email,'LOGIN'=>$login,'PERSONAL_PHONE'=>$phone])) {
    authReply('Битрикс не сохранил изменения. Проверьте данные.');
}
authReply();
