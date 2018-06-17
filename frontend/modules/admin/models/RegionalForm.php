<?php

namespace frontend\modules\admin\models;

use Yii;
use common\models\Regional;
use common\models\caching\ModelCache;

/**
 * Description of RegionalForm
 *
 * @author Pawan Kumar
 */
class RegionalForm extends \yii\base\Model
{
    public $guid;
    public $code;
    public $name;
    public $country_code;
    public $state_code;
    public $district_code;
    public $address;
    public $mobile_no;
    public $phone_no;
    public $fax_no;
    public $regional_email;
    public $alternet_email;
    // user login information
    public $firstname;
    public $lastname;
    public $designation;
    public $email;
    public $username;
    public $password;
    public $verifypassword;
    public $is_active;
    public $modified_by;
    public $created_by;
    
    private $role_id;

    const SCENARIO_INSERT = 'insertUser';

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['guid'], 'string', 'max' => 40],
            [['code', 'name', 'address', 'country_code', 'state_code', 'district_code', 'mobile_no'], 'required'],
            [['code', 'country_code', 'state_code', 'district_code', 'is_active', 'modified_by', 'created_by'], 'integer'],
            [['designation'], 'string', 'max' => 100],
            [['address'], 'string', 'max' => 500],
            [['mobile_no', 'fax_no'], 'string', 'max' => 11],
            [['phone_no'], 'string', 'max' => 12],
            [['regional_email', 'alternet_email'], 'string', 'max' => 50],
            [['regional_email', 'alternet_email'], 'email'],
            
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\location\Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\location\District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\location\State::className(), 'targetAttribute' => ['state_code' => 'code']],
            
            [['firstname', 'lastname', 'username', 'email'], 'required','on' => self::SCENARIO_INSERT],
            [['password', 'verifypassword',], 'required', 'on' => self::SCENARIO_INSERT],
            [['firstname', 'lastname'], 'string', 'max' => 255],
            ['username', 'string', 'min' => 5, 'max' => 15],
            ['username', 'match', 'pattern' => '/^[a-zA-Z0-9]+$/', 'message' => 'Username can only contain alphabets and numbers.'],
            ['email', 'email'],
            ['password', 'string', 'min' => 6],
            [['verifypassword'], 'compare', 'compareAttribute' => 'password', 'skipOnEmpty' => false, 'message' => 'Verify Password should exactly match Password'],
        ];
    }
    
    public function attributeLabels()
    {
        $parentAttrs = parent::attributeLabels();
        $attrs = [
            'code' => 'Regional Code',
            'country_code' => 'Country',
            'state_code' => 'State',
            'district_code' => 'district',
            'mobile_no' => 'Mobile Number',
            'fax_no' => 'Fax Number',
            'phone_no' => 'Phone Number'
        ];
        return \yii\helpers\ArrayHelper::merge($parentAttrs, $attrs);
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if (!empty($this->guid)) {
                $model = Regional::findByCode($this->code, ['guid' => $this->guid, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new \components\exceptions\AppException("Sorry, You are trying to access regional doesn't exist or deleted.");
                }
            }
            else {
                $model = new Regional;
                $model->loadDefaultValues(TRUE);
            }

            $model->setAttributes($this->attributes);
            if (!empty($this->name)) {
                $model->setAttribute('name', preg_replace("/\s+/", " ", $this->name));
            }

            $model->setAttribute('email', $this->regional_email);
            if (empty($model->created_by)) {
                $model->setAttribute('created_by', Yii::$app->user->id);
            }

            if (!$model->save()) {
                $this->addErrors($model->getErrors());
                $transaction->rollBack();
                return FALSE;
            }

            if ($this->guid <= 0) {

                $roleModel = \common\models\Role::getRole(\common\models\Role::ROLE_REGIONALCENTER);

                $userModel = new \common\models\User;
                $this->role_id = $roleModel['id'];
                if (!$userModel->saveUser($this->attributes)) {
                    $this->addErrors($model->getErrors());
                    return FALSE;
                }

                // save user id on regional table
                Regional::updateAll(['user_id' => $userModel->id], 'guid=:guid', [':guid' => $model->guid]);
            }
            
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
        return TRUE;
    }

}
