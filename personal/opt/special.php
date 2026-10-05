<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Специальные предложения");
?>
<?if(!InGroup(UG_OPT)) LocalRedirect('/');?>


<?$APPLICATION->IncludeComponent("bitrix:breadcrumb","",Array(
        "START_FROM" => "0",
        "PATH" => "",
        "SITE_ID" => "s1",
    ),
    false
);?>

<h1><?$APPLICATION->ShowTitle()?></h1>

<p>В этом разделе представлены вашим персональные предложения по товарам отдельных производителей. Данные предложения не учитываются при расчете стоимости заказа в интернет магазине, но будут учтены при обработке заказа вашим персональным менеджером.</p>
<br />

<div class="basket_table spec_table">
<?=GetUserField("USER",CUSER::GetId(),"UF_SPEC_TBL")?>
</div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>