<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\StudyCenter;
use components\Security;

/**
 * Description of Study Center form
 * 
 * @author Amit Handa
 */
class StudyCenterEditProfileForm extends Model
{
    public $id;
    public $guid;
    public $mobile_no;
    public $email;
    public $is_email_verified;
    public $is_mobile_verified;
    public $name;
    public $address1;
    public $address2;
    public $pincode;
    public $phone_no;
    public $school;
    public $bank_name;
    public $bank_account_holder_name;
    public $bank_account_number;
    public $ifsc_code;
    public $country_code;
    public $state_code;
    public $district_code;
    public $gender_for;
    public $is_science;
    public $jail;
    public $type;
    public $is_army;
    public $command_id;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['bank_account_holder_name', 'bank_name', 'bank_account_number', 'ifsc_code', 'mobile_no', 'email'], 'required'],
            [['mobile_no'], 'integer'],
            ['mobile_no', 'match', 'pattern' => '/^\d{10}$/', 'message' => 'Must contain exactly 10 digits.'],
            ['email', 'email'],
            [['bank_account_holder_name', 'bank_name'], 'string', 'max' => 40],
            [['bank_account_number'], 'string', 'max' => 20],
            [['ifsc_code'], 'string', 'max' => 11],
            
        ];
    }

    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $model = StudyCenter::findById($this->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $model->bank_account_holder_name = $this->encrypt($this->bank_account_holder_name);
            $model->bank_name = $this->encrypt($this->bank_name);
            $model->bank_account_number = $this->encrypt($this->bank_account_number);
            $model->ifsc_code = $this->encrypt($this->ifsc_code);
            $model->save(TRUE, ['bank_account_holder_name', 'bank_name', 'bank_account_number', 'ifsc_code']);

            $transaction->commit();
            return true;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
        return false;
    }
    
    private function encrypt($key)
    {
        $encrypt = Security::encrypt(Yii::$app->params['hashKey'], $key);
        return $encrypt->getData();
    }
    
    private function decrypt($key)
    {
        $encrypt = Security::decrypt(Yii::$app->params['hashKey'], $key);
        return $encrypt->getData();
    }

    /**
     * Finds study_center_id
     * @return type
     */
    public function getStudyCenter($studyCenterId, $params = [])
    {
        $model = StudyCenter::findById($studyCenterId, $params);
        $this->id = $model['id'];
        $this->guid = $model['guid'];
        $this->mobile_no = $model['mobile_no'];
        $this->email = $model['email'];
        $this->is_email_verified = $model['is_email_verified'];
        $this->is_mobile_verified = $model['is_mobile_verified'];
        $this->name = $model['name'];
        $this->address1 = $model['address1'];
        $this->address2 = $model['address2'];
        $this->pincode = $model['pincode'];
        $this->phone_no = $model['phone_no'];
        $this->school = $model['school'];
        $this->country_code = $model['country_code'];
        $this->state_code = $model['state_code'];
        $this->district_code = $model['district_code'];
        $this->gender_for = $model['gender_for'];
        $this->is_science = $model['is_science'];
        $this->jail = $model['jail'];
        $this->type = $model['type'];
        $this->is_army = $model['is_army'];
        $this->command_id = $model['command_id'];
        $this->bank_name = $this->decrypt($model['bank_name']);
        $this->bank_account_holder_name = $this->decrypt($model['bank_account_holder_name']);
        $this->bank_account_number = $this->decrypt($model['bank_account_number']);
        $this->ifsc_code = $this->decrypt($model['ifsc_code']);
    }
}
