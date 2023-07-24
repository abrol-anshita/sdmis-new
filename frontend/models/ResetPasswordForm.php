<?php
namespace frontend\models;
use Yii;
use yii\base\Model;
use yii\base\InvalidParamException;
use common\models\Student;
use components\Helper;

/**
 * Password reset form
 */
class ResetPasswordForm extends Model
{
    public $password;
    public $confirm_password;
    public $google_recapcha_response;
    /**
     * @var \common\models\Student
     */
    private $_student;


    /**
     * Creates a form model given a token.
     *
     * @param string $token
     * @param array $config name-value pairs that will be used to initialize the object properties
     * @throws \yii\base\InvalidParamException if token is empty or not valid
     */
    public function __construct($token, $config = [])
    {
        if (empty($token) || !is_string($token)) {
            throw new InvalidParamException('Password reset token cannot be blank.');
        }
        $this->_student = Student::findByPasswordResetToken($token);
        if (!$this->_student) {
            throw new InvalidParamException('Wrong password reset token.');
        }
        parent::__construct($config);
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
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['password', 'confirm_password'], 'required'],
            ['password', 'match', 'pattern' => Helper::passwordRegex(), 'message' => 'Password must be 8 character long, contain at least one lower and upper case chanacter, one special character and a digit.'],
            ['confirm_password', 'compare', 'compareAttribute' => 'password'],
            [['google_recapcha_response'], 'string']
        ];
    }

    /**
     * Resets password.
     *
     * @return bool if password was reset.
     */
    public function resetPassword()
    {
        $student = $this->_student;
        $student->password = $this->confirm_password;
        $student->setPassword($this->password);
        $student->removePasswordResetToken();

        return $student->save(true);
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
