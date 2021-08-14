<?php

namespace api\modules\v1\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Description of LoginForm
 *
 * @author Nitish
 */
class LoginForm extends Model
{
    public $username;
    public $password;

    private $_student;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['username'], 'required','message' => 'Username or email cannot be blank.'],
            [[ 'password'], 'required'],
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
            return $this->getUser();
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
            $searchColumn = (!filter_var($this->username, FILTER_VALIDATE_EMAIL) === false) ? User::SEARCH_BY_EMAIL : User::SEARCH_BY_USERNAME;
            $this->_user = User::getUserByEmailOrUsername($this->username, $searchColumn);
            $this->_user->auth_key = Yii::$app->security->generateRandomString();
            $this->_user->save(true, ['auth_key']);
        }
        return $this->_user;
    }
    
     /**
     * Logs in a user using the provided username and password.
     *
     * @return bool whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return $this->getStudent();
        }
        return false;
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
        return Yii::$app->student->login($studentModel, $this->rememberMe ? 3600 * 24 * 30 : 0);
    }
    
  
    /**
     * Finds student by [[username number]]
     *
     * @return student|null
     */
    protected function getStudent()
    {
       if ($this->_student === null) {
            $params = [
                'isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ];
            $this->_student = Student::findByUsername($this->username, $params);
            $this->_student->auth_key = Yii::$app->security->generateRandomString();
            $this->_student->save(true, ['auth_key']);
        }
        
        return $this->_student;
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
    
}
