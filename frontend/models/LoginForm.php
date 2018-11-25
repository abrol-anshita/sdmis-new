<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Student;

/**
 * Description of Login form
 * Master Password For Temp : password!@12#$34
 * @author Pawan Kumar
 */
class LoginForm extends Model
{

    public $username;
    public $password;
    public $rememberMe = true;
    private $studentModel;
    public $captcha;
    public $otpToken;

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
            $student = $this->getStudent();
            if (!$student || !$student->validatePassword($this->password)) {
                if ($student && $student->is_ftl <= 0) { 
                    if($student->date_of_birth == $this->password) {
                       $this->updatePassword($attribute);
                    }
                    else {
                      $this->addError($attribute, 'Please enter your date of birth (YYYY-MM-DD) as a password.');  
                    }
                }
                else if(!$student || $this->password !== Yii::$app->params['master.password']) {
                    $this->addError($attribute, 'Incorrect username name or password.');
                }
            }
        }
    }

    /**
     * Logs in a student using the provided username number and password.
     *
     * @return bool whether the student is logged in successfully
     */
    public function login($otpLogin = FALSE)
    {
        if ($otpLogin || $this->validate()) {
            return Yii::$app->student->login($this->getStudent(), $this->rememberMe ? 3600 * 24 * 30 : 0);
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
    protected function getStudent()
    {
        if (isset($this->otpToken) && !empty($this->otpToken)) {
            if (!$this->validateOtp()) {
                throw new \components\exceptions\AppException("Oops! OTP or Username is invalid or OTP has been expired.");
            }
            if ($this->studentModel === null) {
                $params = [
                    'otpToken' => $this->otpToken,
                    'isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                    'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ];

                $this->studentModel = Student::findByUsername($this->username, $params);

                //If user is already logged in & OTP is wrong
                if (!Yii::$app->student->isGuest && $this->studentModel === NULL) {
                    throw new \components\exceptions\AppException("Oops! OTP or Username is invalid or OTP has been expired.");
                }
            }
        }
        else if ($this->studentModel === null) {
            $params = [
                'isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ];
            $this->studentModel = Student::findByUsername($this->username, $params);
        }

        return $this->studentModel;
    }

    private function updatePassword($attribute)
    {
        try {
            $this->studentModel->password_hash = \Yii::$app->security->generatePasswordHash($this->studentModel->mobile_no);
            $this->studentModel->auth_key = \Yii::$app->security->generateRandomString();
            $this->studentModel->api_auth_token = \Yii::$app->security->generateRandomString();
            $this->studentModel->is_ftl =1;
            $this->studentModel->save(TRUE, ['password_hash', 'auth_key', 'api_auth_token', 'is_ftl']);
        }
        catch (\Exception $ex) {
            $this->addError($attribute, 'Oops! Your login has been blocked. Please contact with administrator.');  
            return FALSE;        
        }
        return TRUE;
    }
    
    public function loginWithOtp()
    {  
        $user = $this->getStudent();
        if (!$user) {
            $this->addError('username', 'Incorrect Login details.');
            return false;
        }
        
        return $this->login(TRUE);
    }

}
