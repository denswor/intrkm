<?php

/**
 * Пост процессинг после выгрузки товаров из 1С
 */

class AB_CML_Handler
{
    /**
     * @static Обработка после выгрузки
     * @param $file
     */
    public static function PostProcess($file)
    {

        set_time_limit(900);

        // сначала выгружаем все марки авто в инфоблок
        AB_CML_Handler::GetMarkaModelXML($file, $xml_marka_model);

        if(!empty($xml_marka_model))
        {
            $doc = new DomDocument();
            $doc->loadXML($xml_marka_model);

            $docXpath = new DOMXPath($doc);
            $propertyNodes = $docXpath->query("//ВариантыЗначений/ВариантЗначения");

            foreach($propertyNodes as $propertyNode)
            {
                $arData = array();
                foreach($propertyNode->childNodes as $propertyNodeElement)
                {
                    $arData[$propertyNodeElement->nodeName] = $propertyNodeElement->nodeValue;
                }

                AB_CML_Handler::ProcessCar($arData);
            }
        }
        else
        {
            AddMessage2Log('No xml found');
        }

        $catalog_id = AB_CML_Handler::GetCatalogID($file);
        AB_CML_Handler::SetCatalogPropertyNames($catalog_id);
        AB_CML_Handler::ProcessManufacturers($catalog_id);
        AB_CML_Handler::SetPriceSortingProperties($catalog_id);
        AB_CML_Handler::UpdateFilterProperties($catalog_id);
        AB_CML_Handler::SetAllCarsProperty($catalog_id);

        AB_CML_Handler::ConvertLinkedElements($catalog_id, 'DONTFORGETTOBUY1C', 'DONT_FORGET_TO_BUY');
        AB_CML_Handler::ConvertLinkedElements($catalog_id, 'ALSOBUY1C', 'ALSO_BUY');

        BXClearCache(true, '/');

        // выгрузка в маркет
        //$cmd = "php -c /usr/local/zend/etc2 {$_SERVER['DOCUMENT_ROOT']}/bitrix/php_interface/include/catalog_export/cron_frame.php 1";
        //`$cmd`;

    }

    /**
     * @static Получение участка XML, в котором находятся марки авто
     * @param $file
     * @param $xml
     */
    public static function GetMarkaModelXML($file, &$xml)
    {
        $doc = new DomDocument();
        $doc->load($file);

        $docXpath = new DOMXPath($doc);

        $propertyNodes = $docXpath->query("/КоммерческаяИнформация/Классификатор/Свойства/Свойство");

        for($i = 0; $i < $propertyNodes->length; $i++) // итерация по свойствам
        {

            $in_property = false; // показывает, находимся ли мы в нужном свойстве

            $propertyElements = $propertyNodes->item($i)->childNodes;

            for($j = 0; $j < $propertyElements->length; $j++) // итерация по элементам внутри свойства
            {
                if($propertyElements->item($j)->nodeName == 'Ид')
                {
                    if($propertyElements->item($j)->nodeValue == '#SvazkaMarkaModel')
                    {
                        // нужная ветка
                        $propertyNodeID = $i;
                        $in_property = true;
                    }
                    else
                    {
                        // точно не то, идем к следующему свойству
                        continue(2);
                    }
                }
                else if($propertyElements->item($j)->nodeName == 'ТипыЗначений' && $in_property)
                {
                    $xml = $propertyElements->item($j)->ownerDocument->saveXML($propertyElements->item($j));
                }

            }
        }
    }

    /**
     * @static Добавление машины в инфоблок
     * @param $arData
     */
    public static function ProcessCar(&$arData)
    {
        if( !empty($arData['Ид']) && !empty($arData['Значение']) && !empty($arData['ИдПодчинен']) && !empty($arData['ЗначениеПодчинен']) )
        {

            if(CModule::IncludeModule('iblock'))
            {

                // есть ли секция (марка) с таким ид
                $sectionObject = new CIBlockSection();

                $resSection = $sectionObject->GetList(
                    array('SORT' => 'ASC'),
                    array(
                        '=IBLOCK_ID' => CARS_IBLOCK,
                        '=XML_ID' => $arData['ИдПодчинен'],
                        '=DEPTH_LEVEL' => 1
                    )
                );

                $sectionID = 0;

                if($arSection = $resSection->Fetch())
                {
                    // такая секция есть, а название у нее поменялось?
                    if($arSection['NAME'] !=  $arData['ЗначениеПодчинен'])
                    {
                        // новое значение сохраняем
                        $sectionObject->Update($arSection['ID'], array('NAME' => $arData['ЗначениеПодчинен']));
                    }

                    $sectionID = $arSection['ID'];
                }
                else
                {
                    // раздела (марки) нет, добавляем
                    $sectionID = $sectionObject->Add(array(
                        'NAME' => $arData['ЗначениеПодчинен'],
                        'XML_ID' => $arData['ИдПодчинен'],
                        'IBLOCK_ID' => CARS_IBLOCK
                    ));
                }

                if($sectionID > 0)
                {
                    // работаем с моделью, алгоритм аналогичный
                    $elementObject = new CIBlockElement();
                    $resElement = $elementObject->GetList(
                        array('SORT' => 'ASC'),
                        array(
                            '=IBLOCK_ID' => CARS_IBLOCK,
                            '=XML_ID' => $arData['Ид']
                        ),
                        false,
                        false,
                        array('ID', 'IBLOCK_ID', 'NAME', 'IBLOCK_SECTION_ID')
                    );

                    if($arElement = $resElement->GetNext(true,false))
                    {

                        if( ($arElement['NAME'] != $arData['Значение']) || ($arElement['IBLOCK_SECTION_ID'] != $sectionID) )
                        {
                            $elementObject->Update($arElement['ID'], array(
                                'NAME' => $arData['Значение'],
                                'IBLOCK_SECTION_ID' => $sectionID
                            ));
                        }
                    }
                    else
                    {
                        $elementObject->Add(array(
                            'IBLOCK_ID' => CARS_IBLOCK,
                            'NAME' => $arData['Значение'],
                            'IBLOCK_SECTION_ID' => $sectionID,
                            'XML_ID' => $arData['Ид']
                        ));
                    }

                }
            }
        }
    }

    /**
     * @description Добавление производителей в из списка инфоблока каталога, в отдельный инфоблок производителей
     */
    public static function ProcessManufacturers($catalog_id)
    {
        $success_count = 0;
        $updated_count = 0;

        // обработка производителей, добавление в инфоблок
        if(CModule::IncludeModule('iblock'))
        {
            $res = CIBlockProperty::GetList(
                array(),
                array('CODE' => 'MANUFACTURER', 'IBLOCK_ID' => $catalog_id)
            );

            if($arProp = $res->Fetch()) // свойство-список
            {
                $resPropEnum = CIBlockPropertyEnum::GetList(array("SORT" => "ASC"), array("PROPERTY_ID" => $arProp['ID']) );
                while($arPropEnum = $resPropEnum->Fetch()) // список значений списка
                {
                    if(!empty($arPropEnum['VALUE'])) // мало ли опять какая херня с этим битриксом
                    {
                        // есть ли в ИБ Производителей запись с таким external_id
                        $resManufacturer = CIBlockElement::GetList(
                            array('SORT' => 'ASC'),
                            array(
                                'IBLOCK_ID' => MANUFACTURER_IBLOCK_ID,
                                'EXTERNAL_ID' => $arPropEnum['EXTERNAL_ID']
                            ),
                            false,
                            false,
                            array('ID', 'IBLOCK_ID')
                        );

                        $cnt = $resManufacturer->SelectedRowsCount();

                        if($cnt == 0)
                        {
                            // добавление записи в ИБ Производителей
                            $arFields = array(
                                'IBLOCK_SECTION_ID' => FALSE,
                                'IBLOCK_ID' => MANUFACTURER_IBLOCK_ID,
                                'NAME' => $arPropEnum['VALUE'],
                                'EXTERNAL_ID' => $arPropEnum['EXTERNAL_ID'],
                                'ACTIVE' => 'Y',
                                'CODE' => translit($arPropEnum['VALUE'])
                            );

                            $el = new CIBlockElement;
                            $id = $el->Add($arFields);

                            if($id > 0)
                            {
                                $success_count++;
                            }
                            else
                            {
                                // пробуем другой символьный код, возможно текущий код уже присутствует
                                $arFields['CODE'] = translit($arPropEnum['VALUE'], true);

                                $id = $el->Add($arFields);

                                if($id > 0)
                                {
                                    $success_count++;
                                }
                                else
                                {
                                    // все плохо
                                    AddMessage2Log($el->LAST_ERROR);
                                }
                            }

                            unset($el);

                        }
                        else
                        {
                            // изменение названия производителя
                            $arFields = array(
                                'NAME' => $arPropEnum['VALUE'],
                            );

                            if($arManufacturer = $resManufacturer->Fetch())
                            {
                                $el = new CIBlockElement;
                                if($el->Update($arManufacturer['ID'], $arFields))
                                {
                                    $updated_count++;
                                }
                                else
                                {
                                    AddMessage2Log($el->LAST_ERROR);
                                }

                            }


                        }
                    }

                }

            }

        }

        AddMessage2Log("MANUF: $success_count added , $updated_count updated");
    }

    /**
     * @static
     * Получает ИД Каталога, в который шла выгрузка
     */
    public static function GetCatalogID($file)
    {
        $doc = new DomDocument();
        $doc->load($file);

        $docXpath = new DOMXPath($doc);

        $nodes = $docXpath->query("/КоммерческаяИнформация/Классификатор/Ид");

        foreach($nodes as $node)
        {
            $xml_id = $node->nodeValue;
        }

        if(!empty($xml_id))
        {
            if(CModule::IncludeModule('iblock'))
            {
                $resIblock = CIBlock::GetList(
                    array('SORT' => 'ASC'),
                    array('=XML_ID' => $xml_id )
                );

                if($arIblock = $resIblock->Fetch())
                {
                    return $arIblock['ID'];
                }
            }
        }
    }

    public static function SetCatalogPropertyNames($catalog_id)
    {
        if($catalog_id <= 0) return;

        $arChange = array(
            'Код' => 'ID',
            'ИмяКартинки' => 'PICTURE',
            'Страна' => 'COUNTRY',
            'ДатаОбновления' => 'UPDATE_DATE',
            'Модели' => 'MODEL',
            'Производитель' => 'MANUFACTURER'
        );

        if(CModule::IncludeModule('iblock'))
        {
            $propertyObject = new CIBlockProperty;
            $rsProperty = $propertyObject->GetList(
                array(),
                array('IBLOCK_ID' => $catalog_id)
            );

            while($arProperty = $rsProperty->Fetch())
            {
                if(empty($arProperty['CODE']))
                {
                    if(array_key_exists($arProperty['NAME'], $arChange))
                    {
                        $arProperty['CODE'] = $arChange[$arProperty['NAME']];
                        $propertyObject->Update($arProperty['ID'], $arProperty);
                    }
                    else
                    {
                        $arProperty['CODE'] = strtoupper(translit($arProperty['NAME']));
                        $propertyObject->Update($arProperty['ID'], $arProperty);
                    }
                }
            }
        }
    }

    /**
     * Устанавливает свойства PROPERTY_PRICE_ORDER_ASC / PROPERTY_PRICE_ORDER_DESC
     * @static
     * @param $catalog_id
     */
    public static function SetPriceSortingProperties($catalog_id)
    {
        CModule::IncludeModule('iblock');
        CModule::IncludeModule('catalog');

        $base_price_id = GetBasePriceID();

        if($base_price_id > 0)
        {
            $res = CIBlockElement::GetList(
                array('ID' => 'ASC'),
                array(
                    'IBLOCK_ID' => $catalog_id
                ),
                false,
                false,
                array('ID', 'IBLOCK_ID')
            );

            while($arRes = $res->GetNext(true,false))
            {

                $resPrice = CPrice::GetList(
                    array(),
                    array(
                        "PRODUCT_ID" => $arRes['ID'],
                        "CATALOG_GROUP_ID" => $base_price_id
                    )
                );

                $price = 0;

                if($arPrice = $resPrice->Fetch())
                {
                    if($arPrice['PRICE'] > 0) $price = $arPrice['PRICE'];
                }

                $price_order_asc = 0;
                $price_order_desc = 0;

                if($price > 0)
                {
                    $price_order_asc = $price;
                    $price_order_desc = $price;
                }
                else
                {
                    $price_order_asc = 1000000;
                    $price_order_desc = 0;
                }

                CIBlockElement::SetPropertyValuesEx($arRes['ID'], $arRes['IBLOCK_ID'], array( 'PRICE_ORDER_ASC' => $price_order_asc, 'PRICE_ORDER_DESC' => $price_order_desc ));

            }
        }
    }

    public static function UpdateFilterProperties($iblock_catalog)
    {
        CModule::IncludeModule('iblock');

        $resFilters = CIBlockElement::GetList(
            array(),
            array("IBLOCK_ID"=>FILTER_PROPERTIES_IBLOCK)
        );

        while($obF = $resFilters->GetNextElement())
        {
            $filterFields = $obF->GetFields();
            $filterProperties = $obF->GetProperties();

            $SECTIONS = array();

            // очищаем записи
            CIBlockElement::SetPropertyValuesEx($filterFields['ID'], FILTER_PROPERTIES_IBLOCK, array('SECTIONS_CODE' => '') );

            // список записей каталога, в которых не пустое свойство
            $resCatalog = CIBlockElement::GetList(
                array(),
                array("IBLOCK_ID"=>$iblock_catalog),
                false,
                false,
                array('ID', 'IBLOCK_ID', "IBLOCK_SECTION_ID", "PROPERTY_{$filterProperties['PROPERTY_CODE']['VALUE']}")
            );

            while($obC = $resCatalog->GetNext() )
            {

                // если оно не пустое, то следует проверить, присутствует ли данный section_code в массиве
                if($obC["IBLOCK_SECTION_ID"]>0 && ($obC['PROPERTY_'.$filterProperties['PROPERTY_CODE']['VALUE'].'_ENUM_ID']>0 || !empty($obC['PROPERTY_'.$filterProperties['PROPERTY_CODE']['VALUE'].'_VALUE']) ) && !in_array($obC["IBLOCK_SECTION_ID"], $SECTIONS))
                {
                    $SECTIONS[] = $obC["IBLOCK_SECTION_ID"];
                }
            }

            CIBlockElement::SetPropertyValuesEx($filterFields['ID'], FILTER_PROPERTIES_IBLOCK, array('SECTIONS_CODE' => $SECTIONS) );

        }
    }


    /**
     * Из 1С приходят множественные свойства, в которых указаны UID товаров. Функция конвертирует строковые UID (property_original)
     * в ссылки на ID элементов и засывает их в свойство $property
     * @static
     * @param $catalog_id код множественного свойства с привязкой к элементам ИБ
     * @param $property_original код множественного свойства, в которое выгружается список UID из 1с
     * @param $property
     */
    public static function ConvertLinkedElements($catalog_id, $property_original, $property)
    {
        CModule::IncludeModule('iblock');

        if(!$catalog_id || empty($property_original) || empty($property)) return false;

        // проход по всем элементам, у которых задано свойство $property_original
        $resElements = CIBlockElement::GetList(
            array('SORT' => 'ASC'),
            array(
                'IBLOCK_ID' => $catalog_id,
                '!PROPERTY_'.$property_original => false
            )
        );

        while($resElement = $resElements->GetNextElement())
        {
            $elementFields = $resElement->GetFields();
            $elementProperties = $resElement->GetProperties();

            if(is_array($elementProperties[$property_original]['VALUE']))
            {

                $elements_id = array();

                foreach($elementProperties[$property_original]['VALUE'] as $xml_id)
                {
                    // получение ID элемента по его XML_ID
                    if($id = CIBlockElementAB::GetIDByXMLID($xml_id))
                    {
                        $elements_id[] = $id;
                    }
                }

                if(count($elements_id) > 0)
                {
                    CIBlockElement::SetPropertyValuesEx($elementFields['ID'], $elementFields['IBLOCK_ID'], array( $property => $elements_id ));
                }

            }

        }


    }

    public static function GetExportStatus()
    {
        global $DB;

        $res = $DB->Query("select value from ab_cml_export where code='export_complete'");
        if($row = $res->Fetch())
        {
            return $row['value'];
        }

        return false;

    }

    public static function SetExportStatus($status)
    {
        global $DB;
        $status = intval($status);
        $DB->Query("update ab_cml_export set value='$status' where code='export_complete' ");
    }

    public static function SetAllCarsProperty($catalog_id, $section_id = false)
    {
        if(CModule::IncludeModule('iblock'))
        {
            $el = new CIBlockElement;

            // есть ли в этом разделе хоть 1 элемент, у которого свойство MODEL не false
            $cnt = CIBlockElement::GetList(
                array('SORT' => 'ASC'),
                array(
                    'IBLOCK_ID' => $catalog_id,
                    'SECTION_ID' => $section_id,
                    '!PROPERTY_MODEL' => false
                ),
                true
            );

            $value = 0;
            if($cnt == 0) $value = 1; // нет элементов с MODEL, все элементы этого раздела объявляются универсальными

            $res = CIBlockElement::GetList(
                array('ID' => 'ASC'),
                array(
                    'IBLOCK_ID' => $catalog_id,
                    'SECTION_ID' => $section_id,
                ),
                false,
                false,
                array('ID', 'IBLOCK_ID')
            );

            while($arRes = $res->GetNext(true,false))
            {
                CIBlockElement::SetPropertyValuesEx($arRes['ID'], $arRes['IBLOCK_ID'], array('ALLCARS' => $value));

                if(!empty($el->LAST_ERROR))
                {
                    print $el->LAST_ERROR; die;
                }
            }

            // все подразделы подлежат рекурсивному проходу
            $resSections = CIBlockSection::GetList(
                array('ID' => 'ASC'),
                array('IBLOCK_ID' => $catalog_id, 'SECTION_ID' => $section_id)

            );

            while($arSection = $resSections->GetNext())
            {
                self::SetAllCarsProperty($catalog_id, $arSection['ID']);
            }


        }
    }


}



