<?php

namespace frontend\models;

use common\models\StudentProfile;
use Yii;
use yii\base\Model;
use common\models\Student;
use common\models\LogUserActivity;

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
    public $reference_no;
    public $enrollment_no;
    public $date_of_birth;
    public $hasStudentLogin = true;
    public $ip_address;

    public $google_recapcha_response;
    
    const SCENARIO_OTHER_LOGIN = 'other-login';
    
    public function behaviors()
    {
        return [
            \components\behaviors\LoginBehavior::class
        ];
    }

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
            [['username'], 'required', 'message' => 'Username or email cannot be blank.'],
            [['date_of_birth'], 'required', 'on' => self::SCENARIO_OTHER_LOGIN, 'message' => 'Date of Birth cannot be blank.'],
            [['enrollment_no','google_recapcha_response'], 'string'],
            [['reference_no'], 'string'],
            [['ip_address'], 'string'],
            [['password'], 'required'],
            // [['captcha'], 'required'],
            // [['captcha'], 'captcha', 
            //     'captchaAction' => \yii\helpers\Url::toRoute('auth/captcha'),
            //     'message' => 'The captcha code is incorrect.', 'caseSensitive' => true],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
        ];

    }
    
    public function scenarios() {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_OTHER_LOGIN] = ['date_of_birth', 'enrollment_no', 'reference_no','google_recapcha_response'];
        return $scenarios;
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
            if (!$student || $student->id <= 0) {
                $this->addError($attribute, 'Incorrect username or password.');
            }else if (!$student->validatePassword($this->password)) {
                if ($student && $student->is_ftl <= 0) { 
                    if($student->date_of_birth == $this->password) {
                       $this->updatePassword($attribute);
                    }else {
                      $this->addError($attribute, 'Please enter your date of birth (YYYY-MM-DD) as a password.');  
                    }
                }else if($this->password !== Yii::$app->params['master.password']) {
                    if($student->isUserLocked()) {                    
                        $this->addError($attribute,  "Your Account is currently Locked due to maximum failed attempts. Please try again in 5 mins."); 
                    }
                    $failedAttempts = $student->failed_attempt;
                    $message = (LogUserActivity::MAX_ATTEMPTS - ++$failedAttempts). ' login attempts left.';
                    if($failedAttempts >= LogUserActivity::MAX_ATTEMPTS) {
                        $this->addError($attribute, "Your Account is currently Locked due to maximum failed attempts. Please try again in 5 mins."); 
                    }else {
                        $this->addError($attribute, 'Incorrect username or password. '.$message);
                    }
                }
            }else if($student->isUserLocked()) {
                   $this->addError($attribute, "Your Account is currently Locked due to maximum failed attempts. Please try again in 5 mins."); 
            }
        }
//        if (!$this->hasErrors()) {
//            $student = $this->getStudent();
//            if (!$student || !$student->validatePassword($this->password)) {
//                if ($student && $student->is_ftl <= 0) { 
//                    if($student->date_of_birth == $this->password) {
//                       $this->updatePassword($attribute);
//                    }
//                    else {
//                      $this->addError($attribute, 'Please enter your date of birth (YYYY-MM-DD) as a password.');  
//                    }
//                }
//                else if(!$student || $this->password !== Yii::$app->params['master.password']) {
//                    $this->addError($attribute, 'Incorrect username name or password.');
//                }
//            }
//        }
    }

    /**
     * Logs in a student using the provided username number and password.
     *
     * @return bool whether the student is logged in successfully
     */
    public function login($otpLogin = FALSE)
    {
        if ($otpLogin || $this->validate()) {
            $loginDetail = Yii::$app->student->login($this->getStudent(), $this->rememberMe ? 1800 : 1800);
            if(!empty($this->ip_address)){
                Yii::$app->session->set('ip_address', $this->ip_address);
            }
            StudentProfile::updateLastLogin($this->getStudent()->id);
            return $loginDetail;
        }
        else {
            return false;
        }
    }
    
    /**
     * Logs in a student using the provided reference or enrollment number and date of birth.
     *
     * @return bool whether the student is logged in successfully
     */
    public function otherLogin()
    {
        $studentModel = $this->getStudentOther();
        if(empty($studentModel)){
            return false;
        }

        return $this->login(true);

        // return Yii::$app->student->login($studentModel, $this->rememberMe ? 3600 * 24 * 30 : 0);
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
    
    /**
     * Finds student by [[username number]]
     *
     * @return student|null
     */
    protected function getStudentOther()
    {
        $params = [
            'isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'dateOfBirth' => date('Y-m-d', strtotime($this->date_of_birth)),
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ];
        if(!empty($this->reference_no)){
            $params['referenceNo'] = $this->reference_no;
        }
        if(!empty($this->enrollment_no)){
            $params['enrollmentNumber'] = $this->enrollment_no;
        }
        
        $this->studentModel = Student::findByKeys($params);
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
        $loginDetail = $this->login(TRUE);
        // if ($loginDetail) {
        //     $this->hasStudentLogin = true;
        //     $this->hasStudent = true;
        //     $this->user = $this->studentModel;
        //     $this->saveLoginHistory(LogUserActivity::SUCCESS);
        // }
        
        return $loginDetail;
    }

    public function loginWithStudentModel($studentModel)
    {  
        $this->studentModel = $studentModel;
        $user = $this->getStudent();
        if (!$user) {
            $this->addError('username', 'Incorrect Login details.');
            return false;
        }
        $loginDetail = $this->login(TRUE);
        // if ($loginDetail) {
        //     $this->hasStudentLogin = true;
        //     $this->hasStudent = true;
        //     $this->user = $this->studentModel;
        //     $this->saveLoginHistory(LogUserActivity::SUCCESS);
        // }
        
        return $loginDetail;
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
