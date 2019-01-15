<?php

namespace components\cscwallet;

use Yii;
use yii\base\Component;

class CscWallet extends Component
{

    private $cscObj;
    private $defaultParameters;
    private $merchantKey = '99203';
    private $publicKey = 'LS0tLS1CRUdJTiBQVUJMSUMgS0VZLS0tLS0NCk1JR2ZNQTBHQ1NxR1NJYjNEUUVCQVFVQUE0R05BRENCaVFLQmdRREZ1K1VFMUk1T2dDSWZ1Tm1YSzVncjVaQjkNCi9wTTJncU5UcnRzdXA1Vk1scVA2OUcvcmZmZG54NWZaU3hpREo4TVcvY3VMemhmQnY5ZTFweFg1WEg1ME1NNFENCjhLRUpKTUplUGN5R2cvLzl4aWgvSnJwalZZa2Jzb2lTdEVYQjRZRjhMR0FvblFEMjI2TlRGd0VFVHp2V0J6bmENCkJ3TjhoWE1aeEVDSzVYb1BNUUlEQVFBQg0KLS0tLS1FTkQgUFVCTElDIEtFWS0tLS0t';
    private $privateKey = 'LS0tLS1CRUdJTiBQUklWQVRFIEtFWS0tLS0tDQpNSUlDZGdJQkFEQU5CZ2txaGtpRzl3MEJBUUVGQUFTQ0FtQXdnZ0pjQWdFQUFvR0JBSk1YQXZUem1HQ0NnSUtlDQpwT2xUb2hzV0tkb0I4QnR1MW9WT3ZFU29rbmlhR3U0aEo3S2hLelBqTWU2Z2VOSHhVYkpUcjVLMTJyMmwrRmdJDQpLZXR0WWNDREVpdDBVREsvdHdKQUdDSDQ5NEhiZ0dnRmRXMUZEMmg4MGhDUmdBS3dTcHZyd3ZkUXo3ODZmRWJJDQpVbDhKRmltKzdXa1FCMzZJaXpPbW1WcENRby9QQWdNQkFBRUNnWUJxd1pMbDBqOVFIS2ZGSmZ1dlZZSWNnck9SDQpoVUtOeHA1d1Zyc1NZZjhkQlV4eWRTSG81azBDOWV6eHN3cTk1WlpVQmFVeXFFYkF5c3M2cVlJelcwcE1ZNlpkDQpkNE1pZXpKdllISTBieU5FRkkxUE04V2ZORkV6a0xzSk5WbVNtaFBoZjJHL1REaE1ZY3A2YmdvVW9IOEZFbnpiDQpjUmlma09QSXh5U0wvd1lma1FKQkFNSzIzZ3M2VWovUXBKVTVwVTArcWZFZHY2Rmd6ZDExelJuWFptRFVlSlZvDQpPQVJEdHFKdFd4ekcvMjlxZnpMTVRxQm5ZVFdpZVdYRi8zNmszd05sa0UwQ1FRREJZc3lES2RLWi9LSXM3c0hsDQp4aHZlbjZYYkIydTNZV3RwY2ZEZ0N5Z0EvbzBYWGwxeFdBc3NOcDRjNzlOTFBienR5NXdIeS9sYzFiVHJzNnBSDQpuUTZMQWtCTjFIS2s0a2NHSXd2bWFnaGMrL05KNGE0N2YwcEtmMC9nU0cwdnZ6NEQyb2lwaTdkdzdXMUI3M2tpDQp1OXJrSHk0K2g1UWZzRFgrTEVxWUFLYno0S0R4QWtCaC9LU3hwU1JnQUFGUWtSM1FSa1JpMWpQY3VuTGE5VkxPDQpsL3c4R1lzSWpmS0JyNy9iS1lobnU3ajc0bzBHWjk3dUFxZ3B6ekduMTJVWHRPNk04ZTZuQWtFQXVVeEs5Zi9wDQpCMUF4LzVvL01GdnZ3QlI5KzVpd05YdU51VFlTSWtKUU92WnlRV3doSGFMZkVPcFNGRVU4NE1jYXp1aSt3VEY3DQp2WDBpcXZPcUlDbVI0Zz09DQotLS0tLUVORCBQUklWQVRFIEtFWS0tLS0t';
    
    public $clientId;
    public $clientSecret;
    public $clientToken;
    public $cscConnectRedirectUrl;
    public $redirectUrl;
    public $paymentMethod;
    public $surlFee;
    public $furlFee;
    public $productId;
       
    public $authorizationEndpointUrl = "https://connect.csc.gov.in/account/authorize";
    public $tokenEndpointUrl = "https://connect.csc.gov.in/account/token";
    public $resourceUrl = "https://connect.csc.gov.in/account/resource";

    public function __construct($config = [])
    {
        if(!isset($config['paymentMethod']) || empty($config['paymentMethod'])) {
            throw new exceptions\AppException("Invalid Payu Payment Method.");
        }
        
        $this->cscObj = new CscBridge([
            'publicKey' => $this->publicKey,
            'privateKey' => $this->privateKey
        ]);
        
        $this->paymentMethod = $config['paymentMethod'];
        $this->clientId = Yii::$app->params['csc.wallet']['clientId'];
        $this->clientSecret = Yii::$app->params['csc.wallet']['clientSecret'];
        $this->clientToken = Yii::$app->params['csc.wallet']['clientToken'];
        $this->cscConnectRedirectUrl = Yii::$app->params['csc.wallet']['redirectUrl'];
        $this->surlFee = Yii::$app->params['csc.wallet']['surlFee'];
        $this->furlFee = Yii::$app->params['csc.wallet']['furlFee'];
        $this->productId = Yii::$app->params['csc.wallet']['productId'];

        $this->defaultParameters = $this->initParams();
    }

    public function initParams()
    {
        return [
            'merchant_id' => $this->merchantKey,
            'merchant_txn' => 'P121' . time() . rand(10, 99), //'2016-06-21 18:11:58',
            'merchant_txn_date_time' => date('Y-m-d H:i:s'), //'2016-06-21 18:11:58',
            'product_id' => '9920326969',
            'product_name' => 'National Institute of Open Schooling',
            'txn_amount' => '1150',
            'amount_parameter' => 'NA',
            'txn_mode' => 'D',
            'txn_type' => 'D',
            'merchant_receipt_no' => '2016-06-21 18:11:58',
            'csc_share_amount' => '0',
            'pay_to_email' => 'insphere.neeraj@gmail.com',
            'return_url' => '',
            'cancel_url' => '',
            'Currency' => 'INR',
            'Discount' => '0',
            'param_1' => 'NA',
            'param_2' => 'NA',
            'param_3' => 'NA',
            'param_4' => 'NA'
        ];
    }

    public function set_params($params)
    {
        foreach ($params as $p => $v) {
            $this->defaultParameters[$p] = $v;
        }
    }

    public function get_parameter_string()
    {
        $message_text = '';
        foreach ($this->defaultParameters as $p => $v) {
            $message_text .= $p . '=' . $v . '|';
        }
        $message_cipher = $this->cscObj->encrypt_message_for_wallet($message_text, FALSE);
        return $this->defaultParameters['merchant_id'] . '|' . $message_cipher;
    }

    public function get_bridge_message()
    {
        $d = "Invalid Bridge message";
        if ($_POST['bridgeResponseMessage']) {
            $c = @$this->cscObj->decrypt_wallet_message($_POST['bridgeResponseMessage'], $d, FALSE);
            if (!$c)
                return $_POST['bridgeResponseMessage'];
        }
        return $d;
    }

    public function get_fraction($ddhhmm = "")
    {
        $time_format = "ymdHis";
        $algo_num = "883";
        if (!$ddhhmm)
            $ddhhmm = date($time_format, time());
        $frac = $this->large_op1($ddhhmm, $algo_num);
        $frac = $this->large_op2($frac, "" . (1000 - $algo_num));
        return $frac;
    }

    public function large_op1($n0, $x0)
    {
        $n = '' . $n0;
        $x = '' . $x0;
        $sz = strlen('' . $n);
        $vals = array();
        $tens = 0;
        for ($i = 0; $i < $sz; $i++) {
            $d = $n[$sz - $i - 1];
            $res = $d * $x + $tens;
            $ones = $res % 10;
            $tens = (int) ($res / 10);
            array_unshift($vals, $ones);
        }
        if ($tens > 0)
            array_unshift($vals, $tens);
        return implode("", $vals);
    }

    public function large_op2($n0, $x0)
    {
        $n = '' . $n0;
        $x = '' . $x0;
        $sz = strlen('' . $n);
        $vals = array();
        $tens = 0;
        for ($i = 0; $i < $sz; $i++) {
            $d = $n[$sz - $i - 1];
            if ($i == 0)
                $res = $d + $x;
            else
                $res = $d + $tens;
            $ones = $res % 10;
            $tens = (int) ($res / 10);
            array_unshift($vals, $ones);
        }
        if ($tens > 0)
            array_unshift($vals, $tens);
        return implode("", $vals);
    }

    //API CALLS
    public function set_mid($mid)
    {
        $this->merchant_id = $mid;
    }

    public function get_enquiry($tid)
    {
        if (!isset($this->merchant_id)) {
            throw new \components\exceptions\AppException("Merchant ID not set. Please call set_mid first.");
        }
        $data = [
            'merchant_txn' => $tid
        ];
        $result = $this->_call_cscwallet_api('transaction/enquiry', $data);
        echo json_encode($result);
        return 1;
    }

    public function get_status($tid, $csc_txn)
    {
        if (!isset($this->merchant_id)) {
            throw new \components\exceptions\AppException("Merchant ID not set. Please call set_mid first.");
        }
        $data = [
            'merchant_txn' => $tid,
            'csc_txn' => $csc_txn
        ];
        $result = $this->_call_cscwallet_api('transaction/status', $data);

        echo json_encode($result);
        return 1;
    }

    public function refund_log($tid, $csc_txn, $product_id, $merchant_txn_status, $merchant_reference, $refund_deduction, $refund_mode, $refund_type, $refund_trigger, $refund_reason)
    {
        if (!isset($this->merchant_id)) {
            throw new \components\exceptions\AppException("Merchant ID not set. Please call set_mid first.");
        }
        $data = [
            'merchant_txn' => $tid,
            'csc_txn' => $csc_txn,
            'product_id' => $product_id,
            'merchant_txn_status' => $merchant_txn_status,
            'merchant_reference' => $merchant_reference,
            'refund_deduction' => $refund_deduction,
            'refund_mode' => $refund_mode,
            'refund_type' => $refund_type,
            'refund_trigger' => $refund_trigger,
            'refund_reason' => $refund_reason
        ];
        $result = $this->_call_cscwallet_api('refund/log', $data);

        echo json_encode($result);
        return 1;
    }

    public function refund_status($tid, $csc_txn, $refund_reference)
    {
        if (!isset($this->merchant_id)) {
            throw new \components\exceptions\AppException("Merchant ID not set. Please call set_mid first.");
        }
        $data = array(
            'merchant_txn' => $tid,
            'csc_txn' => $csc_txn,
            'refund_reference' => $refund_reference
        );
        $result = $this->_call_cscwallet_api('refund/status', $data);

        echo json_encode($result);
        return 1;
    }

    public function recon_log($tid, $csc_txn, $cscuser_id, $product_id, $txn_amount, $merchant_date, $merchant_txn_status, $merchant_reciept)
    {
        if (!isset($this->merchant_id)) {
            throw new \components\exceptions\AppException("Merchant ID not set. Please call set_mid first.");
        }
        $data = [
            'merchant_txn' => $tid,
            'csc_txn' => $csc_txn,
            'refund_reference' => $refund_reference,
            'cscuser_id' => $cscuser_id,
            'product_id' => $product_id,
            'txn_amount' => $txn_amount,
            'merchant_date' => $merchant_date,
            'merchant_txn_status' => $merchant_txn_status,
            'merchant_reciept' => $merchant_reciept
        ];
        $result = $this->_call_cscwallet_api('recon/log', $data);

        echo json_encode($result);
        return 1;
    }

    private function _call_cscwallet_api($method, $data)
    {
        $data['merchant_id'] = $this->merchant_id;
        $message_text = '';
        foreach ($data as $p => $v) {
            $message_text .= $p . '=' . $v . '|';
        }
        $message_cipher = $this->cscObj->encrypt_message_for_wallet($message_text, FALSE);
        $json_data_array = array(
            'merchant_id' => $this->merchant_id,
            'request_data' => $message_cipher
        );
        $json_data = json_encode($json_data_array);
        $url = 'http://bridgeapi.csccloud.in/v1/' . trim($method, '/') . '/format/json';
        //$url = 'http://bridgeapi.csccloud.in/v1/' . trim($method, '/') . '/format/serialized';
        //echo print_r($this->_do_curl_req($url, $json_data, false));
        return $this->_do_curl_req($url, $json_data, false);
    }

    private function _do_curl_req($url, $post, $headers = false)
    {
        if (!$headers)
            $headers = array('Content-Type: application/json');

        if (isset($this->junk))
            $url = $this->junk;
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_URL => $url,
            CURLOPT_VERBOSE => true,
            CURLOPT_HEADER => false,
            CURLOPT_HTTPHEADER => $headers,
            CURLINFO_HEADER_OUT => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.0)',
//			CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POST => 1,
            CURLOPT_POSTFIELDS => $post
        ]);
        $result = curl_exec($curl);
        if (!$result) {
            $httpcode = curl_getinfo($curl);
            print_r(array('Error code' => $httpcode, 'URL' => $url, 'post' => $post, 'LOG' => ""));
            exit("Error: 378972");
        }
        curl_close($curl);
        return $this->_parse_api_resp_to_array($result);
        //return $this->_parse_serialized_api_resp_to_array($result);
    }

    private function _parse_api_resp_to_array($serv_resp)
    {
        if (!$serv_resp)
            return null;
        $vals = (array) json_decode($serv_resp);
        $ret = array();
        if (TRUE || count($vals) > 0) {
            foreach ($vals as $k => $v) {
                if ($k) {
                    if ($k == "response_data") {
                        if (trim($v)) {
                            $_POST['bridgeResponseMessage'] = $v;
                            $v = $this->get_bridge_message();
                        }
                    }
                    $ret[trim($k)] = trim($v);
                }
            }
        }
        return $ret;
    }

    private function _parse_serialized_api_resp_to_array($serv_resp)
    {
        if (!$serv_resp)
            return null;
        $vals = (array) unserialize($serv_resp);
        $ret = array();
        if (TRUE || count($vals) > 0) {
            foreach ($vals as $k => $v) {
                if ($k) {
                    if ($k == "response_data") {
                        if (trim($v)) {
                            $_POST['bridgeResponseMessage'] = $v;
                            $v = $this->get_bridge_message();
                        }
                    }
                    $ret[trim($k)] = trim($v);
                }
            }
        }
        return $ret;
    }

    public function decrypt($bridgeResponseMessage)
    {
        $d = "Invalid Bridge message";
        if ($bridgeResponseMessage) {
            $c = @$this->cscObj->decrypt_wallet_message($bridgeResponseMessage, $d, FALSE);
            if (!$c)
                return $bridgeResponseMessage;
        }
        return $d;
    }

    public function encrypt($message_text)
    {
        return $this->cscObj->encrypt_message_for_wallet($message_text, FALSE);
    }
    
    /**
     * 
     * @param type $url
     * @param type $post
     * @param type $heads
     * @return type
     */
    public function fetch_data($url, $post, $heads)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl, CURLINFO_HEADER_OUT, false);
        curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.0)');
        curl_setopt($curl, CURLOPT_POST, 1);
        
        if ($post && is_array($post) && count($post) > 0){
            curl_setopt($curl, CURLOPT_POSTFIELDS, $post);
        }

        if ($heads && is_array($heads) && count($heads) > 0) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, $heads);
        }
        
        $result = curl_exec($curl);
        if (curl_errno($curl)) {
            throw new exceptions\AppException(curl_error($curl));
        }
        curl_close($curl);


        return $result;
    }
    
    
    public function connectEncrypt($in_t) 
    {
        $key = $this->clientToken;
        $pre = ":";
        $post = "@";
        $plaintext = rand(10, 99) . $pre . $in_t . $post . rand(10, 99);
        $iv = "0000000000000000";
        $pval = 16 - (strlen($plaintext) % 16);
        $ptext = $plaintext . str_repeat(chr($pval), $pval);
        $dec = @mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $ptext, MCRYPT_MODE_CBC, $iv);
        return bin2hex($dec);
    }
    
    public function createTransactionId()
    {
        // Generate random transaction id
        return substr(hash('sha256', mt_rand() . microtime()), 0, 20);
    }

}
