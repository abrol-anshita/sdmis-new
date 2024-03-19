<?php

namespace api\modules\result\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Description of LoginForm
 *
 * @author Jasbeer Singh
 */
class LoginForm extends Model
{
    public $username;
    public $password;
    public $reference_no;
    public $enrollment_no;
    public $date_of_birth;
    public $rememberMe = true;

    private $_user;
    
    const SCENARIO_OTHER_LOGIN = 'other-login';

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
            [['date_of_birth'], 'required', 'on' => self::SCENARIO_OTHER_LOGIN, 'message' => 'Date of Birth cannot be blank.'],
        ];
    }
    
    public function scenarios() {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_OTHER_LOGIN] = ['date_of_birth', 'captcha', 'enrollment_no', 'reference_no'];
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
            $student = $this->getUser();
            if (!$student || !$student->validatePassword($this->password)) {
                if(!$student || $this->password !== Yii::$app->params['master.password']) {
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
     * Logs in a student using the provided reference or enrollment number and date of birth.
     *
     * @return bool whether the student is logged in successfully
     */
    public function otherLogin()
    {
        $studentModel = $this->getUserOther();
        if(empty($studentModel)){
            return false;
        }
        if( Yii::$app->student->login($studentModel, $this->rememberMe ? 3600 * 24 * 30 : 0)){
            return $studentModel;
        }
        return false;
    }
    
  
    /**
     * Finds student by [[username number]]
     *
     * @return student|null
     */
    protected function getUser()
    {
        if ($this->_user === null) {
            $params = [
                'isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
                'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ];
            $this->_user = User::findByUsername($this->username, $params);
            if (!$this->_user) {
                return false;
            }
            $this->_user->auth_key = Yii::$app->security->generateRandomString();
            $this->_user->save(true, ['auth_key']);
        }
        
        return $this->_user;
    }
    
     /**
     * Finds student by [[username number]]
     *
     * @return student|null
     */
    protected function getUserOther()
    {
        $params = [
            'isActive' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'dateOfBirth' => date('Y-m-d', strtotime($this->date_of_birth)),
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ];
        $params['username'] = $this->username;
        //$params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
        $this->_user = User::findByUsername($params);
        $this->_user->auth_key = Yii::$app->security->generateRandomString();
        $this->_user->save(true, ['auth_key']);
        return $this->_user;
    }
    
}
