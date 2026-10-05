<?php

/* создание символьных кодов в каталоге */
AddEventHandler("iblock", "OnBeforeIBlockElementAdd", array("codeCreator", "OnBeforeIBlockElementAddHandler") );
AddEventHandler("iblock", "OnBeforeIBlockElementUpdate", array("codeCreator", "OnBeforeIBlockElementUpdateHandler") );

AddEventHandler("iblock", "OnBeforeIBlockSectionAdd", array("codeCreator", "OnBeforeIBlockSectionAddHandler") );
AddEventHandler("iblock", "OnBeforeIBlockSectionUpdate", array("codeCreator", "OnBeforeIBlockElementUpdateHandler") );



class codeCreator
{
    public static function OnBeforeIBlockElementAddHandler(&$arFields)
    {
        if(in_array($arFields['IBLOCK_ID'], codeCreator::GetCatalogIblocks()))
        {
            if (!empty($arFields["NAME"]) && empty($arFields["CODE"]))
            {
                $code = codeCreator::translit($arFields["NAME"]);

                // есть ли дубликат
                while( codeCreator::DuplicateByCodeExists($code, $arFields['IBLOCK_ID']) )
                {
                    $code .= '-'.rand(100,999);
                }

                $arFields["CODE"] = $code;
            }
        }
    }

    public static function OnBeforeIBlockElementUpdateHandler(&$arFields)
    {
        if(in_array($arFields['IBLOCK_ID'], codeCreator::GetCatalogIblocks()))
        {
            // если поле задано и пустое - не разрешаем обновление
            if(array_key_exists('CODE', $arFields) && empty($arFields['CODE']))
            {
                global $APPLICATION;
                $APPLICATION->throwException("Незаполнено поле с символьным кодом");
                return false;
            }
        }
    }

    /* ---------------------------- */

    public static function OnBeforeIBlockSectionAddHandler(&$arFields)
    {
        if(in_array($arFields['IBLOCK_ID'], codeCreator::GetCatalogIblocks()))
        {
            if (!empty($arFields["NAME"]) && empty($arFields["CODE"]))
            {
                $code = codeCreator::translit($arFields["NAME"]);

                // есть ли дубликат
                while( codeCreator::DuplicateSectionByCodeExists($code, $arFields['IBLOCK_ID']) )
                {
                    $code .= '-'.rand(100,999);
                }

                $arFields["CODE"] = $code;
            }
        }
    }

    /* ---------------------------- */

    public static function DuplicateByCodeExists($code, $iblock_id)
    {
        CModule::IncludeModule('iblock');

        $cnt = CIBlockElement::GetList(
            array('ID' => 'ASC'),
            array(
                '=IBLOCK_ID' => $iblock_id,
                '=CODE' => $code
            ),
            array()
        );

        return ($cnt>0);
    }

    public static function DuplicateSectionByCodeExists($code, $iblock_id)
    {
        CModule::IncludeModule('iblock');

        $cnt = CIBlockSection::GetCount(
            array(
                '=IBLOCK_ID' => $iblock_id,
                '=CODE' => $code
            )
        );

        return ($cnt>0);
    }

    /**
     * Получает массив ИД инфоблоков раздела catalog
     * @return array
     */
    public static function GetCatalogIblocks()
    {
        CModule::IncludeModule('iblock');

        $res = CIBlock::GetList(
            array("ID" => "ASC"),
            array("TYPE" => "CATALOG")
        );

        $ret = array();

        while($arRes = $res->GetNext())
        {
            $ret[] = $arRes['ID'];
        }

        return $ret;
    }

    // функция транслита
    public static function translit($str) {
    	$str = trim ($str);
        $tr = array(
            "А"=>"a","Б"=>"b","В"=>"v","Г"=>"g",
            "Д"=>"d","Е"=>"e","Ё"=>"e","Ж"=>"j","З"=>"z","И"=>"i",
            "Й"=>"y","К"=>"k","Л"=>"l","М"=>"m","Н"=>"n",
            "О"=>"o","П"=>"p","Р"=>"r","С"=>"s","Т"=>"t",
            "У"=>"u","Ф"=>"f","Х"=>"h","Ц"=>"ts","Ч"=>"ch",
            "Ш"=>"sh","Щ"=>"sch","Ъ"=>"","Ы"=>"yi","Ь"=>"",
            "Э"=>"e","Ю"=>"yu","Я"=>"ya","а"=>"a","б"=>"b",
            "в"=>"v","г"=>"g","д"=>"d","е"=>"e","ё"=>"e","ж"=>"j",
            "з"=>"z","и"=>"i","й"=>"y","к"=>"k","л"=>"l",
            "м"=>"m","н"=>"n","о"=>"o","п"=>"p","р"=>"r",
            "с"=>"s","т"=>"t","у"=>"u","ф"=>"f","х"=>"h",
            "ц"=>"ts","ч"=>"ch","ш"=>"sh","щ"=>"sch","ъ"=>"y",
            "ы"=>"yi","ь"=>"","э"=>"e","ю"=>"yu","я"=>"ya",
            " "=>"-","&"=>"","."=>"","/"=>"-","\""=>"","'"=>"",
            ":"=>"-",","=>"","!"=>"","?"=>"",";"=>"","\\"=>"",
            "@"=>"-","№"=>"","«"=>"","»"=>"","#"=>"",
            "*"=>"","("=>"",")"=>"","^"=>"","&"=>"","%"=>"",
            "®"=>"","і"=>"","#"=>"","ё"=>"yo","Ё"=>"yo"," – "=>"-","–"=>""
        );

        $str = strtr($str, $tr);
        $str = strtolower($str);

        //$str = rand(10,99) . '-'. $str;

        // заменям все ненужное нам на "-"
        $str = preg_replace('/\W/', '-', $str);
        $str = preg_replace('/-+/', '-', $str);

        // удаляем начальные и конечные '-'
        $str = trim($str, "-");

        return $str;
    }




}