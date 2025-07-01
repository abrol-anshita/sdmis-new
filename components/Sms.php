<?php

namespace components;

use Yii;

/**
 * Description of SMS
 *
 * @author Ravi
 */
class Sms extends \yii\base\Component
{

    const API_SMSBUSINESS = 'smsbusiness';
    const API_EZYSMS = 'ezysms';
    const API_C2C = 'c2c';
    const API_MBT = 'mbt';
    
    public $type;
    protected $loadConfig = [];
    public $response = [];

    public function send($mobile, $params = [])
    {
        $message = isset($params['message']) ? $params['message'] : null;
        if ($message == null && isset($params['otp'])) {
            $message = $this->__otpTemplate($params['otp']);
        }
        $message = str_replace(' ', '%20', trim($message));
        $mobiles = is_array($mobile) ? implode(',', $mobile) : $mobile;
        if ($this->type == self::API_SMSBUSINESS) {
            $this->loadConfig = [
                'userId' => '922450',
                'apiKey' => '010Ev2vg0OprA9lLY63canOT3eYvw',
                'senderId' => 'NIOSHQ'
            ];
            return $this->smsBusiness($mobiles, $message);
        }

        if ($this->type == self::API_EZYSMS) {
            $this->loadConfig = [
                'username' => 'Niosotp',
                'password' => '808675',
                'senderId' => 'HQNIOS',
                'PEID' => '1001444940000021775',
                'templateid' => '1007161587342820880'
            ];
            return $this->_sendEzysms($mobiles, $message);
        }
         if ($this->type == self::API_C2C) {
            $this->loadConfig = [
                'ukey' => 'Itu7DaiyPYs80PguC9bfWVy9T',
                'language' => '0',
                'credittype' => '2',
                'senderid'=> 'HQNIOS',
                'PEID' => '1001444940000021775',
                'templateid' => 0
            ];
            return $this->_sendC2Csms($mobiles, $message);
        }
        if ($this->type == self::API_MBT) {
            $this->loadConfig = [
                'key' => 'aHNpwWoh',
                'entityid' => '1001444940000021775',
                'from' => 'HQNIOS',
                'templateid' => '1007161587342820880'
            ];
            return $this->_sendMBTsms($mobiles, $message);
        }
        return false;
    }

    public function sendMessage($mobile, $templateId, $params = [])
    {
        $message = isset($params['message']) ? $params['message'] : null;
        if ($message == null && isset($params['otp'])) {
            $message = $this->__otpTemplate($params['otp']);
        }
        $message = str_replace(' ', '%20', trim($message));
        $mobiles = is_array($mobile) ? implode(',', $mobile) : $mobile;
        if ($this->type == self::API_SMSBUSINESS) {
            $this->loadConfig = [
                'userId' => '922450',
                'apiKey' => '010Ev2vg0OprA9lLY63canOT3eYvw',
                'senderId' => 'NIOSHQ'
            ];
            return $this->smsBusiness($mobiles, $message);
        }

        if ($this->type == self::API_EZYSMS) {
            $this->loadConfig = [
                'username' => 'Niosotp',
                'password' => '808675',
                'senderId' => 'HQNIOS',
                'PEID' => '1001444940000021775',
                'templateid' => $templateId
            ];
            return $this->_sendEzysms($mobiles, $message);
        }
        if ($this->type == self::API_MBT) {
            $this->loadConfig = [
                'key' => 'aHNpwWoh',
                'entityid' => '1001444940000021775',
                'from' => 'HQNIOS',
                'templateid' => $templateId
            ];
            return $this->_sendMBTsms($mobiles, $message);
        }

        if ($this->type == self::API_C2C) {
            $this->loadConfig = [
                'ukey' => 'Itu7DaiyPYs80PguC9bfWVy9T',
                'language' => '0',
                'credittype' => '2',
                'senderid'=> 'HQNIOS',
                'PEID' => '1001444940000021775',
                'templateid' => 0
            ];
            return $this->_sendC2Csms($mobiles, $message);
        }
        return false;
    }

    public function smsBusiness($mobiles, $message)
    {
        $url = 'http://smsbusiness.in/api/pushsms.php?usr=' . $this->loadConfig['userId'] . '&key=' . $this->loadConfig['apiKey'] . '&sndr=' . $this->loadConfig['senderId'] . '&ph=' . $mobiles . '&text=' . $message . '&rpt=1';
        $response = \components\Helper::httpGet($url);
        $decodeResponse = json_decode($response, TRUE);

        return ($decodeResponse['ErrorCode'] === '000') ? false : true;
    }

    protected function _sendEzysms($mobiles, $message)
    {
        $url = "http://push.ezysms.in/api.php?username={$this->loadConfig['username']}&password={$this->loadConfig['password']}&sender={$this->loadConfig['senderId']}&sendto=$mobiles&message=$message&PEID={$this->loadConfig['PEID']}&templateid={$this->loadConfig['templateid']}";
        $response = \components\Helper::httpGet($url);
        if (!empty($response)) {
            $responseArr = explode('=', $response);
            return (!empty($responseArr[1])) ? true : false;
        }
        return false;
    }
    
     protected function _sendC2Csms($mobiles, $message)
    {
        $url= "http://125.16.147.178/VoicenSMS/webresources/CreateSMSCampaignGet?ukey={$this->loadConfig['ukey']}&msisdn=$mobiles&language={$this->loadConfig['language']}&credittype={$this->loadConfig['credittype']}&senderid={$this->loadConfig['senderid']}&templateid={$this->loadConfig['templateid']}&message=$message&filetype=2";
        //echo $url;exit;
        //$url = "http://push.ezysms.in/api.php?username={$this->loadConfig['username']}&password={$this->loadConfig['password']}&sender={$this->loadConfig['senderId']}&sendto=$mobiles&message=$message&PEID={$this->loadConfig['PEID']}&templateid={$this->loadConfig['templateid']}";
        $response = \components\Helper::httpGet($url);
        $decodeResponse = json_decode($response, TRUE);
        return ($decodeResponse['status'] === 'failure') ? false : true;
    }

    protected function _sendMBTsms($mobiles, $message)
    {
        $url= "https://api.mbtsms.co/api/sms?key={$this->loadConfig['key']}&from={$this->loadConfig['from']}&to=$mobiles&body=$message&templateid={$this->loadConfig['templateid']}&entityid={$this->loadConfig['entityid']}";
        $response = \components\Helper::httpGet($url);
        $decodeResponse = json_decode($response, TRUE);
        return ($decodeResponse['status'] === 'failure') ? false : true;
    }
    
    public function __otpTemplate($otp)
    {
        //return 'Dear User, Your generated PIN(OTP) is ' . $otp . ' Please validate through this OTP code. From NIOS HQ';
        return 'Dear User, Your OTP generated PIN(OTP) is ' . $otp . ' . Please validate through this OTP code. NIOS HQ';
    }

}
