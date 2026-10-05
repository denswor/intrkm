<div class="servis">
	<div class="block_h">
		<img class="icon" src="<?=SITE_TEMPLATE_PATH?>/image/15.png" width="24px" height="38px">
		<div class="ser">ЭКСПРЕСС-SERV</div>
	</div>
	<?/*<p>Выберите желаемый сервис и
        в свободной форме опишите
        свое желание, наш менеджер
        свяжется с Вами по указанному
        Вами телефону или напишет
        ответ на указанный вами mail</p>*/?>

	<form action="/express_serv.php" method="post" id="expressForm" name="expressForm">

		<?
			//Кастомизируем текст в блоке экспресс-доставки для Уфы:

			$text_delivery = $arParams['TEXT1'];
			$text_reserve = $arParams['TEXT2'];
			$text_complaint = $arParams['TEXT5'];

			//Меняем текст в блоке ЭКСПРЕСС-SERV для Уфы
			if($_SESSION['USER_CITY_ID'] == '945')
			{
				$text_delivery = "Прошу доставить товар по адресу г.Уфа ул.Революционная, 154";
				$text_reserve = "Прошу зарезервировать АКБ по адресу г.Уфа ул.Революционная, 154";
				$text_complaint = "Не доволен обслуживанием в магазине на Бакалинской: не оперативно отвечали";
			}

			//Меняем текст в блоке ЭКСПРЕСС-SERV для Перми
			if($_SESSION['USER_CITY_ID'] == '675')
			{
				$text_complaint = "Не доволен обслуживанием в магазине на Карпинского: не оперативно отвечали";
			}
		?>

		<?if(!$arParams['WHOLESALE']):?>

			<?if($_SESSION['USER_CITY_ID'] != '675'){?>
				<div class="tovar">
					<input id='esr1' type="radio" name="radio" value='1' data-target="<?=$text_delivery?>"
						   class="comment" checked="checked"><span><label for='esr1'><b>Экспресс-доставка товара</b></label></span>
				</div>
			<?}?>

			<div class="tovar">
				<input id='esr2' type="radio" name="radio"  value='2' data-target="<?=$text_reserve?>" class="comment"><span><label for='esr2'>Зарезервировать товар</label></span>
			</div>

			<?if($_SESSION['USER_CITY_ID'] != '945' && $_SESSION['USER_CITY_ID'] != '675'){?>
				<div class="tovar">
					<input id='esr3' type="radio" name="radio"  value='3' data-target="<?=$arParams['TEXT3']?>"
						   class="comment"><span><label for='esr3'>Записаться в автосервис</label></span>
				</div>
			<?}?>

			<div class="tovar">
				<input id='esr4' type="radio" name="radio"  value='4' data-target="<?=$arParams['TEXT4']?>" class="comment"><span><label for='esr4'>Получить консультацию</label></span>
			</div>

			<div class="tovar">
				<input id='esr5' type="radio" name="radio" data-target="<?=$text_complaint?>"  value='5' class="comment"><span><label for='esr5'>Жалобы</label></span>
			</div>

		<?else:?>

			<?//Кастомизируем вывод блока экспресс-доставки для Перми:?>
			<?if($_SESSION['USER_CITY_ID'] == '675'):?>

				<div class="tovar">
					<input id='esr10' type="radio" name="radio"  value='10' data-target="<?=$arParams['TEXT10']?>" class="comment"><span><label for='esr10'>Получить консультацию</label></span>
				</div>

				<div class="tovar">
					<input id='esr12' type="radio" name="radio"  value='12' data-target="<?=$arParams['TEXT12']?>" class="comment"><span><label for='esr12'>Предложение</label></span>
				</div>

				<div class="tovar">
					<input id='esr11' type="radio" name="radio"  value='11' data-target="<?=$arParams['TEXT11']?>" class="comment"><span><label for='esr11'>Жалобы</label></span>
				</div>

			<?//Для всех остальных:?>
			<?else:?>

				<div class="tovar">
					<input id='esr10' type="radio" name="radio"  value='10' data-target="<?=$arParams['TEXT10']?>" class="comment"><span><label for='esr10'>Получить консультацию</label></span>
				</div>

				<div class="tovar">
					<input id='esr11' type="radio" name="radio"  value='11' data-target="<?=$arParams['TEXT11']?>" class="comment"><span><label for='esr11'>Пожелания и жалобы</label></span>
				</div>

				<div class="tovar">
					<input id='esr12' type="radio" name="radio"  value='12' data-target="<?=$arParams['TEXT12']?>" class="comment"><span><label for='esr12'>Предложение</label></span>
				</div>

			<?endif;?>

		<?endif;?>

		<div class="vopros">
			<textarea name="message" id="text" placeholder="<?=$text_delivery?>"></textarea>
		</div>

		<?

		$rsUser = CUser::GetByID($USER->GetID());
		if($arUser = $rsUser->Fetch())
		{
			$phone = $arUser['EMAIL'];
			if(!empty($arUser['PERSONAL_PHONE'])) $phone = $arUser['PERSONAL_PHONE'];
			if(!empty($arUser['PERSONAL_MOBILE'])) $phone = $arUser['PERSONAL_MOBILE'];
		}


		?>

		<div class="tel">
			<input type="text" name="phone" class="input_phone" placeholder="Ваш телефон" value="<?=$phone?>"></div>

		<div class="name">
			<input type="text" name="name" placeholder="Ваше имя" value="<?=$USER->GetFullName()?>"></div>

		<div class="express_captcha_block">
			<div class="express_captcha">
				<img class="captcha_img" src="/bitrix/tools/captcha.php?captcha_sid=<?=$arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" />
				<input type="hidden" name="captcha_sid" value="<?=$arResult["CAPTCHA_CODE"]?>" />
			</div>

			<div class="name">
				<input type="text" name="captcha_word" placeholder="Код с картинки" value=""></div>
		</div>

		<div class="message">
			<input type="submit" onclick="yaCounter19613716.reachGoal('EXPRESS_SERV_OTPRAVIT_SOOBSCHENIE'); return true;" value="Отправить сообщение">
		</div>

	</form>
	<a rel="nofollow" href="/info/articles/clients/podrobnee-ob-ekspress-serv/">Подробнее об экспресс-serv</a>


</div>
