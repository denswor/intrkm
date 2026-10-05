<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Информация");
?>
<?LocalRedirect('/')?>
<?if(!InGroup(UG_OPT)) LocalRedirect('/');?>

<?

$arResult["DISCOUNT"] = GetUserField("USER",CUSER::GetId(),"UF_DISCOUNT");

$rs = CIBlockElement::GetList(false,
    array("ID"=>GetUserField("USER",CUSER::GetId(),"UF_MANAGER"),"IBLOCK_CODE"=>'manager'),
    false,false,
    array("ID","NAME","PROPERTY_PHONE","PROPERTY_EMAIL"));
if($ar = $rs->Fetch()){
    $arResult["MANAGER"] = $ar;
}
?>

<?$APPLICATION->IncludeComponent("bitrix:breadcrumb","",Array(
        "START_FROM" => "0",
        "PATH" => "",
        "SITE_ID" => "s1",
    ),
    false
);?>

<h1><?$APPLICATION->ShowTitle()?></h1>

<dl class="form_list">

    <dt><label>Скидка:</label></dt>
    <dd>
        <?=$arResult["DISCOUNT"]?>&nbsp;%
    </dd>

    <dt><label>Ответственный менеджер:</label></dt>
    <dd>
        <?=$arResult["MANAGER"]["NAME"]?>
    </dd>

    <dt><label>Телефон:</label></dt>
    <dd>
        <?=$arResult["MANAGER"]["PROPERTY_PHONE_VALUE"]?>
    </dd>

    <dt><label>Электронная почта:</label></dt>
    <dd>
        <?=$arResult["MANAGER"]["PROPERTY_EMAIL_VALUE"]? '<a href="mailto:'.$arResult["MANAGER"]["PROPERTY_EMAIL_VALUE"].'">'.$arResult["MANAGER"]["PROPERTY_EMAIL_VALUE"].'</a>' : ''?>
    </dd>
</dl>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>