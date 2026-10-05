<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if($arResult["FORM_TYPE"] == "login"):?>

    <li class="last"><a href="" id="loginButton"><img src="<?=SITE_TEMPLATE_PATH?>/image/2.png" width="16px" height="14px">Личный кабинет</a></li>

    <? ob_start();?>

    <form name="system_auth_form<?=$arResult["RND"]?>" method="post" target="_top" action="<?=$arResult["AUTH_URL"]?>" id="loginForm">
		
		<h2>Личный кабинет</h2>
		
        <?if($arResult["BACKURL"] <> ''):?>
        	<input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
        <?endif?>
        <?foreach ($arResult["POST"] as $key => $value):?>
        	<input type="hidden" name="<?=$key?>" value="<?=$value?>" />
        <?endforeach?>
        <input type="hidden" name="AUTH_FORM" value="Y" />
        <input type="hidden" name="TYPE" value="AUTH" />
        <input type="hidden" name="USER_REMEMBER" value="Y" />

        <a href="javascript:void(0);" onclick="document.getElementById('loginBox').style.display='none';"><i></i></a>

        <div class="login">
            <span class="text_input text_input_2 input_with_holder"><span class="holder">Логин</span><input type="text" name="USER_LOGIN" maxlength="50" value="<?=$arResult["USER_LOGIN"]?>"></span>
        </div>

        <div class="pass">
        	<span class="text_input text_input_2 input_with_holder"><span class="holder">Пароль</span><input type="password" name="USER_PASSWORD" maxlength="50"></span>
        </div>

        <div class="vxod">
            <a href="<?=$arResult["AUTH_FORGOT_PASSWORD_URL"]?>">Забыли пароль?</a>
            <span><a id="topLoginFormSubmit" href="javascript:void(0)">Войти</a></span>
        </div>

        <?if ($arResult["CAPTCHA_CODE"]):?>
        <div>
            Проверочный код:
            <input type="hidden" name="captcha_sid" value="<?echo $arResult["CAPTCHA_CODE"]?>" />
            <img src="/bitrix/tools/captcha.php?captcha_sid=<?echo $arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" /><br />
            <input type="text" name="captcha_word" maxlength="50" value="" />
        </div>
        <?endif?>

        <?if($arResult["AUTH_SERVICES"]):?>
        <p>Войти через:
            <?
            $APPLICATION->IncludeComponent("bitrix:socserv.auth.form", "top_icons",
            	array(
            		"AUTH_SERVICES"=>$arResult["AUTH_SERVICES"],
            		"SUFFIX"=>"form",
            	),
            	$component,
            	array("HIDE_ICONS"=>"Y")
            );
            ?>
        </p>
        <?endif?>

        <a href="<?=$arResult["AUTH_REGISTER_URL"]?>">Регистрация</a>

        <input class="submit" type="submit">

        <?if ($arResult['SHOW_ERRORS'] == 'Y' && $arResult['ERROR'])
            $APPLICATION->SetPageProperty("login_box_style", "display:block");
        	ShowMessage($arResult['ERROR_MESSAGE']);
        ?>

    </form>

    <?
    $div = ob_get_clean();
    $APPLICATION->SetPageProperty("login_div", $div);
    ?>

<?
//if($arResult["FORM_TYPE"] == "login")
else:
?>

<li class="balance-c" title="Обновить информацию">
	<div>Взаиморасчеты:</div>
	<div class="balance-value <?if ($arResult["USER"]["UF_BALANCE"]<0):?>minus<?endif?>"><?=$arResult["USER"]["UF_BALANCE"]?></div>
</li>
<li class="lasts">
    <div class="prof">
		<img src="<?=SITE_TEMPLATE_PATH?>/image/45.png" alt=""/>
        <span class="name_user"><?=$arResult['DISPLAY_NAME']?></span>
		<div></div>
		<a href="/personal/order/">Мои заказы</a>
        <a href="<?=$arResult["PROFILE_URL"]?>">Мой профиль</a>
		<div></div>
		<a href="/personal/">Личный кабинет</a>
        <a id='topLogoutLink' href="javascript:void(0)">Выйти</a>
    </div>

    <div style="display:none">
        <form id='topLogoutForm' action="<?=$arResult["AUTH_URL"]?>">
            <?foreach ($arResult["GET"] as $key => $value):?>
                <input type="hidden" name="<?=$key?>" value="<?=$value?>" />
            <?endforeach?>
            <input type="hidden" name="logout" value="yes" />
            <input type="submit" name="logout_butt" value="<?=GetMessage("AUTH_LOGOUT_BUTTON")?>" />
        </form>
    </div>

</li>

<?endif?>
