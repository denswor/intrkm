<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

?>

<?
if ($USER->IsAuthorized()):
    $APPLICATION->SetTitle("Регистрация");
    $APPLICATION->IncludeComponent('luxar:super', 'registratsiya', []);
else:
    if(isset($_SESSION['person_type']) || isset($_COOKIE['person_type'])) {
        $person_type = isset($_SESSION['person_type']) ? $_SESSION['person_type'] : $_COOKIE['person_type'];
    } else {
        $person_type = 3;
    }

    if($person_type == 3) {
        $APPLICATION->SetTitle("Регистрация физического лица (ЗА РЕГИСТРАЦИЮ СКИДКА 6%)");
        $APPLICATION->IncludeComponent("bitrix:main.register", "registration_fiz", Array(
            "AUTH" => "Y",	// Автоматически авторизовать пользователей
                "REQUIRED_FIELDS" => array(	// Поля, обязательные для заполнения
                    0 => "EMAIL",
                    1 => "NAME",
                    2 => "SECOND_NAME",
                    3 => "LAST_NAME",
                    4 => "UF_YEAR_CAR"
                ),
                "SET_TITLE" => "Y",	// Устанавливать заголовок страницы
                "SHOW_FIELDS" => array(	// Поля, которые показывать в форме
                    0 => "EMAIL",
                    1 => "NAME",
                    2 => "SECOND_NAME",
                    3 => "LAST_NAME",
                    4 => "PERSONAL_GENDER",
                    5 => "PERSONAL_PHONE",
                    "PERSONAL_STATE",
                    "PERSONAL_CITY",
                    "PERSONAL_ZIP",
                    "PERSONAL_STREET",
                    "PERSONAL_BIRTHDAY"
                ),
                "SUCCESS_PAGE" => "",	// Страница окончания регистрации
                "USER_PROPERTY" => array(	// Показывать доп. свойства
                    0 => "UF_CAR",
                    1 => "UF_MARKA",
                    2 => "UF_YEAR_CAR",
                    "UF_ENGINE_POWER",
                    "UF_ENGINE_CAP",
                    "UF_CORP_ADDRESS",
                    "UF_CORP_NAME",
                    "UF_FLAT",
                    "UF_BUILDING",
                    "UF_EQUAL_CORP",
                    "UF_CORP_ZIP",
                    "UF_CORP_REGION",
                    "UF_CORP_CITY",
                    "UF_CORP_STREET"
                ),
                "USER_PROPERTY_NAME" => "",	// Название блока пользовательских свойств
                "USE_BACKURL" => "Y",	// Отправлять пользователя по обратной ссылке, если она есть
            ),
            false
        );
    } else {
        $APPLICATION->SetTitle("Регистрацию юридического лица");
        $APPLICATION->IncludeComponent("bitrix:main.register", "registration_ur", Array(
            "AUTH" => "Y",	// Автоматически авторизовать пользователей
                "REQUIRED_FIELDS" => array(	// Поля, обязательные для заполнения
                    0 => "EMAIL",
                    1 => "NAME",
                    2 => "SECOND_NAME",
                    3 => "LAST_NAME",
                    4 => "UF_YEAR_CAR"
                ),
                "SET_TITLE" => "Y",	// Устанавливать заголовок страницы
                "SHOW_FIELDS" => array(	// Поля, которые показывать в форме
                    0 => "EMAIL",
                    1 => "NAME",
                    2 => "SECOND_NAME",
                    3 => "LAST_NAME",
                    4 => "PERSONAL_GENDER",
                    5 => "PERSONAL_PHONE",
                    "PERSONAL_STATE",
                    "PERSONAL_CITY",
                    "PERSONAL_ZIP",
                    "PERSONAL_STREET",
                ),
                "SUCCESS_PAGE" => "",	// Страница окончания регистрации
                "USER_PROPERTY" => array(	// Показывать доп. свойства
                    0 => "UF_CAR",
                    1 => "UF_MARKA",
                    2 => "UF_YEAR_CAR",
                    "UF_CORP_INN",
                    "UF_CORP_KPP",
                    "UF_CORP_ADDRESS",
                    "UF_CORP_NAME",
                    "UF_FLAT",
                    "UF_BUILDING",
                    "UF_EQUAL_CORP",
                    "UF_CORP_ZIP",
                    "UF_CORP_REGION",
                    "UF_CORP_CITY",
                    "UF_CORP_STREET"
                ),
                "USER_PROPERTY_NAME" => "",	// Название блока пользовательских свойств
                "USE_BACKURL" => "Y",	// Отправлять пользователя по обратной ссылке, если она есть
            ),
            false
        );
    }
endif;
?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>