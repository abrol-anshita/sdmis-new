<?php
namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Student;
use components\Helper;

/**
 * Password reset form
 */
class ChangePasswordForm extends Model
{
    public $current_password;
    public $new_password;
    public $confirm_new_password;
    public $google_recapcha_response;
    /**
     * @var \common\models\User
     */
    private $_student;


    /**
     * {@inheritdoc}
     */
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
    
    public function rules()
    {
        return [
            [['current_password', 'new_password', 'confirm_new_password'], 'required'],
            ['confirm_new_password', 'compare', 'compareAttribute' => 'new_password'],
            ['current_password', 'validatePassword'],

            [['google_recapcha_response'], 'string'],
            ['new_password', 'match', 'pattern' => Helper::passwordRegex(), 'message' => 'Password must be 8 character long, contain at least one lower and upper case character, one special character and a digit.'],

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
            if (!$student || !$student->validatePassword($this->current_password)) {
                $this->addError($attribute, 'Incorrect Current Password.');
            }
        }
    }
    
    /**
     * Resets password.
     *
     * @return bool if password was reset.
     */
    public function resetPassword()
    {
        $student = $this->getStudent();
        $student->password = $this->new_password;
        $student->setPassword($this->new_password);
        return $student->save(true);
    }
    
    /**
     * Finds student by [[username number]]
     *
     * @return student|null
     */
    protected function getStudent()
    {
        if ($this->_student === null) {
            $this->_student = Student::findIdentity(Yii::$app->student->identity->id);
        }
        return $this->_student;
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
