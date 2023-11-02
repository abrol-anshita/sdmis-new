<?php
namespace result\models\form;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Description of Login form
 * 
 * @author Pawan Kumar
 */
class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;
    public $captcha;
    public $google_recapcha_response;

    private $_user;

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

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['username'], 'required','message' => 'Username or email cannot be blank.'],
            [[ 'password'], 'required'],
            [['google_recapcha_response'], 'string'],
            // [[ 'captcha'], 'required'],
            // [['captcha'], 'captcha', 
            //     'captchaAction' => \yii\helpers\Url::toRoute('auth/captcha'),
            //     'message' => 'The captcha code is incorrect.'],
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
            $user = $this->getUser();
            if (!$user || !$user->validatePassword($this->password)) {
                if(!$user || $this->password !== Yii::$app->params['master.password']) {
                  $this->addError($attribute, 'Incorrect username or password.');  
                }  
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     *
     * @return bool whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        } 
        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    protected function getUser()
    {
        if ($this->_user == null) {
            $params = [
                'roleId' => [
                    \common\models\Role::ROLE_SUPERADMIN,
                    \common\models\Role::ROLE_SUBADMIN,
                    \common\models\Role::ROLE_RESULT_MANAGER,
                ]
            ];
            $searchColumn = (!filter_var($this->username, FILTER_VALIDATE_EMAIL) === false) ? User::SEARCH_BY_EMAIL : User::SEARCH_BY_USERNAME;
            $this->_user = User::getUserByEmailOrUsername($this->username, $searchColumn, $params);
        }
        return $this->_user;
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
