<?php

namespace components;

/**
 * Description of SMS
 *
 * @author Ravi
 */
class Sms extends \yii\base\Component
{

    public $username;
    public $password;
    public $apiKey;
    public $senderId;
    public $apiUrl;
    public $type;
    public $response = [];
    public $deliveryApiUrl = 'http://sms.foxxglove.com/api/mt/GetDelivery';

    public function send($mobile, $message)
    {
        if ($this->type === \common\models\Integration::API_FOXXGLOVE) {
            $this->foxxGlove($mobile, $message);
        }
        else {
            $this->justSms($mobile, $message);
        }
    }

    public function foxxGlove($mobile, $message)
    {
        $response = \components\Helper::httpGet($this->apiUrl . "?APIKey=$this->apiKey&senderid=$this->senderId&channel=Trans&DCS=0&flashsms=0&number=$mobile&text=$message");
        $decodeResponse = json_decode($response, TRUE);

        $this->response['success'] = FALSE;
        $this->response['message'] = $decodeResponse['ErrorMessage'];
        if ($decodeResponse['ErrorCode'] === '000') {
            $this->response['success'] = TRUE;
            $this->response['message'] = 'SENT';
        }
    }

    public function justSms($mobile, $message)
    {
        $response = file_get_contents($this->apiUrl . "?username=$this->username&pass=$this->password&senderid=$this->senderId&dest_mobileno=$mobile&message=$message");

        $this->response['success'] = FALSE;
        $this->response['message'] = $response;

        if (empty($response)) {
            $this->response['success'] = TRUE;
            $this->response['message'] = 'SENT';
        }
    }

    
    public function reteriveSmsDetail($jobId, $params = [])
    {
        $response = \components\Helper::httpGet($this->deliveryApiUrl . "?APIKey=$this->apiKey&jobid={$jobId}");
        $this->response = $response;
    }

}
