<?php

class CIBlockElementAB
{
    /**
     * Получает ID элемента по XML_ID
     * @param $xmlid
     */
    public static  function GetIDByXMLID($xmlid)
    {
        if(empty($xmlid)) return false;

        $res = CIBlockElement::GetList(
            array('ID' => 'ASC'),
            array(
                'XML_ID' => $xmlid,
            ),
            false,
            false,
            array('ID', 'IBLOCK_ID')
        );

        if($arRes = $res->GetNext(true,false))
        {
            return $arRes['ID'];
        }
    }
}
