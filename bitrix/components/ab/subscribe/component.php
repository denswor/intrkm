<?php

if(CModule::IncludeModule('subscribe'))
{

    if($_GET['subscribe'] == 1)
    {
        $rubric = intval($_GET['r']);
        $email = $_GET['email'];

        if($rubric > 0 && !empty($email))
        {
            CSubscription::Add(
                array(

                )
            );
        }
    }


    $resRubric = CRubric::GetList(
        array("SORT" => "ASC"),
        array("ACTIVE" => "Y")
    );

    while($arRubric = $resRubric->GetNext())
    {
        $resSubscription = CSubscription::GetList(
            array(),
            array(
                'USER_ID' => $USER->GetByID(),
                'RUBRIC' => array($arRubric['ID'])
            )
        );

        $arRubric['SUBSCRIBED'] = $resSubscription->SelectedRowsCount() > 0;

        $arResult['RUBRICS'][] = $arRubric;
    }
}


$this->IncludeComponentTemplate();