<?php

namespace frontend\modules\admin\models;


use Yii;
use common\models\ExamCenter;
use common\models\caching\ModelCache;

/**
 * Description of ExamCenterForm
 *
 * @author Pawan Kumar
 */
class ExamCenterForm extends \yii\base\Model
{

    public $id;
    public $guid;
    public $name;
    public $regional_code;
    public $exam_center_code;
    public $address;
    public $address1;
    public $address2;
    public $country_code;
    public $state_code;
    public $district_code;
    public $pincode;
    public $seats_available;
    public $is_active;
    public $modified_by;
    public $created_by;
    // user login information
    public $firstname;
    public $lastname;
    public $email;
    public $username;
    public $password;
    public $verifypassword;
    
    public $role_id;

    const SCENARIO_USER_INSERT = 'create';

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'exam_center_code', 'address', 'regional_code', 'country_code', 'state_code', 'pincode', 'seats_available'], 'required'],
            [['id','regional_code', 'country_code', 'state_code', 'district_code', 'pincode', 'seats_available', 'is_active', 'modified_by', 'created_by', 'role_id'], 'integer'],
            [['name', 'address', 'address1', 'address2'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['exam_center_code'], 'string', 'max' => 20],
            // user infomation
            [['firstname', 'lastname', 'username', 'email'], 'required', 'on' => self::SCENARIO_USER_INSERT],
            [['password', 'verifypassword',], 'required', 'on' => self::SCENARIO_USER_INSERT],
            [['firstname', 'lastname'], 'string', 'max' => 255],
            ['username', 'string', 'min' => 5, 'max' => 15],
            ['username', 'match', 'pattern' => '/^[a-zA-Z0-9]+$/', 'message' => 'Username can only contain alphabets and numbers.'],
            ['email', 'email'],
            ['password', 'string', 'min' => 6],
            [['verifypassword'], 'compare', 'compareAttribute' => 'password', 'skipOnEmpty' => false, 'message' => 'Verify Password should exactly match Password'],
        ];
    }

    public function save()
    {

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if ($this->id > 0) {
                $model = ExamCenter::findByIdAndGuid($this->id, $this->guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
            }
            else {
                $model = new ExamCenter;
                $model->loadDefaultValues(TRUE);
            }

            $model->setAttributes($this->attributes);
            if (empty($model->created_by)) {
                $model->setAttribute('created_by', Yii::$app->user->id);
            }

            if (!empty($this->name)) {
                $model->setAttribute('name', preg_replace("/\s+/", " ", $this->name));
            }

            if (!$model->save()) {
                $this->addErrors($model->getErrors());
                $transaction->rollBack();
                return FALSE;
            }

            if ($this->id <= 0) {

                $roleModel = \common\models\Role::getRole(\common\models\Role::ROLE_EXAMCENTER);

                $userModel = new \common\models\User;
                $this->role_id = $roleModel['id'];
                if (!$userModel->saveUser($this->attributes)) {
                    $this->addErrors($model->getErrors());
                    return FALSE;
                }

                // save user id on exam center table
                ExamCenter::updateAll(['user_id' => $userModel->id], 'id=:id', [':id' => $model->id]);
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
