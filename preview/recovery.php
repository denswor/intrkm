<?php
if (!defined('IK_RECOVERY_REQUEST')) {
    http_response_code(404);
    exit;
}
if ($USER->IsAuthorized()) authReply('Сначала выйдите из профиля.');
$email = authText('login',150);
if (!filter_var($email,FILTER_VALIDATE_EMAIL)) authReply('Укажите электронную почту.',true);
$word = authText('captcha_word',20);
$sid = authText('captcha_sid',64);
$requests = array_filter($_SESSION['ik_reset_requests'] ?? [],static function($t){return $t>time()-600;});
if (count($requests)>=8) authReply('Слишком много попыток. Попробуйте через 10 минут.',true);
$requests[] = time();
$_SESSION['ik_reset_requests']=$requests;
$matches = Bitrix\Main\UserTable::getList([
    'filter'=>['=EMAIL'=>$email,'=ACTIVE'=>'Y'],
    'select'=>['ID','LOGIN','XML_ID','EXTERNAL_AUTH_ID','EMAIL'],'limit'=>2
])->fetchAll();
// Mailpit is shared by local developers. Never redirect a copied customer's reset code there.
$record = count($matches)===1 ? $matches[0] : null;
$eligible = $record && !$record['EXTERNAL_AUTH_ID']
    && (strpos((string)$record['XML_ID'],'ik-preview-')===0 || preg_match('/@[^@]+\.invalid$/iD',$email))
    && !in_array(1,CUser::GetUserGroup($record['ID']));
if ($action === 'forgot') {
    if (!$eligible) {
        if (!$APPLICATION->CaptchaCheckCode($word,$sid)) authReply('Проверьте код с картинки.',true);
        authReply();
    }
    AddEventHandler('main','OnSendUserInfo',static function(&$params) use ($email,$record) {
        if ($params['EVENT_NAME']!=='USER_PASS_REQUEST' || (int)$params['FIELDS']['USER_ID']!==(int)$record['ID']) return;
        $code = $params['FIELDS']['CHECKWORD'];
        if (ini_get('sendmail_path') === '/usr/local/bin/mailpit sendmail -t --smtp-addr 127.0.0.1:1025'
            && preg_match('/^[a-zA-Z0-9]+$/D',$code)) {
            mail($email,'Interkom-L | Password reset',"Код восстановления Интерком-Л:\r\n".$code."\r\n",
                "From: preview@example.invalid\r\nContent-Type: text/plain; charset=UTF-8");
        }
    });
    $result=CUser::SendPassword($record['LOGIN'],'','lm',$word,$sid);
    if (($result['TYPE'] ?? '')==='ERROR') authReply('Проверьте код с картинки.',true);
    authReply();
}
$next=ikNewPassword();
if (!$eligible) authReply('Проверьте код восстановления и код с картинки.',true);
// The legacy site handler reads EMAIL even on a password-only update.
AddEventHandler('main','OnBeforeUserUpdate',static function(&$fields) use ($record) {
    if ((int)$fields['ID']===(int)$record['ID']) $fields['EMAIL']=$record['EMAIL'];
},1);
AddEventHandler('main','OnBeforeUserUpdate',static function(&$fields) use ($record) {
    if ((int)$fields['ID']===(int)$record['ID']) $fields['LOGIN']=$record['LOGIN'];
},1000);
$result=$USER->ChangePassword($record['LOGIN'],authText('code',64),$next,$next,'lm',$word,$sid);
if (($result['TYPE'] ?? '')!=='OK') authReply('Проверьте код восстановления, новый пароль и код с картинки.',true);
authReply();
