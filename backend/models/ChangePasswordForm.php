<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\Student;
use components\Helper;

/**
 * Password reset form
 */
class ChangePasswordForm extends Model
{
    public $new_password;
    public $confirm_new_password;

    /**
     * @var \common\models\User
     */
    private $_student;

    /**
     * Find student via guid.
     *
     * @param string $studentId
     * @param array $config name-value pairs that will be used to initialize the object properties
     * @throws \yii\base\InvalidParamException if token is empty or not valid
     */
    public function __construct($guid, $config = [])
    {
        if (empty($guid)) {
            throw new \components\exceptions\AppException('guid cannot be blank.');
        }
        $this->_student = Student::findByGuid($guid, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (!$this->_student) {
            throw new \components\exceptions\AppException('Wrong guid.');
        }
        parent::__construct($config);
    }
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['new_password', 'confirm_new_password'], 'required'],
            ['confirm_new_password', 'compare', 'compareAttribute' => 'new_password'],
            ['new_password', 'match', 'pattern' => Helper::passwordRegex(), 'message' => 'Password must be 8 character long, contain at least one lower and upper case character, one special character and a digit.'],
        ];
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
        return $this->_student;
    }
}
