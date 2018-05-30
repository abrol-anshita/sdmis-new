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
        if ($this->type === sel::API_FOXXGLOVE) {
            $this->foxxGlove($mobile, $message);
        }
        else if ($this->type == self::API_JUSTSMS) {
            $this->justSms($mobile, $message);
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

}
