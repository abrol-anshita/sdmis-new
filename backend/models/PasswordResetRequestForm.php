<?php
namespace backend\models;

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
                'targetClass' => '\common\models\User',
                'filter' => ['status' => User::STATUS_ACTIVE],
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
        $user = User::findOne([
                    'status' => User::STATUS_ACTIVE,
                    'email' => $this->email,
        ]);

        if (!$user) {
            return FALSE;
        }

        if (!User::isPasswordResetTokenValid($user->password_reset_token)) {
            $user->generatePasswordResetToken();
            if ($user->save()) {
                \Yii::$app->email->resetAdminPasswordEmail($user->id);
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
