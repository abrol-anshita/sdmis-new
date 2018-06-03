<?php
use Yii;

class SendGridComponent extends \yii\base\Component
{

    public $apiKey;
    public $sendGridErrors;

    public function init()
    {
        $this->apiKey = Yii::$app->params['sendGrid.apiKey'];

        parent::init();
    }

    public function sendEmail($params)
    {
        $options = array(
            'turn_off_ssl_verification' => true
        );

        //Initialize Send Grid API
        $sendgrid = new \SendGrid($this->apiKey, $options);

        try {

            $mail = new \SendGrid\Mail();
            $from = new \SendGrid\Email($params['fromName'], $params['fromEmail']);
            $mail->setFrom($from);
            $mail->setSubject($params['subject']);
            $personalization = new \SendGrid\Personalization();
            if (is_array($params['toEmail']) && count($params['toEmail']) > 0) {
                foreach ($params['toEmail'] as $details) {
                    $email = new \SendGrid\Email($details['name'], $details['email']);
                    $personalization->addTo($email);
                    $mail->addPersonalization($personalization);
                }
            }
            else {
                $email = new \SendGrid\Email($params['toName'], $params['toEmail']);
                $personalization->addTo($email);
                $mail->addPersonalization($personalization);
            }

            $content = new \SendGrid\Content("text/html", $params['template']);
            $mail->addContent($content);
            $sendgrid->client->mail()->send()->post($mail);

            return TRUE;
        }
        catch (\SendGrid\Exception $e) {
            foreach ($e->getErrors() as $er) {
                $this->sendGridErrors[] = $er;
            }
            return FALSE;
        }
        catch (\Exception $e) {
            $this->sendGridErrors[] = $e->getMessage();
            return FALSE;
        }
    }

}
