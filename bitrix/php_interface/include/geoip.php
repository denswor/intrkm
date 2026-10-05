<?php

AddEventHandler("main", "OnBeforeProlog", array("UserGeo", "OnBeforePrologHandler"));

class UserGeo
{
    public static function OnBeforePrologHandler()
    {
        global $USER;

        $shop_id = 0;
        $city_id = 0;

        if($USER->IsAuthorized())
        {
            $rsUser = $USER->GetByID($USER->GetID());
            $arUser = $rsUser->Fetch();
            $shop_id = $arUser['UF_MY_SHOP'];
            $city_id = $arUser['UF_MY_CITY'];
        }

        if(($shop_id == 0) && $_SESSION['USER_SHOP_ID'] > 0)
        {
            $shop_id = $_SESSION['USER_SHOP_ID'];
        }

        if(($city_id == 0) && $_SESSION['USER_CITY_ID'] > 0)
        {
            $city_id = $_SESSION['USER_CITY_ID'];
        }

        //Город пользователя - Пермь (для дев-версии)
        if ($city_id == "2067")
        {
            $city_id = "675";
            //Жёстко прописываем магазин на ул. Карпинского
            $shop_id = "27618";
        }

		//Горрод пользователя - Уфа (для дев-версии)
		if ($city_id == "1211")
		{
			$city_id = "945";
		}

        // а есть ли такой shop?
        CModule::IncludeModule('iblock');
        if(!CIBlockElement::GetByID($shop_id)) $shop_id = 0;

        if($city_id == 0)
        {
            // определение города по IP
            $city_id = self::GetLocation();

            if($city_id['location_id'] <= 0) $city_id = 161; // челябинск
            else $city_id = $city_id['location_id'];
        }

        if($USER->IsAuthorized() && intval($arUser['UF_MY_CITY']) != $city_id)
        {
            $user = new CUser;
            $fields = Array(
                "UF_MY_CITY" => $city_id
            );

            $user->Update($USER->GetID(), $fields);
        }

        if($shop_id == 0)
        {
            // определяем есть в этом городе магазин
            $shop_id = self::GetClosestShop($city_id);
        }

        $GLOBALS['USER_CITY_ID'] = $_SESSION['USER_CITY_ID'] = $city_id;
        $GLOBALS['USER_SHOP_ID'] = $_SESSION['USER_SHOP_ID'] = $shop_id;
    }

    public static function GetLocation()
    {
        global $DB;

        $ip = self::ip2int($_SERVER['REMOTE_ADDR']);
        $res = $DB->Query("select * from net_city where id in (select city_id from (select * from net_ru where begin_ip<=$ip order by begin_ip desc limit 1) as t where end_ip>=$ip)");

        if($row = $res->Fetch())
        {
            return $row;
        }
        else
        {
            return false;
        }
    }

    public static function GetClosestShop($location)
    {
        // определеляем соответствует ли определенный город какому нибудь из списка, в которых есть магазины
        $rsCities = CIBlockElement::GetList(
            array("SORT" => "ASC"),
            array("IBLOCK_ID" => '7', "ACTIVE" => "Y", "PROPERTY_LOCATION_ID" => $location),
            false,
            false,
            array("ID", "IBLOCK_ID", "NAME")
        );

        if($arCity = $rsCities->GetNext())
            $city = $arCity['ID'];
        else
            return false;

        // ближайший магазин
        $res = CIBlockElement::GetList(
            array('SORT' => 'ASC'),
            array(
                'ACTIVE' => 'Y',
                'IBLOCK_ID' => '8',
                'PROPERTY_CITY' => $city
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

    public static function CompareDistance($a, $b)
    {
        return (float)$a['DISTANCE']*10000 - (float)$b['DISTANCE']*10000;
    }

    public static function ip2int($ip)
    {
        $part = explode(".", $ip);
        $int = 0;
        if (count($part) == 4) {
            $int = $part[3] + 256 * ($part[2] + 256 * ($part[1] + 256 * $part[0]));
        }
        return $int;
    }
}

