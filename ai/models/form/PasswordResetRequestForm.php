<?php
namespace ai\models\form;

use Yii;
use yii\base\Model;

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
                'targetClass' => '\common\models\CenterRegistration',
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
        $centerRegistrationModel = \common\models\CenterRegistration::findOne([
                    'is_active' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                    'email' => $this->email,
        ]);

        if (!$centerRegistrationModel) {
            return FALSE;
        }

        if (!\common\models\CenterRegistration::isPasswordResetTokenValid($centerRegistrationModel->password_reset_token)) {
            $centerRegistrationModel->generatePasswordResetToken();
            if ($centerRegistrationModel->save()) {
                \Yii::$app->email->centerRegistrationResetPasswordEmail($centerRegistrationModel->id);
                return TRUE;
            }
        }

        return FALSE;
    }

}
