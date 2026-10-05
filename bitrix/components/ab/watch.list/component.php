<?php
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

if(!empty($_SESSION['WATCH_LIST']))
{
    if(CModule::IncludeModule('iblock') && CModule::IncludeModule('catalog'))
    {
        foreach($_SESSION['WATCH_LIST'] as $product_id)
        {
            $res = CIBlockElement::GetList(
                array('SORT' => 'ASC'),
                array(
                    'ACTIVE' => 'Y',
                    'ID' => $product_id
                ),
                false,
                false,
                array('ID', 'IBLOCK_ID', 'NAME', 'DETAIL_PAGE_URL', 'DETAIL_PICTURE', 'PREVIEW_PICTURE')
            );

            if($arRes = $res->GetNext(true,false))
            {

                if($arRes['PREVIEW_PICTURE'] > 0)
                {
                    $arRes['PICTURE'] = ABResizeImageGet($arRes['PREVIEW_PICTURE'], array( 'width' => 65, 'height' => 90 ));
                }
                elseif($arRes['DETAIL_PICTURE'] > 0)
                {
                    $arRes['PICTURE'] = ABResizeImageGet($arRes['DETAIL_PICTURE'], array( 'width' => 65, 'height' => 90 ));
                }
                else
                {
                    $arRes['PICTURE'] = GetDefaultPicture();
                }

                $arRes['PRICE'] = CPrice::GetBasePrice($product_id);

                $arResult['ITEMS'][] = $arRes;
            }
        }
    }
}

$this->IncludeComponentTemplate();