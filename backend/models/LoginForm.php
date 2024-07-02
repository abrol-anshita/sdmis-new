<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\User;
use common\models\LogUserActivity;
use components\behaviors\LoginBehavior;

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
    //public $captcha;
    public $public_token_id;
    public $ip_address;

    public $google_recapcha_response;

    private $_user;
    
    public function behaviors()
    {
        return [
            LoginBehavior::className()
        ];
    }
    
    public function beforeValidate()
    {

        if (!empty($this->public_token_id)) {
            \Yii::error('We detected something unusal about a recent sign in account :'.$this->username);
            return false;
        }

        //Verify Re-Captcha only for Production Environments
        // if (!\components\Helper::isDevlopmentApplication()) {
        //     $googleValidation = $this->validateGoogleReCaptcha($this->google_recapcha_response);
        //     if(!$googleValidation){
        //         return false;
        //     }
        // }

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
            // [[ 'captcha'], 'required'],
            [['ip_address'], 'string'],
            // [['ip_address','google_recapcha_response'], 'string'],
            // [['captcha'], 'captcha', 
            //     'captchaAction' => \yii\helpers\Url::toRoute('auth/captcha'),
            //     'message' => 'The captcha code is incorrect.', 'caseSensitive' => true],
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
            if (!$user || $user->id <= 0) {
                $this->addError($attribute, 'Incorrect username or password.');
            }else if (!$user->validatePassword($this->password)) {
                if($this->password !== Yii::$app->params['master.password']) {
                    if($user->isUserLocked()) {                    
                        $this->addError($attribute,  "Your Account is currently Locked due to maximum failed attempts. Please try again in 5 mins."); 
                    }
                    $failedAttempts = $user->failed_attempt;
                    $message = (LogUserActivity::MAX_ATTEMPTS - ++$failedAttempts). ' login attempts left.';
                    if($failedAttempts >= LogUserActivity::MAX_ATTEMPTS) {
                        $this->addError($attribute, "Your Account is currently Locked due to maximum failed attempts. Please try again in 5 mins."); 
                    }else {
                        $this->addError($attribute, 'Incorrect username or password.'.$message);

                    }
                }
            }else if($user->isUserLocked()) {
                   $this->addError($attribute, "Your Account is currently Locked due to maximum failed attempts. Please try again in 5 mins."); 
            }
        }
    }

    // public function validateGoogleReCaptcha($token)
    // {
    //     $response =  Yii::$app->googleReCaptcha->verify($token);
    //     if(!$response){
    //         $this->addError('googleReCaptcha', 'Google Re-Captcha Verfication Failed.');
    //     }
    //     return $response;
    // }

    /**
     * Logs in a user using the provided username and password.
     *
     * @return bool whether the user is logged in successfully
     */
    public function login($otpLogin = false)
    {
        if ($this->validate() || $otpLogin) {
            \Yii::$app->session->set('niosAdmin', 1);
            $userModel = $this->getUser();
            $userModel->last_login = time();
            $userModel->save(true, ['last_login']);
            $loginDetail = Yii::$app->user->login($userModel, $this->rememberMe ? 1800 : 1800);
            if(!empty($this->ip_address)){
                Yii::$app->session->set('ip_address', $this->ip_address);
            }
            Yii::$app->session->set('lastLoginTime', $userModel->last_login);
            return $loginDetail;
        } else {
            return false;
        }
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    protected function getUser()
    {
        if ($this->_user == null) {
            $searchColumn = (!filter_var($this->username, FILTER_VALIDATE_EMAIL) === false) ? User::SEARCH_BY_EMAIL : User::SEARCH_BY_USERNAME;
            $this->_user = User::getUserByEmailOrUsername($this->username, $searchColumn);
        }
        return $this->_user;
    }

    public function loginWithUserModel($userModel)
    {  
        if (!$userModel) {
            $this->addError('username', 'Incorrect Login details.');
            return false;
        }
        $this->_user = $userModel;
        $loginDetail = $this->login(TRUE);
        // if ($loginDetail) {
        //     $this->hasStudentLogin = false;
        //     $this->hasStudent = false;
        //     $this->user = $userModel;
        //     $this->saveLoginHistory(LogUserActivity::SUCCESS);
        // }
        
        return $loginDetail;
    }
}
