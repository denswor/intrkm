<?php
if ((getenv('DDEV_SITENAME') === 'interkom' || getenv('DDEV_PROJECT') === 'interkom')
    && strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]) === 'new.interkom.ddev.site') {
    define('IK_STOREFRONT', true);
    define('IK_CONTENT', true);
    define('IK_CONTENT_PAGE', 'delivery');
    require $_SERVER['DOCUMENT_ROOT'].'/local/templates/interkom/start.php';
    return;
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("tags", "условия доставки товара, условия доставки +и оплаты, доставка запчастей, автоаксессуары +с доставкой");
$APPLICATION->SetPageProperty("keywords_inner", "условия доставки товара, условия доставки +и оплаты, доставка запчастей, автоаксессуары +с доставкой");
$APPLICATION->SetPageProperty("description", "На сайте компании «Интерком-Л» можно заказать доставку запчастей и автоаксессуаров по всему Уралу. Условия доставки товара можно уточнить у наших специалистов.");
$APPLICATION->SetPageProperty("title", "Условия доставки и оплаты товаров в интернет-магазине Интерком");
$APPLICATION->SetTitle("Условия доставки запчастей и аксессуаров|Быстрая Экспресс-доставка");
?><h1 class="block_title">Условия доставки и способы оплаты</h1>
<div class="page_container text">
	<p style="text-align: justify;">
 <img width="400" alt="van.png" src="/upload/medialibrary/0d0/van.png" height="240" title="van.png" align="left" border="0">В компании&nbsp;«Интерком»&nbsp;услуга доставки – это одно из самых важных и значимых условий при работе с клиентами.
	</p>
	<p style="text-align: left;">
		 Мы предлагаем Вам два варианта<span style="color: #ff0000;">&nbsp;</span><strong><span style="color: #ff0000;">БЕСПЛАТНОЙ</span> доставки по г. Челябинску:</strong>&nbsp;
	</p>
	<p style="text-align: left;">
		 1. При заказе товара на сумму&nbsp;<b>более</b><span style="color: #ff0000;">&nbsp;<b>3 000 рублей</b></span>&nbsp;– доставка <b><span style="color: #ff0000;">“лично в руки” БЕСПЛАТНО&nbsp;по Челябинску</span></b>;&nbsp;
	</p>
	<p style="text-align: left;">
		 2. При заказе товара на сумму <b>менее</b> <b><span style="color: #ff0000;">3 000 рублей</span></b>, мы <b><span style="color: #ff0000;">БЕСПЛАТНО</span></b> доставим ваш заказ, до точки самовывоза&nbsp;<a href="/shops/"><span style="font-size: 12pt;">АВТОмаркета</span></a><span style="font-size: 12pt;">&nbsp;«Интерком»</span> из предложенных в списке в городе Челябинске, откуда Вы самостоятельно сможете его забрать в удобное для вас время, сумма заказа значения не имеет.
	</p>
	<h3 style="text-align: justify;"></h3>
	<h3><b><br>
 </b></h3>
	<h3><b>СПОСОБЫ ОПЛАТЫ:</b></h3>
	 1. При доставке&nbsp;<b><b><span style="color: #ff0000;"><span style="color: #000000;">“лично в руки”</span>&nbsp;</span></b><span style="color: #ff0000;"><span style="color: #000000;"><span style="color: #ff0000;">оплата только за наличный расчёт!<br>
 </span></span></span></b><br>
	 2. При доставке <b>в точку самовывоза</b> <b><span style="color: #ff0000;">оплата</span></b><span style="color: #ff0000;">&nbsp;</span><b><span style="color: #ff0000;">наличными или пластиковой картой через терминал в магазине!<br>
 </span></b><br>
	<p>
	</p>
	 <!--div> 3.&nbsp;<b><strong style="color: #1b1b1b;">Оплата заказа банковской картой на сайте</strong><span style="color: #1b1b1b; font-weight: 400;">. Оплата происходит через ПАО СБЕРБАНК с использованием банковских карт следующих платёжных систем:</span></b>
<p>
</p>
<div>
	<ul>
		<li>МИР&nbsp;</li>
		<li>VISA International</li>
		<li>Mastercard Worldwide</li>
		<li>JCB&nbsp;</li>
	</ul>
	<table cellpadding="1" cellspacing="1" style="width: 100%;">
	<tbody>
	<tr>
		<td>
			 &nbsp;<img width="184" src="/upload/logo-mir1.png" height="52">
		</td>
		<td>
			 &nbsp;<img width="205" src="/upload/logo-visa.png" height="67">
		</td>
		<td>
			 &nbsp;<img width="190" src="/upload/logo-mastercard.png" height="148">
		</td>
		<td>
			 &nbsp;<img width="201" src="/upload/JCB-1024x5901.png" height="138">
		</td>
	</tr>
	</tbody>
	</table>
 <br>
	<div>
 <span style="font-family: Tahoma, Geneva; font-size: 13pt;"><b>&nbsp;</b></span><a href="#open3" style="text-decoration: none;border-bottom: 1px dashed #FF0F09;" onclick="show('hidden_3',170,4)"><span style="font-family: Tahoma, Geneva; font-size: 13pt;"><b><span style="color: #ff0000;">Описание процесса передачи данных</span></b></span>&nbsp; &nbsp; <span style="font-family: Tahoma, Geneva; font-size: 9pt;"><i><span style="color: #959595;">узнать подробнее&gt;&gt;</span></i></span></a>
	</div>
	<div id="hidden_3" style="display:none;height:160px;width:100%;background-color:#f4f4f4">
		<p>
			 Для оплаты (ввода реквизитов Вашей карты) Вы будете перенаправлены на платёжный шлюз ПАО СБЕРБАНК. Соединение с платёжным шлюзом и передача информации осуществляется в защищённом режиме с использованием протокола шифрования SSL. В случае если Ваш банк поддерживает технологию безопасного проведения интернет-платежей Verified By Visa, MasterCard SecureCode, MIR Accept, J-Secure для проведения платежа также может потребоваться ввод специального пароля. <br>
			 Настоящий сайт поддерживает 256-битное шифрование. Конфиденциальность сообщаемой персональной информации обеспечивается ПАО СБЕРБАНК. Введённая информация не будет предоставлена третьим лицам за исключением случаев, предусмотренных законодательством РФ. Проведение платежей по банковским картам осуществляется в строгом соответствии с требованиями платёжных систем МИР, Visa Int., MasterCard Europe Sprl, JCB.
		</p>
	</div>
	 <script language="JavaScript" type="text/javascript">
 /*<![CDATA[*/
 var s=[],s_timer=[];
 function show(id,h,spd)
 { s[id]= s[id]==spd? -spd : spd;
 s_timer[id]=setTimeout(function() {
 var obj=document.getElementById(id);
 if(obj.offsetHeight+s[id]>=h){obj.style.height=h+"px";obj.style.overflow="auto";}
 else if(obj.offsetHeight+s[id]<=0){obj.style.height=0+"px";obj.style.display="none";}
 else {obj.style.height=(obj.offsetHeight+s[id])+"px";
 obj.style.overflow="hidden";
 obj.style.display="block";
 setTimeout(arguments.callee, 10);
 }
 }, 10);
 }
 /*]]>*/
 </script> <br>
 <br></div-->
	<p>
	</p>
	 3. Безналичный перевод для юридических лиц<br>
	<h3 style="text-align: justify;"><b>СПИСОК ТОЧЕК САМОВЫВОЗА:</b></h3>
	 Ул. Блюхера 101<br>
	 Ул. Бажова 91/1<br>
	 Пр. Победы 390а<br>
	 Ул. Свободы 80<br>
	 Ул. Северная 52/2<b><br>
 </b>
	<h3>ВАЖНАЯ ИНФОРМАЦИЯ! (для г. Челябинск)</h3>
	<p>
		 Если <b>заказ создан до 10:0</b><b>0</b>, заказ прибудет в этот же день&nbsp;на выбранную Вами точку самовывоза и <b><span style="color: #ff0000;">Вас оповестят об этом по телефону или СМС</span></b>
	</p>
	<p>
		 Если <b>заказ&nbsp;создан после 10:00</b>, то он приедет на следующий день на выбранную Вами точку самовывоза и <b><span style="color: #ff0000;">Вас оповестят об этом по телефону или СМС</span></b>
	</p>
	<p>
 <b><span style="color: #ff0000;"><span style="color: #2c2d2e; font-weight: 400;">График работы интернет-магазина:&nbsp;</span><b style="color: #2c2d2e;">ПН-ПТ:</b><span style="color: #2c2d2e; font-weight: 400;">&nbsp;9:00 до 18:00, </span></span></b><span style="color: #ff0000;"><span style="color: #2c2d2e; font-weight: 400;"><b>СБ:&nbsp;</b></span></span>9:00 до 13:00,<b><span style="color: #ff0000;"><span style="color: #2c2d2e; font-weight: 400;">&nbsp;</span><b style="color: #2c2d2e;">ВС:&nbsp;</b><span style="color: #2c2d2e; font-weight: 400;">выходной.&nbsp;</span></span></b>
	</p>
	<p>
 <span style="color: #ff0000;"><span style="color: #2c2d2e; font-weight: 400;"><b>З</b></span></span><span style="color: #ff0000;"><span style="color: #2c2d2e;"><b>аказы созданные после 13:00 в СБ будут обработаны только в понедельник.</b></span></span>
	</p>
	<p>
	</p>
	<p>
 <br>
	</p>
	<p>
		 Если необходима доставка “лично в руки”, менеджер свяжется с вами и уточнит удобное для вас время получения заказа.
	</p>
</div>
 <br>
 <br>
 <br><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>