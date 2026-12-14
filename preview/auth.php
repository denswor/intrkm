<?php
use Bitrix\Main\Config\Option;
use Bitrix\Main\EventManager;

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
header('Cache-Control: private, no-store');

function authReply($message = '', $captcha = false) {
    global $APPLICATION;
    echo json_encode([
        'error'=>$message,
        'captcha'=>$captcha ? $APPLICATION->CaptchaGetCode() : null,
        'sessid'=>bitrix_sessid(),
    ]);
    exit;
}
function authText($key, $length) {
    $value = $_POST[$key] ?? '';
    if (!is_string($value) || mb_strlen($value)>$length || preg_match('/[<>\x00-\x1f]/',$value)) {
        authReply('Проверьте заполнение полей.');
    }
    return trim($value);
}
if (!check_bitrix_sessid()) {
    http_response_code(403);
    exit;
}
$action = authText('action',12);
if ($action === 'captcha') authReply('', true);

// Keep the preview on DDEV, including for accounts with a wholesale redirect.
$events = EventManager::getInstance();
foreach (['OnAfterUserAuthorize','OnBeforeEventAdd'] as $name) {
    foreach ($events->findEventHandlers('main',$name) as $key=>$handler) {
        if (($handler['TO_MODULE_ID'] ?? '') === 'rarus.sms4b'
            || ($handler['CALLBACK'] ?? null) === ['LuxarAuth','OnAfterUserAuthorizeHandler']) {
            $events->removeEventHandler('main',$name,$key);
        }
    }
}
foreach (['OnBeforeEventAdd','OnBeforeEventSend'] as $name) {
    AddEventHandler('main',$name,static function(){ return false; },1);
}
function ikNewPassword() {
    $next = $_POST['next'] ?? '';
    if (!is_string($next) || mb_strlen($next)<8 || strlen($next)>256 || trim($next)==='') {
        authReply('Введите пароль от 8 символов.');
    }
    if ($next !== ($_POST['confirm'] ?? null)) authReply('Пароли не совпадают.');
    return $next;
}
if ($action === 'forgot' || $action === 'reset') {
    define('IK_RECOVERY_REQUEST',true);
    require __DIR__.'/recovery.php';
    exit;
}
if (in_array($action,['orders','profile','password'],true)) {
    define('IK_ACCOUNT_REQUEST',true);
    require __DIR__.'/account.php';
    exit;
}
if ($action === 'logout') {
    if ($USER->IsAuthorized()) {
        $USER->Logout();
        unset($_SESSION['ik_sale']);
    }
    authReply();
}
if ($USER->IsAuthorized()) authReply('Вы уже вошли. Обновите страницу.');
$login = authText('login',150);
$password = $_POST['password'] ?? null;
if (!$login || !is_string($password) || $password === '' || strlen($password)>256) {
    authReply('Укажите логин и пароль.');
}
$cart = $_SESSION['ik_sale'] ?? null;
if ($action === 'login') {
    // Old profiles may have a separate login. Resolve only unambiguous addresses.
    if (filter_var($login,FILTER_VALIDATE_EMAIL) && !CUser::GetByLogin($login)->Fetch()) {
        $matches = \Bitrix\Main\UserTable::getList([
            'select'=>['LOGIN','EXTERNAL_AUTH_ID'],'filter'=>['=EMAIL'=>$login],'limit'=>2
        ])->fetchAll();
        if (count($matches) === 1 && empty($matches[0]['EXTERNAL_AUTH_ID'])) {
            $login = $matches[0]['LOGIN'];
        }
    }
    $result = $USER->Login($login,$password,'N','Y');
    if ($result !== true || !$USER->IsAuthorized()) {
        authReply('Не удалось войти. Проверьте логин, пароль и код с картинки, если он показан.',
            $APPLICATION->NeedCAPTHAForLogin($login));
    }
} elseif ($action === 'register') {
    $name = authText('buyer',100);
    $phone = ikPhone(authText('phone',40));
    if (Option::get('main','new_user_registration','N') !== 'Y'
        || Option::get('main','new_user_registration_email_confirmation','N') === 'Y'
        || Option::get('main','new_user_phone_required','N') === 'Y') {
        authReply('Регистрация сейчас недоступна.');
    }
    if (!filter_var($login,FILTER_VALIDATE_EMAIL) || !$name || !$phone
        || ($_POST['agree'] ?? '') !== 'on' || mb_strlen($password)<8) {
        authReply('Проверьте имя, почту, телефон, согласие и длину пароля.');
    }
    // Register reads user fields from the request. Do not accept custom profile fields.
    foreach (array_keys($_REQUEST) as $key) {
        if (stripos($key,'UF_') === 0 || $key === 'person_type') authReply('Недопустимое поле.');
    }
    AddEventHandler('main','OnBeforeUserRegister',static function(&$fields) use ($phone) {
        $fields['PERSONAL_PHONE'] = $phone;
        $fields['XML_ID'] = 'ik-preview-'.bin2hex(random_bytes(16));
    });
    $result = $USER->Register($login,$name,'',$password,$password,$login,'lm',
        authText('captcha_word',20),authText('captcha_sid',64));
    if (($result['TYPE'] ?? '') !== 'OK' || !$USER->IsAuthorized()) {
        authReply('Не удалось зарегистрироваться. Проверьте код с картинки и данные. Если аккаунт уже есть, войдите.',true);
    }
} else {
    authReply('Неизвестное действие.');
}
if ($cart) $_SESSION['ik_sale'] = $cart;
authReply();
