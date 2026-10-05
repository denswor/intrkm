<?php

class Opt
{
    public static function SendNewOrder($arParams)
    {
        $rs = CIBlockElement::GetList(false,
            array("ID"=>GetUserField("USER",CUSER::GetId(),"UF_MANAGER"),"IBLOCK_CODE"=>'manager'),
            false,false,
            array("ID","NAME","PROPERTY_PHONE","PROPERTY_EMAIL"));
        if($ar = $rs->Fetch()){
            $arResult["MANAGER"] = $ar;
        }

        if(!$arResult["MANAGER"]) return;



        require_once('lib/phpexcel/PHPExcel.php');

        //$objPHPExcel = new PHPExcel();

        $objPHPExcel = PHPExcel_IOFactory::load($_SERVER["DOCUMENT_ROOT"].'/bitrix/php_interface/include/template.xlsx');

        $objPHPExcel->setActiveSheetIndex(0);

        $aSheet = $objPHPExcel->getActiveSheet();

        $i = 2;
        foreach($arParams["BASKET"] as $arItem)
        {
            $aSheet->SetCellValue('A'.$i, $arItem["PROPERTY_ID_VALUE"]);
            $aSheet->SetCellValue('B'.$i, $arItem["NAME"]);
            $aSheet->SetCellValue('C'.$i, $arItem["QUANTITY"]);

            $i++;
        }


        $path = "";
        $temp_path = CFile::GetTempName('', bx_basename($path));

        mkdir($temp_path);

        $temp_path = $temp_path.$arParams["ORDER_ID"].'-'.date('Ymd-H:m:s').'.xlsx';

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save($temp_path);

        $file_name = str_replace($_SERVER["DOCUMENT_ROOT"],'',$temp_path);

        $arFields = array(
            'FILE_EXCEL'=>$file_name,
            "SALE_EMAIL" => $arParams["SALE_EMAIL"],
            "EMAIL" => $arResult["MANAGER"]["PROPERTY_EMAIL_VALUE"],
            "ORDER_ID"=> $arParams["ORDER_ID"],
            "ORDER_USER"=> $arParams["ORDER_USER"],
			"MANAGER_COMMENT" => $arParams["MANAGER_COMMENT"],
        );

        CEvent::SendImmediate('SALE_NEW_ORDER_OPT', 's1', $arFields);


    }
}
