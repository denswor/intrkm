<?

CModule::IncludeModule('iblock');

class ABCIBlockCMLImport extends CIBlockCMLImport
{
    function ImportElements($start_time, $interval)
    {
        global $DB;

        $counter = array(
            "ADD" => 0,
            "UPD" => 0,
            "DEL" => 0,
            "DEA" => 0,
            "ERR" => 0,
            "CRC" => 0,
        );
        if($this->next_step["XML_ELEMENTS_PARENT"])
        {
            $obElement = new CIBlockElement();
            $obElement->CancelWFSetMove();
            $bWF = CModule::IncludeModule("workflow");
            $rsParents = $this->_xml_file->GetList(
                array("ID" => "asc"),
                array("PARENT_ID" => $this->next_step["XML_ELEMENTS_PARENT"], ">ID" => $this->next_step["XML_LAST_ID"]),
                array("ID", "LEFT_MARGIN", "RIGHT_MARGIN")
            );
            while($arParent = $rsParents->Fetch())
            {
                $counter["CRC"]++;

                $arXMLElement = $this->_xml_file->GetAllChildrenArray($arParent);
                if(!$this->next_step["bOffer"] && $this->use_offers)
                {
                    $p = strrpos($arXMLElement[GetMessage("IBLOCK_XML2_ID")], "#");
                    if($p !== false)
                        continue;
                }
                if(array_key_exists(GetMessage("IBLOCK_XML2_STATUS"), $arXMLElement) && ($arXMLElement[GetMessage("IBLOCK_XML2_STATUS")] == GetMessage("IBLOCK_XML2_DELETED")))
                {
                    $ID = $this->GetElementByXML_ID($this->next_step["IBLOCK_ID"], $arXMLElement[GetMessage("IBLOCK_XML2_ID")]);
                    if($ID && $obElement->Update($ID, array("ACTIVE"=>"N"), $bWF))
                    {
                        if($this->use_offers)
                            $this->ChangeOffersStatus($ID, "N", $bWF);
                        $counter["DEA"]++;
                    }
                    else
                    {
                        $counter["ERR"]++;
                    }
                }
                else
                {
                    if($this->next_step["bOffer"] && !$this->use_offers)
                    {
                        $ID = $this->ImportElementPrices($arXMLElement, $counter, $bWF);
                    }
                    else
                    {
                        $ID = $this->ImportElement($arXMLElement, $counter, $bWF, $arParent);
                    }

                }

                if($ID)
                    $this->_xml_file->Add(array("PARENT_ID" => 0, "LEFT_MARGIN" => $ID));

                $this->next_step["XML_LAST_ID"] = $arParent["ID"];

                if($interval > 0 && (time()-$start_time) > $interval)
                    break;
            }
        }
        $this->CleanTempFiles();
        return $counter;
    }

    function ImportElementPrices($arXMLElement, &$counter, $bWF)
    {
        AddMessage2Log(print_r($arXMLElement, 1));

        $arElement = array(
            "ID" => 0,
            "XML_ID" => $arXMLElement[GetMessage("IBLOCK_XML2_ID")],
        );

        $obElement = new CIBlockElement;
        $rsElement = $obElement->GetList(
            Array("ID"=>"asc"),
            Array("=XML_ID" => $arElement["XML_ID"], "IBLOCK_ID" => $this->next_step["IBLOCK_ID"]),
            false, false,
            Array("ID", "TMP_ID", "ACTIVE", "IBLOCK_ID")
        );

        if($arDBElement = $rsElement->Fetch())
        {
            $arElement["ID"] = $arDBElement["ID"];

            if(isset($arXMLElement['СтатусТоварВПути']))
            {
                $enroute_status = 0;
                if($arXMLElement['СтатусТоварВПути'] == 'Истина') $enroute_status = 1;

                CIBlockElement::SetPropertyValuesEx($arDBElement['ID'], $arDBElement['IBLOCK_ID'], array('ENROUTE_STATUS' => $enroute_status));
            }

            if(isset($arXMLElement[GetMessage("IBLOCK_XML2_PRICES")]))
            {//Collect price information for future use
                $arElement["PRICES"] = array();
                foreach($arXMLElement[GetMessage("IBLOCK_XML2_PRICES")] as $key=>$price)
                {
                    if(isset($price[GetMessage("IBLOCK_XML2_PRICE_TYPE_ID")]) && array_key_exists($price[GetMessage("IBLOCK_XML2_PRICE_TYPE_ID")], $this->PRICES_MAP))
                    {
                        $price["PRICE"] = $this->PRICES_MAP[$price[GetMessage("IBLOCK_XML2_PRICE_TYPE_ID")]];
                        $arElement["PRICES"][] = $price;
                    }
                }

                $arElement["DISCOUNTS"] = array();
                if(isset($arXMLElement[GetMessage("IBLOCK_XML2_DISCOUNTS")]))
                {
                    foreach($arXMLElement[GetMessage("IBLOCK_XML2_DISCOUNTS")] as $key=>$discount)
                    {
                        if(
                            isset($discount[GetMessage("IBLOCK_XML2_DISCOUNT_CONDITION")])
                            && $discount[GetMessage("IBLOCK_XML2_DISCOUNT_CONDITION")]===GetMessage("IBLOCK_XML2_DISCOUNT_COND_VOLUME")
                        )
                        {
                            $discount_value = $this->ToInt($discount[GetMessage("IBLOCK_XML2_DISCOUNT_COND_VALUE")]);
                            $discount_percent = $this->ToFloat($discount[GetMessage("IBLOCK_XML2_DISCOUNT_COND_PERCENT")]);
                            if($discount_value > 0 && $discount_percent > 0)
                                $arElement["DISCOUNTS"][$discount_value] = $discount_percent;
                        }
                    }
                }
            }
            if(isset($arXMLElement[GetMessage("IBLOCK_XML2_AMOUNT")]))
                $arElement["QUANTITY"] = $this->ToFloat($arXMLElement[GetMessage("IBLOCK_XML2_AMOUNT")]);
            else
                $arElement["QUANTITY"] = 0;

            if(isset($arElement["PRICES"]) && $this->bCatalog)
            {
                $arProduct = array(
                    "ID" => $arElement["ID"],
                );
                if(isset($arElement["QUANTITY"]))
                    $arProduct["QUANTITY"] = $arElement["QUANTITY"];

                //Get weight from element traits
                $rsWeight = CIBlockElement::GetProperty($this->next_step["IBLOCK_ID"], $arElement["ID"], array(), array("ID"=>$this->PROPERTY_MAP["CML2_TRAITS"]));
                while($arWheight = $rsWeight->Fetch())
                {
                    if($arWheight["DESCRIPTION"] == GetMessage("IBLOCK_XML2_WEIGHT"))
                        $arProduct["WEIGHT"] = $this->ToFloat($arWheight["VALUE"])*1000;
                }

                //Here start VAT handling

                //Check if all the taxes exists in BSM catalog
                $arTaxMap = array();
                $rsTaxProperty = CIBlockElement::GetProperty($this->next_step["IBLOCK_ID"], $arElement["ID"], "sort", "asc", array("CODE" => "CML2_TAXES"));
                while($arTaxProperty = $rsTaxProperty->Fetch())
                {
                    if(
                        strlen($arTaxProperty["VALUE"]) > 0
                        && strlen($arTaxProperty["DESCRIPTION"]) > 0
                        && !array_key_exists($arTaxProperty["DESCRIPTION"], $arTaxMap)
                    )
                    {
                        $arTaxMap[$arTaxProperty["DESCRIPTION"]] = array(
                            "RATE" => $this->ToFloat($arTaxProperty["VALUE"]),
                            "ID" => $this->CheckTax($arTaxProperty["DESCRIPTION"], $this->ToFloat($arTaxProperty["VALUE"])),
                        );
                    }
                }

                //First find out if all the prices have TAX_IN_SUM true
                $TAX_IN_SUM = "Y";
                foreach($arElement["PRICES"] as $key=>$price)
                {
                    if($price["PRICE"]["TAX_IN_SUM"] !== "true")
                    {
                        $TAX_IN_SUM = "N";
                        break;
                    }
                }
                //If there was found not insum tax we'll make shure
                //that all prices has the same flag
                if($TAX_IN_SUM === "N")
                {
                    foreach($arElement["PRICES"] as $key=>$price)
                    {
                        if($price["PRICE"]["TAX_IN_SUM"] !== "false")
                        {
                            $TAX_IN_SUM = "Y";
                            break;
                        }
                    }
                    //Check if there is a mix of tax in sum
                    //and correct it by recalculating all the prices
                    if($TAX_IN_SUM === "Y")
                    {
                        foreach($arElement["PRICES"] as $key=>$price)
                        {
                            if($price["PRICE"]["TAX_IN_SUM"] !== "true")
                            {
                                $TAX_NAME = $price["PRICE"]["TAX_NAME"];
                                if(array_key_exists($TAX_NAME, $arTaxMap))
                                {
                                    $PRICE_WO_TAX = $this->ToFloat($price[GetMessage("IBLOCK_XML2_PRICE_FOR_ONE")]);
                                    $PRICE = $PRICE_WO_TAX + ($PRICE_WO_TAX / 100.0 * $arTaxMap[$TAX_NAME]["RATE"]);
                                    $arElement["PRICES"][$key][GetMessage("IBLOCK_XML2_PRICE_FOR_ONE")] = $PRICE;
                                }
                            }
                        }
                    }
                }
                foreach($arElement["PRICES"] as $key=>$price)
                {
                    $TAX_NAME = $price["PRICE"]["TAX_NAME"];
                    if(array_key_exists($TAX_NAME, $arTaxMap))
                    {
                        $arProduct["VAT_ID"] = $arTaxMap[$TAX_NAME]["ID"];
                        break;
                    }
                }
                $arProduct["VAT_INCLUDED"] = $TAX_IN_SUM;

                CCatalogProduct::Add($arProduct);

                $this->SetProductPrice($arElement["ID"], $arElement["PRICES"], $arElement["DISCOUNTS"]);

                $counter["UPD"]++;
            }
        }

        return $arElement["ID"];
    }
}