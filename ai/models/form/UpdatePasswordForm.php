<?php
namespace ai\models\form;

use Yii;
use yii\base\Model;
use common\models\CenterRegistration;
use components\Helper;

/**
 * Password reset form
 */
class UpdatePasswordForm extends Model
{
    public $new_password;
    public $confirm_new_password;

    /**
     * @var \common\models\User
     */
    private $_center;

    /**
     * Find student via guid.
     *
     * @param string $centerId
     * @param array $config name-value pairs that will be used to initialize the object properties
     * @throws \yii\base\InvalidParamException if token is empty or not valid
     */
    public function __construct($guid, $config = [])
    {
        if (empty($guid)) {
            throw new \components\exceptions\AppException('guid cannot be blank.');
        }
        $this->_center = CenterRegistration::findByGuid($guid, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (!$this->_center) {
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
        $center = $this->getCenter();
        $center->setPassword($this->new_password);
        return $center->save(false);
    }
    
    /**
     * Finds student by [[username number]]
     *
     * @return student|null
     */
    protected function getCenter()
    {
        return $this->_center;
    }
}
