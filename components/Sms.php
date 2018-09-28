<?php

namespace components;

/**
 * Description of SMS
 *
 * @author Ravi
 */
class Sms extends \yii\base\Component
{
    const API_FOXXGLOVE = 'foxglove';
    const API_JUSTSMS = 'justsms';
    const API_SMSBUSINESS = 'smsbusiness';
    
    const SB_GATEWAY_URL = 'http://smsbusiness.in/api/pushsms.php';
    const SB_PROFILE_ID = '922450';
    const SB_API_KEY = '010Ev2vg0OprA9lLY63canOT3eYvw';
    const SB_SENDER_ID = 'NIOSHQ';
    
    public $username;
    public $password;
    public $apiKey;
    public $senderId;
    public $apiUrl;
    public $type;
    public $response = [];
    public $callbackUrl = 'http://sms.foxxglove.com/api/mt/GetDelivery';

    public function send($mobile, $message)
    {
        if ($this->type === self::API_FOXXGLOVE) {
            $this->foxxGlove($mobile, $message);
        }
        else if ($this->type == self::API_JUSTSMS) {
            $this->justSms($mobile, $message);
        }
        else if ($this->type == self::API_SMSBUSINESS) {
            $this->smsBusiness($mobile, $message);
        }
    }

    public function foxxGlove($mobile, $message)
    {
        $response = \components\Helper::httpGet($this->apiUrl . "?APIKey=$this->apiKey&senderid=$this->senderId&channel=Trans&DCS=0&flashsms=0&number=$mobile&text=$message");
        $decodeResponse = json_decode($response, TRUE);

        $this->response['success'] = FALSE;
        $this->response['response'] = $response;
        $this->response['message'] = 'SEND';

        if ($decodeResponse['ErrorCode'] === '000') {
            $this->response['success'] = TRUE;
            $this->response['message'] = 'FAILED';
        }
    }

    public function justSms($mobile, $message)
    {
        // do it later if needed
    }

    public function foxxgloveCallbackDetails($jobId, $params = [])
    {
        $response = \components\Helper::httpGet($this->deliveryApiUrl . "?APIKey=$this->apiKey&jobid={$jobId}");
        $this->response = $response;
    }
    
    public function smsBusiness($mobileNo = NULL, $message = NULL)
    {
        if(empty($mobileNo) || empty($message)){
            return false;
        }
        $message = trim($message);
        $message = str_replace (' ', '%20', $message);
        
        $url = self::SB_GATEWAY_URL.'?usr='. self::SB_PROFILE_ID.'&key='. self::SB_API_KEY.'&sndr='. self::SB_SENDER_ID.'&ph='.$mobileNo.'&text='.$message.'&rpt=1';
        $response = \components\Helper::httpGet($url);
        $decodeResponse = json_decode($response, TRUE);

        $this->response['success'] = FALSE;
        $this->response['response'] = $response;
        $this->response['message'] = 'SEND';

        if ($decodeResponse['ErrorCode'] === '000') {
            $this->response['success'] = TRUE;
            $this->response['message'] = 'FAILED';
        }
    }
    
    public function __otpTemplate($otp)
    {
        return 'Dear User, Your generated PIN(OTP) is ' . $otp . ' Please validate through this OTP code. From NIOS HQ';
    }
}
