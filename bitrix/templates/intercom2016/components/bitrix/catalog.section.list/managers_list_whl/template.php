<?foreach($arResult['SECTIONS'] as $arSection):?>
    <? if(empty($arSection['MANAGERS'])) continue ?>

    <div class="managers_opt_block content_container">
        <h2><?=$arSection['NAME']?></h2>

        <ul class="manager_list">

            <? foreach($arSection['MANAGERS'] as $manager):?>
			<li class="item">
                <h3 title="<?=$manager['NAME']?>"><?=TruncateText($manager['NAME'], 60)?></h3>
				<div class="image">
					<span style="background-image:url(<?=$manager['PREVIEW_PICTURE']['src']?>);"></span>
					<!--a href="#" class="btn" onClick="return ShowPopUpForm('Вопрос: <?=$manager['NAME']?>');">Задать вопрос</a-->
				</div>
                <ul class="manager_contacts">

                    <? if(!empty($manager['PROPERTIES']['PHONE']['VALUE'])):?>
                    <li>Телефон:<br><span><?=$manager['PROPERTIES']['PHONE']['VALUE']?></span></li>
                    <? endif;?>

                    <? if(!empty($manager['PROPERTIES']['EMAIL']['VALUE'])):?>
                    <li>Почта:<br><span><?=$manager['PROPERTIES']['EMAIL']['VALUE']?></span></li>
                    <? endif;?>

                    <? if(!empty($manager['PROPERTIES']['SKYPE']['VALUE'])):?>
                    <li><img class="icon icon_skype" src="/bitrix/templates/interkoml/images/icon_contacts_manager_skype.png" width="16" height="16" alt="Skype"> <?=$manager['PROPERTIES']['SKYPE']['VALUE']?></li>
                    <? endif;?>

                    <? if(!empty($manager['PROPERTIES']['ICQ']['VALUE'])):?>
                    <li><img class="icon icon_icq" src="/bitrix/templates/interkoml/images/icon_contacts_manager_icq.png" width="16" height="16" alt="Icq"> <?=$manager['PROPERTIES']['ICQ']['VALUE']?></li>
                    <? endif;?>

                </ul>
				<div class="clearfix"></div>
            </li>
			<? endforeach;?>

        </ul>
		<div class="clearfix"></div>
    </div>

<?endforeach;?>