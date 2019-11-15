<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace components;

/**
 * Description of Icici
 *
 * @author Ravi
 */
class Icici extends \yii\base\Component
{

    public $merchantKey;
    public $aesKey;
    public $submerchantKey;
    public $returnUrl;
    public $environment = 'dev'; //PROD
    public $payMode;
    public $defaultStatus;
    public $verifyUrl = 'https://eazypay.icicibank.com/EazyPGVerify';
    public $response;
    public $postData;
    public $url;
    public $referenceNo;
    public $amount;

    public function __construct($config = [])
    {
        $this->initParams($config);
    }

    public function initParams($config)
    {
        if(!isset($config['paymentMethod']) || empty($config['paymentMethod'])) {
            throw new exceptions\AppException("Invalid ICICI Payment Method.");
        }
        
        $this->environment = \Yii::$app->params['icici.enabled.payment.gateway'];
        $this->merchantKey = \Yii::$app->params['icici']['merchantKey'];
        $this->submerchantKey = \Yii::$app->params['icici']['submerchantKey'];
        $this->aesKey = \Yii::$app->params['icici'][\Yii::$app->params['icici.enabled.payment.gateway']]['aesKey'];
        $this->url = \Yii::$app->params['icici']['url'];
        $this->payMode = \Yii::$app->params['icici']['paymentMode'];
        $this->defaultStatus = \Yii::$app->params['icici']['defaultStatus'];
        $this->response = \Yii::$app->params['rootHttpPath'] . '/payment/icici/response';
    }
    
    public function aes128Encrypt($str, $key)
    {
        $block = mcrypt_get_block_size('rijndael_128', 'ecb');
        $pad = $block - (strlen($str) % $block);
        $str .=str_repeat(chr($pad), $pad);
        return base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $str, MCRYPT_MODE_ECB));
    }
    
    public function retrieveTransactionDetail($transactionId, $params = [])
    {
        $retreiveUrl = $this->verifyUrl . '?ezpaytranid=&amount=&paymentmode=&merchantid=&trandate=&pgreferenceno=' . $transactionId;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $retreiveUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        $response = curl_exec($ch);
        curl_close($ch);
        $this->response = $response;
    }
    
    public function getPaymentUrl($params = [])
    {
        $query = '';
        foreach ($params as $key => $val) {
            $query .= $key . "=" . $val . "&";
        }
        $this->postData = rtrim($query, "&");
    }
    
    public function setRequestParameters()
    {
        print_r($this->referenceNo);die;
        $mandatory_fields = $this->postParams['reference_no'] . "|" . $this->iciciObj->submerchantKey . "|" . $this->postParams['amount'];

        $course = \Yii::$app->student->identity->course_code;
        $optional_fields = $this->postParams['reference_no'] . "|" . \Yii::$app->student->identity->id . "|" . $course . "|" . \Yii::$app->student->identity->stream_code;
       
            // Start Encrypted Form 
            $enc_ref_no = $this->iciciObj->aes128Encrypt($this->postParams['reference_no'], $this->iciciObj->aesKey);
            $enc_amount = $this->iciciObj->aes128Encrypt($this->postParams['amount'], $this->iciciObj->aesKey);
            $enc_submerchant_id = $this->iciciObj->aes128Encrypt($this->iciciObj->submerchantKey, $this->iciciObj->aesKey);
            $enc_return_url = $this->iciciObj->aes128Encrypt($this->iciciObj->response, $this->iciciObj->aesKey);
            $enc_paymode = $this->iciciObj->aes128Encrypt($this->iciciObj->paymentMode, $this->iciciObj->aesKey);
            $enc_mandacory_fields = $this->iciciObj->aes128Encrypt($mandatory_fields, $this->iciciObj->aesKey);
            $enc_optional_fields = $this->iciciObj->aes128Encrypt($optional_fields, $this->iciciObj->aesKey);

            $postParams['merchantid'] = $this->iciciObj->merchantKey;
            $postParams['optional fields'] = $enc_optional_fields;
            $postParams['Reference No'] = $enc_ref_no;
            $postParams['transaction amount'] = $enc_amount;
            $postParams['submerchantid'] = $enc_submerchant_id;
            $postParams['returnurl'] = $enc_return_url;
            $postParams['paymode'] = $enc_paymode;
            $postParams['mandatory fields'] = $enc_mandacory_fields;




           $this->iciciObj->getPaymentUrl($postParams);
////        'https://eazypay.icicibank.com/EazyPG?merchantid=166859&mandatory fields=' . $enrt_mandacory_fields1 . '&optional fields=' . $enrt_optional_fieldss . '&returnurl=' . $enrt_return_url . '&Reference No=' . $enrt_ref_nol . '&submerchantid=' . $enr1_sub_merchant_id . '&transaction amount=' . $enrt_amount1 . '&paymode=' . $enrt_paymode;
        $this->redirect('https://eazypay.icicibank.com/EazyPG?'.$url);
        return $this->renderPartial('icici-redirect', [
                    'action' => $this->iciciObj->url,
                    'paramList' => $this->iciciObj->postData //$postParams //
        ]);
    }

}
