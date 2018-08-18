<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Student;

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
    private $_student;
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
            if ($student && $student->is_ftl <= 0) {
                $this->addError($attribute, 'We are improving application performance so you do not able to login currently & will be back shortly');
            }
            else
            if (!$student || !$student->validatePassword($this->password)) {
                if ($student && $student->is_ftl <= 0) {
                    $this->addError($attribute, 'Your password has been reset due to technical issue with server. Please use mobile number as a password.');
                }
                else {
                    $this->addError($attribute, 'Incorrect username number or password.');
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
        return false;
        if ($this->validate()) {
            Student::updateAll(['is_ftl' => 1], 'id=:id', [':id' => $this->_student->id]);
            return Yii::$app->student->login($this->getStudent(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }
        else {
            return false;
        }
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
        }
        
        return $this->_student;
    }

}
