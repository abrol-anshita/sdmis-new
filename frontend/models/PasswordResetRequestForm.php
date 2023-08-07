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
    public $google_recapcha_response;

    /**
     * {@inheritdoc}
     */
    
    public function beforeValidate()
    {

        //Verify Re-Captcha only for Production Environments
        if (!\components\Helper::isDevlopmentApplication()) {
            $googleValidation = $this->validateGoogleReCaptcha($this->google_recapcha_response);
            if(!$googleValidation){
                return false;
            }
        }

        return parent::beforeValidate();
    }
    
    public function rules()
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            [['google_recapcha_response'], 'string'],
            ['email', 'exist',
                'targetClass' => '\common\models\Student',
                'filter' => ['is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES],
                'message' => 'If you are registered with us, please check your registered email for further instructions.'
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
            return FALSE;
        }

        if (!\common\models\Student::isPasswordResetTokenValid($student->password_reset_token)) {
            $student->generatePasswordResetToken();
            if ($student->save()) {
                \Yii::$app->email->resetPasswordEmail($student->id);
                return TRUE;
            }
        }

        return FALSE;
    }
    public function validateGoogleReCaptcha($token)
    {
        $response =  Yii::$app->googleReCaptcha->verify($token);
        if(!$response){
            $this->addError('googleReCaptcha', 'Google Re-Captcha Verfication Failed.');
        }
        return $response;
    }

}
