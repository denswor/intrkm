<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();?><?

require_once('Tieto.class.php');

?>
<h2>Обработка платежа</h2>

<div class="news-detail block_wrap_1">

<?
if(!empty($_REQUEST['trans_id']))
{
    // получение параметров платежной системы
    $resTransactions = $DB->Query("select id, trans_id, order_id, ip from rsb_tieto_transactions where trans_id = '".$DB->ForSql($_REQUEST['trans_id'])."' ");

    if($arTransaction = $resTransactions->Fetch())
    {
        $orderID = $arTransaction['order_id'];
        $arOrder = CSaleOrder::GetByID($arTransaction['order_id']);

        if(!empty($arOrder))
        {
            // по платежной системе и типу покупателя получаем параметры коннекта к банку
            $arPaySystem = CSalePaySystem::GetByID($arOrder['PAY_SYSTEM_ID'], $arOrder['PERSON_TYPE_ID']);

            if(!empty($arPaySystem['PSA_PARAMS']))
            {
                $arPSAParams = unserialize($arPaySystem['PSA_PARAMS']);

                if(!empty($arPSAParams['ECOMM_URL']['VALUE']) && !empty($arPSAParams['CERT_PATH']['VALUE']) && !empty($arPSAParams['CERT_PASSWORD']['VALUE']))
                {

                    try
                    {
                        // опрос банка
                        $tieto = new Tieto();

                        $tieto->url = $arPSAParams['ECOMM_URL']['VALUE'];
                        $tieto->ssl_password = $arPSAParams['CERT_PASSWORD']['VALUE'];
                        $tieto->ssl_cert_path = $arPSAParams['CERT_PATH']['VALUE'];

                        $return = '';
                        $result = $tieto->GetTrxResult($arTransaction['trans_id'], $arTransaction['ip'], $return);
                        $payed = false;
						
						//echo '<pre>'.var_dump($arPSAParams['CERT_PASSWORD']['VALUE'], 1).'</pre>';
						
						//echo '<pre>'.var_dump($result, 1).'</pre>';

                        if($result instanceof tieto_response)
                        {
                            if($arOrder['PAYED'] == 'N' && $result->result == 'OK' && $result->get_result_code() === 0) {
                                $payed = true;

                                // пометка заказа как оплаченного
                                $arFields = array(
                                    "PS_STATUS" => 'Y',
                                    "PS_STATUS_CODE" => $result->result,
                                    "PS_STATUS_MESSAGE" => $return,
                                    "PS_SUM" => DoubleVal($arOrder['PRICE']),
                                    "PS_CURRENCY" => 'RUB',
                                    "PS_RESPONSE_DATE" => Date(CDatabase::DateFormatToPHP(CLang::GetDateFormat("FULL", LANG))),
                                );

                                CSaleOrder::PayOrder($arOrder["ID"], "Y");

                                if(!empty($arFields)) CSaleOrder::Update($arOrder["ID"], $arFields);
                            }

                            // требуется ли пометить транзакцию как не подлежащую дальнейшему опросу
                            $trans_finished = in_array($result->result, array('OK', 'FAILED', 'DECLINED', 'REVERSED', 'AUTOREVERSED', 'TIMEOUT', 'ERROR'));

                            $DB->Query("update rsb_tieto_transactions set status = '".$DB->ForSql($result->result)."', last_updated = now(), last_response = '".$DB->ForSql($return)."', finished = '".intval($trans_finished)."' where id = '{$arTransaction['id']}'");

                            if($payed) {
								if(SITE_ID == 's1') {
								
									?>
									Спасибо за оплату заказа <?=$orderID?>. Сейчас Вы будете перенаправлены в <a href="/personal/order/detail/<?=$orderID?>/">личный кабинет</a>.
									<meta http-equiv="refresh" content="1;URL='/personal/order/detail/<?=$orderID?>/'">
									<?
								}
								elseif(SITE_ID == 'lm') {
									?>
									Спасибо за оплату заказа <?=$orderID?>. <br />
									Подробности по заказу можно найти по <a href="/personal/orders/?ORDER_ID=<?=$orderID?>">ссылке</a>.
									
									<?
								}
                            }
                            else
                            {
                                print "Ошибка платежа. Заказ {$orderID} не оплачен. Обратитесь в техподдержку.";
                            }
                        }
                        else
                        {
                            print "Error, order {$arTransaction['order_id']}\n";
                        }

                    }
                    catch(Exception $e)
                    {
                        print "Ошибка, order {$arTransaction['order_id']}\n";
                    }

                }
                else
                {
                    print "Not enough paramenters, order {$arTransaction['order_id']}\n";
                }
            }
            else
            {
                print "Параметры платежной системы неопределены, order {$arTransaction['order_id']}\n";
            }

        }

    }
    else
    {
        print "Транзакция не найдена";
    }
}

?>

</div>
