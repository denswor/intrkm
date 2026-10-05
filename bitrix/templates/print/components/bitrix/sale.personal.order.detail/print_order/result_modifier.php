<?php

foreach($arResult["BASKET"] as $k => $val)
{

    $res = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array(
            'ID' => $val['PRODUCT_ID']
        ),
        false,
        false,
        array('ID', 'IBLOCK_ID', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'PROPERTY_CML2_ARTICLE')
    );

    if($arRes = $res->GetNext(true,false))
    {
        /*if($arRes['PREVIEW_PICTURE'] > 0)
        {
            $arResult["BASKET"][$k]['PICTURE'] = ABResizeImageGet($arRes['PREVIEW_PICTURE'], array('width' => 60));
        }
        elseif($arRes['DETAIL_PICTURE'] > 0)
        {
            $arResult["BASKET"][$k]['PICTURE'] = ABResizeImageGet($arRes['DETAIL_PICTURE'], array('width' => 60));
        }
        else
        {
            $arResult["BASKET"][$k]['PICTURE'] = GetDefaultPicture();
        }*/

        $arResult["BASKET"][$k]['ARTICLE'] = $arRes['PROPERTY_CML2_ARTICLE_VALUE'];
    }

}