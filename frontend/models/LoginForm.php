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

    public $enrollment_no;
    public $password;
    public $rememberMe = true;
    private $_student;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // enrollment_no and password are both required
            [['enrollment_no'], 'required', 'message' => 'Enrollment number cannot be blank.'],
            [['password'], 'required'],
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
                $this->addError($attribute, 'Incorrect enrollment number or password.');
            }
        }
    }

    /**
     * Logs in a student using the provided enrollment number and password.
     *
     * @return bool whether the student is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->student->login($this->getStudent(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }
        else {
            return false;
        }
    }

    /**
     * Finds student by [[enrollment number]]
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
            $this->_student = Student::findByEnrollmentNumber($this->enrollment_no, $params);
        }

        return $this->_student;
    }

}
