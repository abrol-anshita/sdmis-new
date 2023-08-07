<?php
namespace ai\models\form;

use Yii;
use yii\base\Model;
use common\models\CenterRegistration;
use components\Helper;

/**
 * Password reset form
 */
class ChangePasswordForm extends Model
{
    public $current_password;
    public $new_password;
    public $confirm_new_password;

    /**
     * @var \common\models\User
     */
    private $_center;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['current_password', 'new_password', 'confirm_new_password'], 'required'],
            ['confirm_new_password', 'compare', 'compareAttribute' => 'new_password'],
            ['current_password', 'validatePassword'],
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
            $user = $this->getUser();
            if (!$user || !$user->validatePassword($this->current_password)) {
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
        $user = $this->getUser();
        $user->setPassword($this->new_password);
        return $user->save(false);
    }
    
    /**
     * Finds student by [[username number]]
     *
     * @return student|null
     */
    protected function getUser()
    {
        if ($this->_center === null) {
            $this->_center = CenterRegistration::findIdentity(Yii::$app->user->identity->id);
        }
        return $this->_center;
    }
}
