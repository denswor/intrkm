<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

CModule::IncludeModule('catalog');
CModule::IncludeModule('sale');

$templateName = '';

$_REQUEST['reg_type'] = (int) $_REQUEST['reg_type'];
if($_POST['order_login_pass_type'] != 2) $_POST['order_login_pass_type'] = 1;


// если пользователь авторизован, то пропускаем этот шаг
if($USER->IsAuthorized())
{
    $templateName = 'redirect';
}
else
{

    if(isset($_POST['order_login']))
    {
        $_POST['rememberMe'] == 'Y' ? $set_cookie = 'Y' : $set_cookie = 'N';

        $user = new CUser;
        $auth_res = $user->Login($_POST['login'], $_POST['password'], $set_cookie);

        if($auth_res === true)
        {
            // авторизация успешна
            $templateName = 'redirect';
            $this->IncludeComponentTemplate($templateName);
            return;
        }
        else
        {

            $arResult['POSITION'] = 'order_login';

            if(is_array($auth_res))
            {
                $arResult['LOGIN']['ERROR'] = $auth_res['MESSAGE'];
            }
            else
            {
                $arResult['LOGIN']['ERROR'] = $auth_res;
            }

        }
    }

    if(isset($_POST['order_reg_fiz']))
    {
        $arResult['POSITION'] = 'order_reg_fiz';
        $hasError = false;

        if(empty($_POST['EMAIL']))
        {
            $hasError = true;
            $arResult['FIELDS']['EMAIL']['ERROR'] = "Не заполнено поле с электронной почтой";
        }

        if(filter_var($_POST['EMAIL'], FILTER_VALIDATE_EMAIL) !== false )
        {
            // проверка на существование такого емейла в базе
            $resUser = CUser::GetList( ($by = 'id'), ($order = 'asc'), array( '=EMAIL' => $_POST['EMAIL'] ) );
            if($resUser->SelectedRowsCount() > 0)
            {
                $hasError = true;
                $arResult['FIELDS']['EMAIL']['ERROR'] = "Пользователь с таким e-mail уже зарегистрирован в базе.";
            }
        }
        else
        {
            $hasError = true;
            $arResult['FIELDS']['EMAIL']['ERROR'] = "Некорректно заполнено поле Электронная почта";
        }

        if($_POST['order_login_pass_type'] == '2')
        {
            if(empty($_POST['PASSWORD']))
            {
                $hasError = true;
                $arResult['FIELDS']['PASSWORD']['ERROR'] = "Введите пароль";
            }
        }

        if (!$APPLICATION->CaptchaCheckCode($_REQUEST["captcha_word"], $_REQUEST["captcha_sid"]))
        {
            $hasError = true;
            $arResult['FIELDS']['CAPTCHA']['ERROR'] = "Неверно указан код с изображения";
        }



        if(!$hasError)
        {

            if($_POST['order_login_pass_type'] == '2')
            {
                $password = $_POST['PASSWORD'];
            }
            else
            {
                $password = GetNewPassword();
            }

            $arFields = array(
                'LOGIN' => $_POST['EMAIL'],
                'EMAIL' => $_POST['EMAIL'],
                'NAME' => $_POST['NAME'],
                'LAST_NAME' => $_POST['LASTNAME'],
                'PASSWORD' => $password,
                'LID' => SITE_ID,
                'PERSONAL_PHONE' => $_POST['PHONE']
            );

            global $USER;
            if (!is_object($USER)) $USER = new CUser;

            $ID = $USER->Add($arFields);

            if(intval($ID) > 0)
            {
                // зарегистрировался, авторизуем
                $USER->Login($arFields['LOGIN'], $arFields['PASSWORD'], 'Y');

                // вызов события о регистрации
                $arEmailFields = array_merge(
                    array('USER_ID' => $ID),
                    $arFields
                );

                CEvent::Send('NEW_USER_INFO', SITE_ID, $arEmailFields);

                $templateName = 'redirect';
                $this->IncludeComponentTemplate($templateName);
                return;

            }
            else
            {
                $arResult['FIELDS']['LOGIN']['ERROR'] = $user->LAST_ERROR;
            }

        }
        else
        {
            foreach($_POST as $k => $value)
            {
                if($k == 'PASSWORD') continue;
                $arResult['FIELDS'][$k]['VALUE'] = htmlspecialchars($value);
            }

        }


    }

    if(isset($_POST['order_reg_legal']))
    {
        $arResult['POSITION'] = 'order_reg_legal';
        $hasError = false;

        if(empty($_POST['EMAIL']))
        {
            $hasError = true;
            $arResult['FIELDS']['EMAIL']['ERROR'] = "Не заполнено поле с электронной почтой";
        }

        if(filter_var($_POST['EMAIL'], FILTER_VALIDATE_EMAIL) !== false )
        {
            // проверка на существование такого емейла в базе
            $resUser = CUser::GetList( ($by = 'id'), ($order = 'asc'), array( '=EMAIL' => $_POST['EMAIL'] ) );
            if($resUser->SelectedRowsCount() > 0)
            {
                $hasError = true;
                $arResult['FIELDS']['EMAIL']['ERROR'] = "Пользователь с таким e-mail уже зарегистрирован в базе.";
            }
        }
        else
        {
            $hasError = true;
            $arResult['FIELDS']['EMAIL']['ERROR'] = "Некорректно заполнено поле Электронная почта";
        }

        if($_POST['order_login_pass_type'] == '2')
        {
            if(empty($_POST['PASSWORD']))
            {
                $hasError = true;
                $arResult['FIELDS']['PASSWORD']['ERROR'] = "Введите пароль";
            }
        }

        foreach($arParams['CORP_FIELDS'] as $field)
        {
            if($field['REQUIRED'] && empty($_POST[$field['ID']]))
            {
                $hasError = true;
                $arResult['FIELDS'][$field['ID']]['ERROR'] = "Не заполнено поле &quot;{$field['NAME']}&quot;";
            }

        }


        if (!$APPLICATION->CaptchaCheckCode($_REQUEST["captcha_word"], $_REQUEST["captcha_sid"]))
        {
            $hasError = true;
            $arResult['FIELDS']['CAPTCHA']['ERROR'] = "Неверно указан код с изображения";
        }



        if(!$hasError)
        {

            if($_POST['add_eq'] == '1')
            {
                $_POST['UF_CORP_POST_ADDRESS'] = $_POST['UF_CORP_ADDRESS'];
            }

            if($_POST['order_login_pass_type'] == '2')
            {
                $password = $_POST['PASSWORD'];
            }
            else
            {
                $password = GetNewPassword();
            }

            $arFields = array(
                'LOGIN' => $_POST['EMAIL'],
                'EMAIL' => $_POST['EMAIL'],
                'NAME' => $_POST['NAME'],
                'LAST_NAME' => $_POST['LASTNAME'],
                'PASSWORD' => $password,
                'LID' => SITE_ID,
                'UF_CORP' => true,
                'UF_CORP_RESP_PHONE' => $_POST['PHONE']
            );

            foreach($arParams['CORP_FIELDS'] as $field)
            {
                if(!empty($_POST[$field['ID']]))
                {
                    $arFields[$field['ID']] = $_POST[$field['ID']];
                }
            }

            global $USER;
            if (!is_object($USER)) $USER = new CUser;

            $ID = $USER->Add($arFields);

            if(intval($ID) > 0)
            {
                // зарегистрировался, авторизуем
                $USER->Login($arFields['LOGIN'], $arFields['PASSWORD'], 'Y');

                // вызов события о регистрации
                $arEmailFields = array_merge(
                    array('USER_ID' => $ID),
                    $arFields
                );

                CEvent::Send('NEW_USER_INFO', SITE_ID, $arEmailFields);

                $templateName = 'redirect';
                $this->IncludeComponentTemplate($templateName);
                return;

            }
            else
            {
                $arResult['FIELDS']['LOGIN']['ERROR'] = $user->LAST_ERROR;
            }

        }
        else
        {
            foreach($_POST as $k => $value)
            {
                if($k == 'PASSWORD') continue;
                $arResult['FIELDS'][$k]['VALUE'] = htmlspecialchars($value);
            }
        }
    }





    $arResult["CAPTCHA_CODE"] = htmlspecialchars($APPLICATION->CaptchaGetCode());

    if($_REQUEST['reg_type'] == 2)
    {
        //юрлицы
        $templateName = 'legal';
    }
    else
    {

        if(CModule::IncludeModule("socialservices"))
        {
            $oAuthManager = new CSocServAuthManager();
            $arResult['AUTH_SERVICES'] = $oAuthManager->GetActiveAuthServices($arParams);
        }

        //физлицы
        $templateName = 'fiz';
    }


}


$this->IncludeComponentTemplate($templateName);

function GetNewPassword()
{
    $n = 7;
    $s = "123456789abcdefghijkmnpqrstuvwxyz";

    $res = '';

    for($i = 0; $i < $n; $i++)
    {
        $res .= $s[rand(0, strlen($s)-1)];
    }

    return $res;
}