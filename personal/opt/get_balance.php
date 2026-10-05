<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
?>
<?if(!InGroup(UG_OPT)) LocalRedirect('/');?>

<?

$conten_xml = file_get_contents('php://input');

$xml_pars = simplexml_load_string($conten_xml);

foreach($xml_pars->Vzaimoraschety as $vzaim){
    foreach($vzaim->Kontragent as $kontr){
        foreach($kontr->Dogovor as $dogovor){?>
            <?foreach($vzaim->attributes() as $attr){?>
                <?
                $DB->Query("INSERT INTO user_balance (id_user, id_contr, num_dog, name_dog, balance, time) VALUES ('$kontr->IDPolzovatelja','$kontr->Id','$dogovor->ID','$dogovor->Naimenovanie','$dogovor->Balans','$attr[0]')");
                ?>
            <?}?>
        <?}
    }
}?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>