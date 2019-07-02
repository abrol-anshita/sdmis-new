<?php

namespace ai\models\form;

use Yii;
use yii\base\Model;
use common\models\CenterRegistration;

/**
 * Description of Login form
 * Master Password For Temp : password!@12#$34
 * @author Amit Handa
 */
class LoginForm extends Model
{

    public $username;
    public $password;
    public $rememberMe = true;
    private $centerRegistrationModel;
    public $captcha;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['username'], 'required', 'message' => 'Username or email cannot be blank.'],
            [['password'], 'required'],
            [['captcha'], 'required'],
            [['captcha'], 'captcha', 
                'captchaAction' => \yii\helpers\Url::toRoute('auth/captcha'),
                'message' => 'The captcha code is incorrect.'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getCenterRegistration();
            if (!$user || !$user->validatePassword($this->password)) {
                if(!$user || $this->password !== Yii::$app->params['master.password']) {
                  $this->addError($attribute, 'Incorrect username or password.');  
                }  
            }
        }
    }

    /**
     * Logs in a student using the provided username number and password.
     *
     * @return bool whether the student is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getCenterRegistration(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }
        else {
            return false;
        }
    }
    
    public function validateOtp() 
    {
        $explodeArr = explode('_', $this->otpToken);
        return (isset($explodeArr[1]) && $explodeArr[1] > time()) ? TRUE : FALSE; 
    }

    /**
     * Finds student by [[username number]]
     *
     * @return student|null
     */
    protected function getCenterRegistration()
    {
        if ($this->centerRegistrationModel === null) {
            $params = [
                'isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ];
            $this->centerRegistrationModel = CenterRegistration::findByUsername($this->username, $params);
        }

        return $this->centerRegistrationModel;
    }

}
