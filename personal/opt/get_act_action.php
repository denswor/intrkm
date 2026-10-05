<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Заказать акт сверки");
?>
<?if(!InGroup(UG_OPT)) LocalRedirect('/');?>
<h1>Заказать акт сверки</h1>

<?if(!empty($_REQUEST['filter_date_from']) && !empty($_REQUEST['filter_date_to'])){

    global $USER;
    $userlogin = $USER->GetLogin();
    $username = $USER->GetFullName();
    $useremail = $USER->GetEmail();


    if($manager_id = GetUserField("USER",CUSER::GetId(),"UF_MANAGER"))
    {
        $rs = CIBlockElement::GetList(false,
            array("ID"=>$manager_id,"IBLOCK_CODE"=>'manager'),
            false,false,
            array("ID","NAME","PROPERTY_EMAIL"));
        if($ar = $rs->Fetch()){
            $arResult["MANAGER"] = $ar;
        }
    }

    $arFields = array(
        'STARTPERIOD' => $_REQUEST['filter_date_from'],
        'ENDPERIOD' => $_REQUEST['filter_date_to'],
        'NAMEMANAGER' => $arResult["MANAGER"]['NAME'],
        'EMAILMANAGER' => $arResult["MANAGER"]['PROPERTY_EMAIL_VALUE'],
        'USERLOGIN' => $userlogin,
        'USERNAME' => $username,
        'USEREMAIL' => $useremail

    );

    $order_status = CEvent::Send('GET_ACT', SITE_ID, $arFields);

    if($order_status > 0){
        print "Ваша заявка принята. Наш менеджер свяжется с Вами в ближайшее время.";
    }else{
        print "Извините, произошла ошибка, попробуйте еще раз.";
    }

}else{
    print "Укажите период, за который хотите получить акт сверки.";

}?>


<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>