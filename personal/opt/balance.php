<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Баланс по договорам");
?>
<?if(!InGroup(UG_OPT)) LocalRedirect('/');?>
    <h1>Ваш баланс</h1>

<style>
    table{width: 480px;}
    th{width:200px; height: 30px; background: #DDEAF0; vertical-align: middle; color: #2F4F64; font-weight: normal; border: 1px solid #CDD1D2}
    td{width:200px; height: 30px; text-align: center; padding: 10px 0; border: 1px solid #CDD1D2; vertical-align: middle; color: #2F4F64;}
</style>


    <table>
        <tr>
            <th>Время обновления</th>
            <th>№ Договора</th>
            <th>Баланс</th>
        </tr>
<?
    global $USER;
    $id_user = $USER->GetID();
    $results = $DB->Query("SELECT * FROM user_balance WHERE id_user = '$id_user'");
    while ($row = $results->Fetch()){?>
       <tr>
           <td><?=$row['time']?></td>
           <td><?=$row['num_dog']?></td>
           <td><?=number_format($row['balance'], 2, ',', ' ')?></td>
       </tr>
    <?}
?>
</table>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>