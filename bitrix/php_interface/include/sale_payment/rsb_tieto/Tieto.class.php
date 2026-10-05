<?php

class tieto_response {
	public $result = '';
	protected $result_code = -1;
	
	public function set_result_code($code) {
		if(is_numeric($code)) {
			$this->result_code = intval($code);
		}
		else {
			$this->result_code = -1;
		}
	}
	
	public function get_result_code() {
		return $this->result_code;
	}
}

class Tieto
{
    public $url = '';
    public $ssl_password = '';
    public $ssl_cert_path = '';
    public $CURRENCY_RUB = '643';

    private $last_error = '';

    public function GetTrxID($amount, $curency, $client_ip_addr, $desription = '', &$return)
    {
        try
        {
            $ch = curl_init();
			
			global $USER;
			/*if ($USER->IsAdmin())
			{
				echo '<pre>';
				var_dump($this->ssl_cert_path);
				var_dump($this->ssl_password);
				echo '</pre>';
			}*/
			
            curl_setopt($ch, CURLOPT_URL, $this->url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_HEADER, 0);
           // curl_setopt($ch, CURLOPT_SSLCERTPASSWD, $this->ssl_password);
			curl_setopt($ch, CURLOPT_SSLKEY, $this->ssl_password);
            curl_setopt($ch, CURLOPT_SSLCERT, $this->ssl_cert_path);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSLVERSION, 0);

            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array(
                'command' => 'v',
                'amount' => doubleval($amount),
                'currency' => $curency,
                'client_ip_addr' => $client_ip_addr,
                'description' => $desription,
                'msg_type' => 'SMS'
            )));

            $return = curl_exec($ch);
            $error = curl_error($ch);
            curl_close($ch);
			
			/*if ($USER->IsAdmin())
			{
				echo '<pre>';
				var_dump($return);
				var_dump($error);
				echo '</pre>';
			}*/

            if(empty($return) && !empty($error)) throw new Exception($error);

            if(preg_match("/^TRANSACTION_ID: (.+)$/", $return, $match))
            {
                return $match[1];
            }
            else
            {
                $this->last_error = $return;
                return false;
            }
        }
        catch(Exception $e)
        {
            $this->last_error = $e->getMessage();
            return false;
        }

    }

    public function GetTrxResult($trx_id, $client_ip_addr, &$return)
    {
        try
        {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $this->url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_setopt($ch, CURLOPT_SSLKEY, $this->ssl_password);
            curl_setopt($ch, CURLOPT_SSLCERT,  $this->ssl_cert_path);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSLVERSION, 0);
			
			/*curl_setopt($ch, CURLOPT_URL, $this->url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_HEADER, 0);
           // curl_setopt($ch, CURLOPT_SSLCERTPASSWD, $this->ssl_password);
			curl_setopt($ch, CURLOPT_SSLKEY, $this->ssl_password);
            curl_setopt($ch, CURLOPT_SSLCERT, $this->ssl_cert_path);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSLVERSION, 0);*/

            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array(
                'command' => 'c',
                'trans_id' => $trx_id,
                'client_ip_addr' => $client_ip_addr
            )));

            $return = curl_exec($ch);
            $error = curl_error($ch);
			
			//echo '<pre>'.var_dump($return, 1).'</pre>';
			//echo '<pre>'.var_dump($error, 1).'</pre>';
			//echo '<pre>'.var_dump($this->ssl_password, 1).'</pre>';
			
            curl_close($ch);

            if(empty($return) && !empty($error)) throw new Exception($error);

			$t_res = new tieto_response();
            
            if(preg_match("/^RESULT: (.+)$/m", $return, $match))
            {
                $t_res->result = $match[1];
            }
            elseif(preg_match("/^error:/", $return, $match))
            {
                $t_res->result = 'ERROR';
            }
            else {
                throw new Exception(sprintf("Некорректный ответ сервера: %s", $return));
            }
            
            if(preg_match("/^RESULT_CODE: (.+)$/m", $return, $match)) {
				$t_res->set_result_code($match[1]);
			}
            
            return $t_res;
        }
        catch(Exception $e)
        {
            $this->last_error = $e->getMessage();
            return false;
        }

    }

    public function closeDay(&$return)
    {
        try
        {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $this->url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_setopt($ch, CURLOPT_SSLKEY, $this->ssl_password);
            curl_setopt($ch, CURLOPT_SSLCERT,  $this->ssl_cert_path);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSLVERSION, 0);

            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array(
                'command' => 'b'
            )));

            $return = curl_exec($ch);
            $error = curl_error($ch);
            curl_close($ch);

            if(empty($return) && !empty($error)) throw new Exception($error);

            if(preg_match("/^RESULT: (.+)$/m", $return, $match))
            {
                if($match[1] == 'OK')
                {
                    return true;
                }
            }
            
            /*
            if(preg_match("/^RESULT_CODE: (.+)$/m", $return, $match)) {
				if($match[1] != 'OK')
                {
                    return true;
                }
			}
			*/
            return false;

        }
        catch(Exception $e)
        {
            $this->last_error = $e->getMessage();
            return false;
        }
    }

    public function ReturnAmount($trx_id, $amount = null, &$return)
    {
        try
        {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $this->url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_setopt($ch, CURLOPT_SSLKEY, $this->ssl_password);
            curl_setopt($ch, CURLOPT_SSLCERT,  $this->ssl_cert_path);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSLVERSION, 0);

            $postFileds = array(
                'command' => 'r',
                'trans_id' => $trx_id
            );

            if (!is_null($amount)) $postFileds['amount'] = $amount;

            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFileds));

            $return = curl_exec($ch);
            $error = curl_error($ch);
            curl_close($ch);

            if(empty($return) && !empty($error)) throw new Exception($error);

            $t_res = new tieto_response();

            if(preg_match("/^RESULT: (.+)$/m", $return, $match))
            {
                $t_res->result = $match[1];
            }
            elseif(preg_match("/^error:/", $return, $match))
            {
                $t_res->result = 'ERROR';
            }
            else {
                throw new Exception(sprintf("Некорректный ответ сервера: %s", $return));
            }

            if(preg_match("/^RESULT_CODE: (.+)$/m", $return, $match)) {
                $t_res->set_result_code($match[1]);
            }

            return $t_res;
        }
        catch(Exception $e)
        {
            $this->last_error = $e->getMessage();
            return false;
        }
    }

    public function GetLastError()
    {
        return $this->last_error;
    }
}





