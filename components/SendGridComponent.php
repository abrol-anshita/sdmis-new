<?php

namespace components;

use Yii;

class SendGridComponent extends \yii\base\Component {

    public $apiKey;
    public $sendGridErrors;

    public function init() {
        $this->apiKey = Yii::$app->params['sendGrid.apiKeyNIOS'];

        parent::init();
    }

    public function sendEmail($params) {
        $options = array(
            'turn_off_ssl_verification' => true
        );

        //Initialize Send Grid API
        $sendgrid = new \SendGrid($this->apiKey, $options);

        try {
            $email = new \SendGrid\Mail\Mail();
            $email->setFrom($params['fromEmail'], $params['fromName']);
            $email->setSubject($params['subject']);
            if (is_array($params['toEmail']) && count($params['toEmail']) > 0) {
                $email->addTos($params['toEmail']);
                $email->addContent("text/plain", $params['template']);
            } else {
                $email->addTo($params['toEmail'], $params['toName']);
                $email->addContent("text/plain", $params['template']);
            }
            $response = $sendgrid->send($email);
            return TRUE;
        } catch (\SendGrid\Exception $e) {
            foreach ($e->getErrors() as $er) {
                $this->sendGridErrors[] = $er;
            }
            return FALSE;
        } catch (\Exception $e) {
            $this->sendGridErrors[] = $e->getMessage();
            return FALSE;
        }
    }

}
