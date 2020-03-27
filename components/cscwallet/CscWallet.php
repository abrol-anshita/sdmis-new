<?php

namespace components\cscwallet;

use Yii;
use yii\base\Component;

class CscWallet extends Component
{

    private $cscObj;
    private $defaultParameters;
    private $merchantKey = '99203';
    private $publicKey = 'LS0tLS1CRUdJTiBQVUJMSUMgS0VZLS0tLS0NCk1JR2ZNQTBHQ1NxR1NJYjNEUUVCQVFVQUE0R05BRENCaVFLQmdRRExZc214QTA4MzUycU15b3RRNjZGRWplRWkNCjBoQlg0UlV1ZndPS29yY1hRK3BIdFBiREIzOVRlRWhPbVMyY3UrakJzaW9qQkt5a080OVpMakF2UGlTQk5DcngNClR5VnhSak9DQis3azRVYTEwYmJtbERDYjVROVk4RklmYy9QSko0Y2FyeGRvSng0anR2VDlWVGs1QWtDTWdPTEkNCmd0T3BZb0JpL2xaWG95WmR3d0lEQVFBQg0KLS0tLS1FTkQgUFVCTElDIEtFWS0tLS0t';
    private $privateKey = 'LS0tLS1CRUdJTiBQUklWQVRFIEtFWS0tLS0tDQpNSUlDZGdJQkFEQU5CZ2txaGtpRzl3MEJBUUVGQUFTQ0FtQXdnZ0pjQWdFQUFvR0JBTHJWR0pSdHlXOFc5ekorDQp5dDN4NW5Hbnh1RTQvTzNNNGdrYlRZeURVWk9iZ3JsY2VBaU9hTTVNc3gvdUtud2Yza1dKK3lCbVhrY2RRVzVnDQp1dys4VmIxcDNyR3U3d0xOTkNST3AwaXRZWk1HSmFFRXR5Y2xuTXRLM1JzelNrdmNwc0JSV3pLc0JvYnBucG5nDQptdG5pcXJZODBkeVZlZVorZkpsZ1pHVXUvMlMzQWdNQkFBRUNnWUVBdGpQbFliTmpzNlA0OVZTenNSa2N2SkI3DQpvdDk1d3N1QlVKSkE0WnliYk5GRy9sQlFleit1dENvV3NqZ0pWTDJiZmNPZmxheGZtd2pMNjhJSUM4T0c5S05wDQoyK3ljRmFpSm1ieXljcUhNYU9CWHpUNlU2WWQ0MWZTRDhoWDA5WlZCUGJDdXcxTTV6S2VwU0kzMlBhUkZQSy9NDQoya01IMTBzamExcGpyZ2ZBaWxrQ1FRRHEyYWFvYm15Vm5OTU44cEJCbk5wQ25XREdTa0pocTJ2OUVWa1Q3Z25LDQpwVU9jOERpTFdoSTZDTlRwenUrQTUxRGQvS1pnRTJKN0R5cGl5UTRJTzRtdEFrRUF5NmhyZUhzdnRoa1h1NzZVDQptbkdZRW9WWlFaMzR6Wmd5aFlnM1VHOVdma1VLQjNnT0I5NFFUOFJjSCtLZHNoS3EvQ1A2aEJNeWRtM1A1aTdODQpuMnc4Y3dKQWNoZ2haa3lYUml3MVFONXFCT1pPQnZUc1VnazdyTFdhTmcwYWlKc3BlS0RIYzFRbE5GWWk2cnpsDQpxMTFVYi94eEJoZTdRSXZLV1Z5cHkrby9mZkptMVFKQU1STDBVcVBjYTFUQWswenBJZzRkUnRrN0dNU29IMko5DQpTZy80eERrUDduMVVYVmhnaVNUSmFXODNnN2RucUhFM0ltckpBdXBkVG94SGZIL3FyRys0WVFKQWVFRXdCeG5uDQpHM0wyTE5iS0o2WXF2QTZvOG9NaDlwcEpQNjVmMXowcEJQTktUZzRPQmF0cHozUFhHcmNiV09vV1RKNC84WXhRDQpoaWhTb3Bod3hXSEdydz09DQotLS0tLUVORCBQUklWQVRFIEtFWS0tLS0t';
    public $clientId;
    public $clientSecret;
    public $clientToken;
    public $cscConnectRedirectUrl;
    public $redirectUrl;
    public $paymentMethod;
    public $surlFee;
    public $furlFee;
    public $productId;
    public $authorizationEndpointUrl = "https://connect.csc.gov.in/account/authorize"; //"https://connectuat.csccloud.in/account";
    public $tokenEndpointUrl = "https://connect.csc.gov.in/account/token";
    public $resourceUrl = "https://connect.csc.gov.in/account/resource";

    public function __construct($config = [])
    {
        if (!isset($config['paymentMethod']) || empty($config['paymentMethod'])) {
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

        if (!empty($config['appModule']) && $config['appModule'] == \common\models\StudentFee::MODULE_EXAM_FEE) {
            $this->productId = Yii::$app->params['csc.wallet']['productIdExam'];
        }

        $this->defaultParameters = $this->initParams();
    }

    public function initParams()
    {
        return [
            'merchant_id' => $this->merchantKey,
            'merchant_txn' => 'P121' . time() . rand(10, 99), //'2016-06-21 18:11:58',
            'merchant_txn_date_time' => \components\Helper::convertNetworkTimeZone(time(), 'Y-m-d H:i:s', Yii::$app->timeZone, 'Asia/Kolkata'), //'2016-06-21 18:11:58',
            'product_id' => '9920326969',
            'product_name' => 'National Institute of Open Schooling',
            'txn_amount' => '1150',
            'amount_parameter' => 'NA',
            'txn_mode' => 'D',
            'txn_type' => 'D',
            'merchant_receipt_no' => \components\Helper::convertNetworkTimeZone(time(), 'Y-m-d H:i:s', Yii::$app->timeZone, 'Asia/Kolkata'),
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

    public function get_status($tid)
    {
        if (!isset($this->merchantKey)) {
            throw new \components\exceptions\AppException("Merchant ID not set. Please call set_mid first.");
        }
        $data = [
            'merchant_id' => $this->merchantKey,
            'merchant_txn' => $tid,
            'csc_txn' => 'N'
        ];
        $message_cipher = $this->statusEncrypt("merchant_id={$data['merchant_id']}|merchant_txn={$data['merchant_txn']}|csc_txn={$data['csc_txn']}|", $this->publicKey);
        $json_data_array = array(
            'merchant_id' => $this->merchantKey,
            'request_data' => $message_cipher
        );

        $post = json_encode($json_data_array);
        // cURL Request starts here
        $ch = curl_init();
        $headers = array('Content-Type: application/json');
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_URL => "https://bridge.csccloud.in/v2/transaction/status",
            CURLOPT_VERBOSE => true,
            CURLOPT_HEADER => false,
            CURLOPT_HTTPHEADER => $headers,
            CURLINFO_HEADER_OUT => false,
            CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.0)',
            CURLOPT_POST => 1,
            CURLOPT_POSTFIELDS => $post
        ));
        $server_output = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($server_output) {
            $xml_response = $this->statusDecrypt($server_output, $this->publicKey);
            pr($xml_response);
            $xml_response = (array) $xml_response;
            echo '<pre>';
            print_r($xml_response);die;
            print_r($p);die;
        }
        die('here');
        $result = $this->_call_cscwallet_api('transaction/status', $data);

        echo json_encode($result);
        return 1;
    }

    public function get_reverse($tid, $merchant_txn_datetime)
    {
        if (!isset($this->merchantKey)) {
            throw new \components\exceptions\AppException("Merchant ID not set. Please call set_mid first.");
        }
        $data = [
            'merchant_txn' => $tid,
            'merchant_txn_datetime' => $merchant_txn_datetime
        ];
        $result = $this->_call_cscwallet_api('transaction/reverse', $data);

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
        if (!isset($this->merchantKey)) {
            throw new \components\exceptions\AppException("Merchant ID not set. Please call set_mid first.");
        }
        $data = [
            'merchant_txn' => $tid,
            'csc_txn' => $csc_txn,
//            'refund_reference' => $refund_reference,
            'csc_id' => $cscuser_id,
            'product_id' => $product_id,
            'txn_amount' => $txn_amount,
            'merchant_txn_datetime' => $merchant_date,
            'merchant_txn_status' => $merchant_txn_status,
            'merchant_receipt_no' => $merchant_reciept
        ];
        $result = $this->_call_cscwallet_api('recon/log', $data);

        echo json_encode($result);
        return 1;
    }

    private function _call_cscwallet_api($method, $data)
    {
        $data['merchant_id'] = $this->merchantKey;
        $message_text = '';
        foreach ($data as $p => $v) {
            $message_text .= $p . '=' . $v . '|';
        }
        $message_cipher = $this->cscObj->encrypt_message_for_wallet($message_text, FALSE);
        $json_data_array = array(
            'merchant_id' => $this->merchantKey,
            'request_data' => $message_cipher
        );
        $json_data = json_encode($json_data_array);
        $url = 'https://bridge.csccloud.in/v2/' . trim($method, '/');
        //$url = 'http://bridgeapi.csccloud.in/v1/' . trim($method, '/') . '/format/serialized';
        //echo print_r($this->_do_curl_req($url, $json_data, false));
        return $this->_do_curl_req($url, $json_data, false);
    }

    private function _do_curl_req($url, $post, $headers = false)
    {
        if (!$headers)
            $headers = array('Content-Type: application/json');

        if (isset($this->junk)) {
            $url = $this->junk;
        }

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
        $xml_response = simplexml_load_string($serv_resp);
        if ($xml_response->response_data == "NA") {
            return $xml_response;
        }
        $p = $this->decrypt($xml_response->response_data);
        $p = explode('|', $p);
        $fine_params = [];
        foreach ($p as $param) {
            if (empty($param)) {
                continue;
            }

            $param = explode('=', $param);
            if (isset($param[0])) {
                $fine_params[$param[0]] = $param[1];
            }
        }
        return $fine_params;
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

        if ($post && is_array($post) && count($post) > 0) {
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
    
    function statusEncrypt($plaintext, $key )
    {
        $iv = "0000000000000000";
        $method = 'AES-256-CBC'; // AES-128-CBC
        $encrypted = openssl_encrypt($plaintext, $method, $key, OPENSSL_RAW_DATA, $iv);
        $encrypted1 = base64_encode($encrypted);
        return $encrypted1;
    }
    
    function statusDecrypt($ciphertext, $key) 
    {
        pr($ciphertext);
        $iv = "0000000000000000";
        $method = 'AES-256-CBC'; // AES-128-CBC
        $dec = base64_decode($ciphertext);
        $plaintext = openssl_decrypt($dec, $method, $key, OPENSSL_RAW_DATA, $iv);
        
        return $this->unpad($plaintext);
    }
    
    private function unpad($dec) 
    {
        $last = substr($dec, strlen($dec) - 1, 1);
        $pad_n = ord($last);
        if ($pad_n > 0 && $pad_n <= 16) {
            //Unpad this number
            $index = strlen($dec) - $pad_n;
            $new_str = substr($dec, 0, $index);
            return $new_str;
        }
        return $dec;
    }

}
