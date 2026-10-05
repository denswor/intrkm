<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

$arResult['SHOW_FORM'] = true;

if(CModule::IncludeModule('iblock'))
{
    $arParams['FIELDS'] = preg_replace('/\s/', '', $arParams['FIELDS']);
    $arParams['FIELDS'] = explode(',', $arParams['FIELDS']);

    $resFields = CIBlock::GetProperties(
        $arParams['IBLOCK_ID'],
        array('SORT' => 'ASC')
    );

    while($row_field = $resFields->Fetch())
    {
        if(in_array($row_field['CODE'], $arParams['FIELDS']))
        {

            // для списочных значений получаем этот список
            if($row_field['PROPERTY_TYPE'] == 'L')
            {
                $res_variants = CIBlockPropertyEnum::GetList(
                    Array("SORT"=>"ASC", "VALUE"=>"ASC"),
                    array("PROPERTY_ID" => $row_field['ID'])
                );

                while($row_variant = $res_variants->Fetch())
                {
                    $row_field['VARIANTS'][] = $row_variant;
                }
            }

            $arResult['FIELDS'][] = $row_field;
        }
    }

    $arResult["CAPTCHA_CODE"] = htmlspecialchars($APPLICATION->CaptchaGetCode());
}
else
{
    "iblock module not loaded";
}


if(isset($_POST['post']))
{

    $error = array();

    // проверка заполненности обязательных полей
    foreach($arResult['FIELDS'] as $field)
    {
        if($field['IS_REQUIRED'] == 'Y')
        {
            if($field['PROPERTY_TYPE'] == 'L')
            {
                if($_POST[$field['CODE']] <= 0) $error[] = "Заполните поле &quot;{$field['NAME']}&quot;";
            }
            else
            {
                if(empty($_POST[$field['CODE']])) $error[] = "Заполните поле &quot;{$field['NAME']}&quot;";
            }
        }
    }

    if (!$APPLICATION->CaptchaCheckCode($_REQUEST["captcha_word"], $_REQUEST["captcha_sid"]))
    {

        $error[] = "Неверно указан код с изображения";
        //$arResult['FIELDS']['CAPTCHA']['ERROR'] = "Неверно указан код с изображения";
    }

    if(!empty($error))
    {
        $arResult['ERROR'] = $error;
    }
    else
    {

        $fields = array();
        $properties = array();

        $email_data = '';

        foreach($arResult['FIELDS'] as $field)
        {
            if($field['PROPERTY_TYPE'] == 'L')
            {
                if($_POST[$field['CODE']] > 0)
                {
                    $properties[$field['CODE']] = $_POST[$field['CODE']];

                    foreach($field['VARIANTS'] as $variant)
                    {
                        if($variant['ID'] == $_POST[$field['CODE']])
                        {
                            $email_data .= $field['NAME'].': ' . $variant['VALUE']."\n";
                            break;
                        }
                    }
                }
            }
            else
            {
                if(!empty($_POST[$field['CODE']]))
                {
                    $properties[$field['CODE']] = $_POST[$field['CODE']];
                    $email_data .= $field['NAME'].': ' . $_POST[$field['CODE']]."\n";
                }
            }
        }

        $properties['STATUS'] = 2926;

        $fields['PROPERTY_VALUES'] = $properties;
        $fields['IBLOCK_ID'] = $arParams['IBLOCK_ID'];
        $fields['ACTIVE'] = 'Y';
        $fields['NAME'] = 'Заявка от '.$_POST['FIO'];

        $el = new CIBlockElement;

        if($el->Add($fields))
        {
            $arResult["PROCESS_OUT"] = "Ваша заявка принята. Спасибо.";
            $arResult['SHOW_FORM'] = false;
            CEvent::Send("ABWEBFORM", SITE_ID, array('FIELDS' => $email_data), "Y", $arParams['EVENT_TEMPLATE_ID']);
        }
        else
        {
            $arResult['ERROR'][] = "Ошибка создания заявки";
        }



    }

}
else
{



}




$this->IncludeComponentTemplate();