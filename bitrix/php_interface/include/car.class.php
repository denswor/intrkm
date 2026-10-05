<?php

/**
 * Синхронизируем значения переменной сессии UF_CODE и свойства пользователя после логина
 */

AddEventHandler("main", "OnAfterUserLogin", array("car", "synchronize"));
AddEventHandler("main", "OnAfterUserAuthorize", array("car", "synchronize"));


class car
{

    /**
     * Получает марку авто, выбранную пользователем. Данные просматриваются в приоритете: польз. свойство, данные сессии
     * В случае успеха возвращает объект carInfo
     * В случае отсутствия результата возвращает false
     */
    public static function getUserCar()
    {
        global $USER;

        if($USER->IsAuthorized())
        {
            $rsUser = CUser::GetByID($USER->GetID());
            $arUser = $rsUser->Fetch();

            if($arUser['UF_CAR'] > 0)
            {
                return car::getCarInfo($arUser['UF_CAR']);
            }
            else if($_SESSION['UF_CAR'] > 0) return car::getCarInfo($_SESSION['UF_CAR']);
        }
        else
        {
            if($_SESSION['UF_CAR'] > 0) return car::getCarInfo($_SESSION['UF_CAR']);
        }

        return false;
    }

    public static function getUserCarMarka()
    {
        global $USER;
        if($USER->IsAuthorized())
        {
            $rsUser = CUser::GetByID($USER->GetID());
            $arUser = $rsUser->Fetch();
            if($arUser['UF_MARKA'] > 0)
            {
                return car::getCarMarkaInfo($arUser['UF_MARKA']);
            }
            else if($_SESSION['UF_MARKA'] > 0) return car::getCarMarkaInfo($_SESSION['UF_MARKA']);
        }
        else
        {
            if($_SESSION['UF_MARKA'] > 0) return car::getCarMarkaInfo($_SESSION['UF_MARKA']);
        }
        return false;
    }

    public static function setUserCar($car_id)
    {
        global $USER;

        if($USER->IsAuthorized())
        {
            $USER->Update($USER->GetID(), array('UF_CAR' => $car_id));
        }

        if($car_id == 0)
        {
            unset($_SESSION['UF_CAR']);
        }
        else
        {
            $_SESSION['UF_CAR'] = $car_id;
        }
    }

    /*марка автомобиля в профиль пользователя*/
    public static function setUserCarMarka($marka_id)
    {
        global $USER;

        if($USER->IsAuthorized())
        {
            $USER->Update($USER->GetID(), array('UF_MARKA' => $marka_id));
        }

        if($marka_id == 0)
        {
            unset($_SESSION['UF_MARKA']);
        }
        else
        {
            $_SESSION['UF_MARKA'] = $marka_id;
        }
    }

    public static function clearUserCar()
    {
        car::setUserCar(0);
    }

    public static function getCarMarkaInfo($marka_id){
        if(CModule::IncludeModule('iblock')){
            $resSection = CIBlockSection::GetList(
                array(),
                array('IBLOCK_ID' => CARS_IBLOCK, 'ID' => $marka_id )
            );
            if($arSection = $resSection->Fetch())
            {
                    $markaInfo = new markainfo();
                    $markaInfo->id = $arSection['ID'];
                    $markaInfo->name = $arSection['NAME'];
                    $markaInfo->xml_id = $arSection['XML_ID'];
            }
            return $markaInfo;
        }
        return false;
    }

    public static function getCarInfo($car_id)
    {
        if(CModule::IncludeModule('iblock'))
        {
            $res = CIBlockElement::GetList(
                array('SORT' => 'ASC'),
                array(
                    '=IBLOCK_ID' => CARS_IBLOCK,
                    '=ID' => $car_id
                ),
                false,
                false,
                array('ID', 'IBLOCK_ID', 'NAME', 'IBLOCK_SECTION_ID', 'XML_ID')
            );

            if($arCar = $res->GetNext(true,false))
            {

                $carInfo = new carInfo();
                $carInfo->id = $arCar['ID'];
                $carInfo->model = $arCar['NAME'];
                $carInfo->name = $arCar['NAME'];
                $carInfo->xml_id = $arCar['XML_ID'];


                if($arCar['IBLOCK_SECTION_ID'] > 0)
                {
                    $resSection = CIBlockSection::GetList(
                        array(),
                        array('IBLOCK_ID' => CARS_IBLOCK, 'ID' => $arCar['IBLOCK_SECTION_ID'] )
                    );

                    if($arSection = $resSection->Fetch())
                    {
                        $carInfo->marka = $arSection['NAME'];
                        $carInfo->name = $arSection['NAME'].' '.$carInfo->name;
                    }
                }

                return $carInfo;
            }
        }

        return false;
    }

    public static function synchronize()
    {
        /** @var CUser $USER */
        global $USER;

        $car_id = intval($_SESSION['UF_CAR']);

        // a little bit of indian code
        if(!($USER instanceof CUser)) return;

        $rsUser = CUser::GetByID($USER->GetID());
        $arUser = $rsUser->Fetch();

        if($car_id > 0)
        {
            car::setUserCar($car_id);
        }
        else
        {
            if($arUser['UF_CAR'] > 0)
            {
                car::setUserCar($arUser['UF_CAR']);
            }
        }

        if(isset($_SESSION['UF_TUNING']))
        {
            car::setTuningStatus($_SESSION['UF_TUNING']);
        }
        else
        {
            car::setTuningStatus($arUser['UF_TUNING']);
        }

    }

    public static function getModelPropertyID($model)
    {
        if(CModule::IncludeModule('iblock'))
        {
            $car = car::getCarInfo($model);
            if(is_object($car))
            {
                $resProperty = CIBlockPropertyEnum::GetList(
                    array(),
                    array('XML_ID' => $car->xml_id)
                );

                if($arProperty = $resProperty->Fetch())
                {
                    return $arProperty['ID'];
                }
            }
        }

        return 0;
    }

    public static function getModelPropertyMarkaID($marka)
    {
        if(CModule::IncludeModule('iblock'))
        {
            $carmarka = car::getCarMarkaInfo($marka);
            if(is_object($carmarka))
            {
                $resProperty = CIBlockPropertyEnum::GetList(
                    array(),
                    array('CODE' => 'MARKA', 'XML_ID' => $carmarka->xml_id)
                );

                if($arProperty = $resProperty->Fetch())
                {
                    return $arProperty['ID'];
                }
            }
        }

        return 0;
    }


    // обработка данных тюнинга
    public static function getTuningStatus()
    {
        global $USER;

        if($USER->IsAuthorized())
        {
            $rsUser = CUser::GetByID($USER->GetID());
            $arUser = $rsUser->Fetch();

            return ($arUser['UF_TUNING'] > 0);
        }
        else
        {
            return ($_SESSION['UF_TUNING'] > 0);
        }

        return false;
    }

    public static function setTuningStatus($value)
    {
        global $USER;

        $value ? $value = 1 : $value = 0;

        if($USER->IsAuthorized())
        {
            $USER->Update($USER->GetID(), array('UF_TUNING' => $value));
        }

        $_SESSION['UF_TUNING'] = $value;
    }


    // обработка данных опт
    public static function getOptStatus()
    {
        global $USER;

        if($USER->IsAuthorized())
        {
            $rsUser = CUser::GetByID($USER->GetID());
            $arUser = $rsUser->Fetch();

            return ($arUser['UF_ONLYOPT'] > 0);
        }
        else
        {
            return ($_SESSION['UF_ONLYOPT'] > 0);
        }

        return false;
    }

    public static function setOptStatus($value)
    {
        global $USER;

        $value ? $value = 1 : $value = 0;

        if($USER->IsAuthorized())
        {
            $USER->Update($USER->GetID(), array('UF_ONLYOPT' => $value));
        }

        $_SESSION['UF_ONLYOPT'] = $value;
    }
}

class carInfo
{
    var $id = 0;
    var $model = '';
    var $marka = '';
    var $name = '';
    var $xml_id = '';
}
class markaInfo
{
    var $id = 0;
    var $name = '';
    var $xml_id = '';
}
