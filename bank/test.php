<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root {
            --height: 20px;
            --width: 35px;
        }
        * {
            font-family: 'Arial';
            font-size: 9pt;
        }
        .row {
            display: flex;
            flex-direction: row;
        }
        .td.border {
            border: 1px solid #333;
            padding: 2px;
            font-size:9pt;
        }
        .td[data-row='1'] {
            height: calc(var(--height) * 1);
        }
        .td[data-row='2'] {
            height: calc(var(--height) * 2);
        }
        .td[data-row='3'] {
            height: calc(var(--height) * 3);
        }
        .td[data-row='4'] {
            height: calc(var(--height) * 4);
        }
        .td[data-row='5'] {
            height: calc(var(--height) * 5);
        }
        .td[data-row='6'] {
            height: calc(var(--height) * 6);
        }
        .td[data-row='7'] {
            height: calc(var(--height) * 7);
        }
        .td[data-row='8'] {
            height: calc(var(--height) * 8);
        }
        .td[data-row='9'] {
            height: calc(var(--height) * 9);
        }
        .td[data-row='10'] {
            height: calc(var(--height) * 10);
        }

        .td[data-col='1'] {
            width: calc(var(--width) * 1);
        }
        .td[data-col='2'] {
            width: calc(var(--width) * 2);
        }
        .td[data-col='3'] {
            width: calc(var(--width) * 3);
        }
        .td[data-col='4'] {
            width: calc(var(--width) * 4);
        }
        .td[data-col='5'] {
            width: calc(var(--width) * 5);
        }
        .td[data-col='6'] {
            width: calc(var(--width) * 6);
        }
        .td[data-col='7'] {
            width: calc(var(--width) * 7);
        }
        .td[data-col='8'] {
            width: calc(var(--width) * 8);
        }
        .td[data-col='9'] {
            width: calc(var(--width) * 9);
        }
        .td[data-col='10'] {
            width: calc(var(--width) * 10);
        }
        .td[data-col='11'] {
            width: calc(var(--width) * 11);
        }
        .td[data-col='12'] {
            width: calc(var(--width) * 12);
        }
        .td[data-col='13'] {
            width: calc(var(--width) * 13);
        }
        .td[data-col='14'] {
            width: calc(var(--width) * 14);
        }
        .td[data-col='15'] {
            width: calc(var(--width) * 15);
        }
        .td[data-col='16'] {
            width: calc(var(--width) * 16);
        }
        .td[data-col='17'] {
            width: calc(var(--width) * 17);
        }
        .td[data-col='18'] {
            width: calc(var(--width) * 18);
        }
        .td[data-col='19'] {
            width: calc(var(--width) * 19);
        }
        .td[data-col='20'] {
            width: calc(var(--width) * 20);
        }
        .gap {
            height: 15px;
            display: block;
        }
        .td.title-pay {
            width: 688px;
            border-bottom: 3px solid #333;
            border-top: 0;
            border-left: 0;
            border-right: 0;
            display: flex;
            align-items: flex-end;
            font-size: 14pt;
            font-weight: 600;
        }
        .td.head {
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .column {
            width: 689px;
        }
        .print {
            width: 689px;
            margin-top: 3rem;
        }
    </style>
</head>
<body>
    <div class="print">
        <div class="row">
            <div class="columns">
                <div class="td border" data-row="2" data-col="10" style="border-bottom-color: transparent;">ФИЛИАЛ ПАО "БАНК УРАЛСИБ" В Г. ЕКАТЕРИНБУРГ <br/>г. Екатеринбург</div>
                <div class="td border" data-row="1" data-col="10" style="border-top-color: transparent;">Банк получателя</div>
                <div class="row">
                    <div class="td border" data-row="1" data-col="1" style="border-right-color: transparent;">ИНН</div>
                    <div class="td border" data-row="1" data-col="4" style="border-left-color: transparent;">744707424119</div>
                    <div class="td border" data-row="1" data-col="1" style="border-right-color: transparent;">КПП</div>
                    <div class="td border" data-row="1" data-col="3" style="width: 122px; border-left-color: transparent;"></div>
                </div>
                <div class="td border" data-row="2" data-col="10" style="border-bottom-color: transparent;">ИП Малыш Роман Александрович</div>
                <div class="td border" data-row="1" data-col="10" style="height: 15px; border-top-color: transparent;">Получатель</div>
            </div>
            <div class="columns">
                <div class="td border" data-row="1" data-col="2">БИК</div>
                <div class="td border" data-row="2" data-col="2">Сч. №</div>
                <div class="td border" data-row="4" data-col="2" style="height: 87px;">Сч. №</div>
            </div>
            <div class="columns">
                <div class="td border" data-row="1" data-col="4">046577446</div>
                <div class="td border" data-row="2" data-col="4">30101810165770000446</div>
                <div class="td border" data-row="4" data-col="4" style="height: 87px;">40802810824130000261</div>
            </div>
            <div class="columns">
                <div class="td border" data-row="5" data-col="3" style="padding-top: 1rem; height: 109px;"><img src="/bank/qr.png" /></div>
                <div class="td border" data-row="2" data-col="3" style="text-align: center; height:34px;">Отсканируйте для оплаты</div>
            </div>
        </div>
        <div class="gap"></div>
        <div class="gap"></div>
        <div class="td title-pay" data-col="16" data-row="2">
            Счет на оплату № 6 от 31 января 2022 г.
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="3" data-row="1">Поставщик<br>(Исполнитель)</div>
            <div class="td" data-col="17" data-row="1" style="font-weight: 600;">ИП Малыш Роман Александрович, ИНН 744707424119</div>
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="3" data-row="1">Покупатель<br>(Заказчик):</div>
            <div class="td" data-col="17" data-row="1" style="font-weight: 600;">ИП Созинов Виталий Александрович, ИНН 745308732674, 454028, Челябинская обл, г<br> Челябинск, ул Ярославская, д. 13Б, кв. 139, тел.: 89058321305</div>
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="3" data-row="1">Основание:</div>
            <div class="td" data-col="13" data-row="1"></div>
        </div>
        <div class="column">
            <div class="row">
                <div class="td border head" data-col="1" data-row="1">№</div>
                <div class="td border head" data-col="3" data-row="1">Артикул</div>
                <div class="td border head" data-col="6" data-row="1">Товары (работы, услуги)</div>
                <div class="td border head" data-col="2" data-row="1">Кол-во</div>
                <div class="td border head" data-col="1" data-row="1" style="width: 40px;">Ед.</div>
                <div class="td border head" data-col="3" data-row="1">Цена</div>
                <div class="td border head" data-col="3" data-row="1">Сумма</div>
            </div>
            <div class="row">
                <div class="td border" data-col="1" style="text-align: center;">1</div>
                <div class="td border" data-col="3"></div>
                <div class="td border" data-col="6">Генератор В_ 21214 ESM 9412.3701</div>
                <div class="td border" data-col="2" style="text-align: right;">1</div>
                <div class="td border" data-col="1" style="width: 40px;">шт</div>
                <div class="td border" data-col="3" style="text-align: right;">4 500,00</div>
                <div class="td border" data-col="3" style="text-align: right;">4 500,00</div>
            </div>
            <div class="row">
                <div class="td border" data-col="1" style="text-align: center;">2</div>
                <div class="td border" data-col="3">21214-1200020-63</div>
                <div class="td border" data-col="6">Резонатор В_ 21214 Авто 63</div>
                <div class="td border" data-col="2" style="text-align: right;">1</div>
                <div class="td border" data-col="1" style="width: 40px;">шт</div>
                <div class="td border" data-col="3" style="text-align: right;">1 554,30</div>
                <div class="td border" data-col="3" style="text-align: right;">1 554,30</div>
            </div>
            <div class="row">
                <div class="td border" data-col="1" style="text-align: center;">3</div>
                <div class="td border" data-col="3">CS749</div>
                <div class="td border" data-col="6">Подшипник полуоси В_ 2121 TRIALLI ремкомплект CS749</div>
                <div class="td border" data-col="2" style="text-align: right;">1</div>
                <div class="td border" data-col="1" style="width: 40px;">компл</div>
                <div class="td border" data-col="3" style="text-align: right;">1 554,30</div>
                <div class="td border" data-col="3" style="text-align: right;">1 554,30</div>
            </div>
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="18" data-row="1" style="text-align: right; font-weight: 600;">Итого:</div>
            <div class="td" data-col="2" data-row="1" style="text-align: right; font-weight: 600;">10 897,24</div>
        </div>
        <div class="row">
            <div class="td" data-col="18" data-row="1" style="text-align: right; font-weight: 600;">Без налога (НДС):</div>
            <div class="td" data-col="2" data-row="1" style="text-align: right; font-weight: 600;">-</div>
        </div>
        <div class="row">
            <div class="td" data-col="18" data-row="1" style="text-align: right; font-weight: 600;">Всего к оплате:</div>
            <div class="td" data-col="2" data-row="1" style="text-align: right; font-weight: 600;">10 897,24</div>
        </div>
        <div class="row">
            <div class="td" data-col="20" data-row="1">Всего наименований 6, на сумму 10 897,24 руб.</div>
        </div>
        <div class="row">
            <div class="td" data-col="20" data-row="1" style="font-weight: 600;">Десять тысяч восемьсот девяносто семь рублей 24 копейки</div>
        </div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="20" data-row="1" style="border-bottom: 3px solid #333;">Оплатить не позднее 03.02.2022</div>
        </div>
        <div class="gap"></div>
        <div class="gap"></div>
        <div class="row">
            <div class="td" data-col="3" data-row="1">Предприниматель</div>
            <div class="td" data-col="17" data-row="1" style="border-bottom: 1px solid #333; text-align: right; border-bottom: 1px solid #333;">Малыш Р. А.</div>
        </div>
    </div>
</body>
</html>