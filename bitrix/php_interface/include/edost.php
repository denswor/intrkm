<?php


class ab_edost
{
    public static function edost_calc($to_city, $weight, &$error, &$status)
    {
        global $DB;

        // замены буквы ё на е
        $to_city = str_replace('ё', 'е', $to_city);

        $status = 0;
        /*
         * 0 - был получен хоть какой-то ответ, пусть и пустой
         * 1 -
         *
         */

        if($weight == 0) $weight = 1;
        if(empty($to_city) ||  $weight == 0) return false;

        // вес меньше 1 кг округляется до 100 гр в большую сторону
        // вес более 1 кг округляется до килограмма в большую сторону

        if($weight < 1)
        {
            $weight = ceil($weight*10)/10;
        }
        else
        {
            $weight = ceil($weight);
        }

        $db_res = $DB->Query("select result from ab_edost_cache where city = '".mysql_real_escape_string($to_city)."' and weight='".mysql_real_escape_string($weight)."' and `time` > (now() - INTERVAL 1 MONTH) order by `time` desc ");

        if($row_db = $db_res->Fetch())
        {
            try
            {
                $arRes = unserialize($row_db['result']);
                $arRes = self::convert_array($arRes);
                return $arRes;
            }
            catch(Exception $e)
            {
                $error = "Ошибка десериализации массива из БД";
                return false;
            }

        }


        $shop_id = 1356;
        $shop_passwd = 'Cj1TTpholWWURwmc1rpg70w4vUgEoEph';

        try
        {
            $ch = curl_init();

            // установка URL и других необходимых параметров
            curl_setopt($ch, CURLOPT_URL, "http://www.edost.ru/edost_calc_kln.php");
            curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt ($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_HEADER, 0);

            curl_setopt($ch, CURLOPT_POSTFIELDS, array(
                'id' => $shop_id,
                'p' => $shop_passwd,
                'to_city' => $to_city,
                'weight' => $weight,
                'strah' => 0
            ));

            // загрузка страницы и выдача её браузеру
            $a = curl_exec($ch);

            // завершение сеанса и освобождение ресурсов
            curl_close($ch);

            $xml = simplexml_load_string($a);
            $arRes = self::toArray($xml);

            $DB->Query("insert into ab_edost_cache (city, weight, `time` , result) values ('".mysql_real_escape_string($to_city)."', '".mysql_real_escape_string($weight)."', now(), '".mysql_real_escape_string(serialize($arRes))."') ");

            $arRes = self::convert_array($arRes);
            return $arRes;
        }
        catch(Exception $e)
        {
            $error = $e->getMessage();
            return false;
        }

    }

    public static function toArray($xml) {
        $array = json_decode(json_encode($xml), TRUE);

        foreach ( array_slice($array, 0) as $key => $value ) {
            if ( empty($value) ) $array[$key] = NULL;
            elseif ( is_array($value) ) $array[$key] = self::toArray($value);
        }

        return $array;
    }

    public static function convert_array($arRes)
    {
        $deliveryHandlers = array();

        if($arRes['tarif']['id'] > 0)
        {
            $tmp_tarif = $arRes['tarif'];
            $arRes['tarif'] = array();
            $arRes['tarif'][] = $tmp_tarif;
        }

        if(is_array($arRes['tarif']))
        {
            foreach($arRes['tarif'] as $k => $item)
            {
                $name = $item['company'];
                if(!empty($item['name'])) $name .= " ({$item['name']})";

                empty($item['day']) ? $time = '' : $time = $item['day'];

                // выборка доп данных из ИБ Службы доставки
                if(CModule::IncludeModule('iblock'))
                {
                    $means_pay = '';
                    $get_method = '';
                    $tarif = '';

                    $res = CIBlockElement::GetList(
                        array('SORT' => 'ASC'),
                        array(
                            'ACTIVE' => 'Y',
                            'NAME' => $name,
                            'IBLOCK_ID' => 39
                        ),
                        false,
                        false,
                        array('ID', 'IBLOCK_ID', 'PROPERTY_MEANS_PAY', 'PROPERTY_GET_METHOD', 'PROPERTY_TARIF')
                    );

                    if($arRes = $res->GetNext(true,false))
                    {
                        $means_pay = $arRes['PROPERTY_MEANS_PAY_VALUE'];
                        $get_method = $arRes['PROPERTY_GET_METHOD_VALUE'];
                        $tarif = $arRes['PROPERTY_TARIF_VALUE'];
                    }
                }

                $deliveryHandlers['delivery_'.$item['id']] = array(
                    'SID' => 'delivery_'.$item['id'],
                    'NAME' => $name,
                    'PRICE' => 0,
                    'PRICE_STR' => $item['price'],
                    'TIME' => $time,
                    'MEANS_PAY' => $means_pay,
                    'GET_METHOD' => $get_method,
                    'TARIF' => $tarif
                );
            }
        }

        return $deliveryHandlers;

    }

    public static function get_predefined_data($to_city)
    {
        if(CModule::IncludeModule('iblock') && CModule::IncludeModule('sale'))
        {
            $res = CSaleLocation::GetList(
                array('SORT' => 'ASC'),
                array(
                    'COUNTRY_ID' => 5, /* Россия */
                    'CITY_NAME' => $to_city
                )
            );

            // Если такой город есть в России
            if($res->SelectedRowsCount()>0)
            {

                $handlers['tarif'] = array();

                // производим служб из ИБ Службы доставки
                $res = CIBlockElement::GetList(
                    array('SORT' => 'ASC'),
                    array(
                        'ACTIVE' => 'Y',
                        'IBLOCK_ID' => 39
                    ),
                    false,
                    false,
                    array('ID', 'IBLOCK_ID', 'NAME')
                );

                while($arRes = $res->GetNext(true,false))
                {
                    $handlers['tarif'][] = array(
                        'id' => $arRes['ID'],
                        'company' => $arRes['NAME'],
                    );
                }

                return self::convert_array($handlers);

            }
        }

    }
}