<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Password reset request form
 */
class PasswordResetRequestForm extends Model
{
    public $email;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'exist',
                'targetClass' => '\common\models\Student',
                'filter' => ['is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES],
                'message' => 'There is no user with this email address.'
            ],
        ];
    }

    /**
     * Sends an email with a link, for resetting the password.
     *
     * @return bool whether the email was send
     */
    public function sendEmail()
    {
        /* @var $user User */
        $student = \common\models\Student::findOne([
            'is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'email' => $this->email,
        ]);

        if (!$student) {
            return false;
        }
        
        if (!\common\models\Student::isPasswordResetTokenValid($student->password_reset_token)) {
            $student->generatePasswordResetToken();
            if (!$student->save()) {
                return false;
            }
        }
        $templateModel = \common\models\MessageTemplate::findByType(\common\models\MessageTemplate::TEMPLATE_EMAIL, [
                        'service' => \common\models\MessageTemplate::SERVICE_RESET_PASSWORD
        ]);
        if(empty($templateModel)){
            return;
        }
        
        $resetLink = Yii::$app->urlManager->createAbsoluteUrl(['/auth/reset-password', 
            'token' => $student->password_reset_token]);
        $templateParams = [
            'name' => $student->name,
            'staticPath' => Yii::$app->params['staticHttpPath'],
            'content' => $templateModel['template'],
            'resetLink' => $resetLink
        ];
        $emailParams = [
            'fromName' => 'NIOS TEAM',
            'fromEmail' => 'admin@nios.ac.in',
            'toName' => $student->name,
            'toEmail' => $student->email,
            'template' => Yii::$app->template->GenerateTemplate($templateParams),
            'subject' => 'Reset Password'
        ];
        $result = Yii::$app->sendgrid->sendEmail($emailParams);
        return $result;
    }
}
