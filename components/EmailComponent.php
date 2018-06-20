<?php

namespace common\components;

use Yii;

/**
 * Description of EmailComponent
 *
 * @author Ravi
 */
class EmailComponent extends \yii\base\Component
{

    const USE_STANDARD_MAILER = 'standard';
    const USE_SENDGRID_MAILER = 'sendgrid';

    public function welcomeEmail($params = NULL)
    {
        
    }

    public function forgotPasswordEmail($params = NULL)
    {
        
    }

    public function sendContactUsEmail($params = NULL)
    {
        
    }

    protected function sendStandardEmail($emailParams)
    {
        \Yii::$app->mailer->compose()
                ->setFrom([$emailParams['fromEmail'] => $emailParams['fromName']])
                ->setTo([$emailParams['toEmail'] => $emailParams['toName']])
                ->setSubject($emailParams['subject'])
                ->setHtmlBody($emailParams['template'])
                ->send();

        return TRUE;
    }

}
