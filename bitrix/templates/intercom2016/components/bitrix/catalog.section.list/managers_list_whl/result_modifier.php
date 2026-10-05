<?php
foreach($arResult['SECTIONS'] as $k => $arItem)
{
    $arFilter = array(
        'ACTIVE' => 'Y',
        'IBLOCK_ID' => $arItem['IBLOCK_ID'],
        'SECTION_ID' => $arItem['ID'],
        'PROPERTY_SHOW_IN_WHL_VALUE' => 'да'
    );

    // если пользователь не оптовик, выводим менеджеров, у которых не заполнено свойство "выводить оптовикам"
    if(!in_array(7, $USER->GetUserGroupArray() ))
    {
        $arFilter['PROPERTY_SHOW_WHL_USERS'] = false;
    }

    $resManagers = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        $arFilter
    );

    while($resManager = $resManagers->GetNextElement())
    {
        $arManager = $resManager->GetFields();
		$arManager['PREVIEW_PICTURE'] = (int)$arManager['PREVIEW_PICTURE'];
        if($arManager['PREVIEW_PICTURE'] > 0)
		{
			$arManager['PREVIEW_PICTURE'] = CFile::ResizeImageGet(
				$arManager['PREVIEW_PICTURE'], 
				array('width' => 164, 'height' => 155)
			);
		}
		else
			$arManager['PREVIEW_PICTURE'] = array('src' => '/bitrix/templates/intercom2016/components/bitrix/catalog.section/block/images/no_photo.png');
			
        $arManager['PROPERTIES'] = $resManager->GetProperties();
        $arResult['SECTIONS'][$k]['MANAGERS'][] = $arManager;
    }
}
?>