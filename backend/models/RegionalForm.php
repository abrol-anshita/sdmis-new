<?php

namespace backend\models;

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
    public $head_name;
    public $designation;
    public $country_code;
    public $state_code;
    public $district_code;
    public $address;
    public $mobile_no;
    public $phone_no;
    public $fax_no;
    public $regional_email;
    public $alternet_email;
    public $is_active;
    public $modified_by;
    public $created_by;
    public $area;
    public $address1;
    public $states_covered;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['guid'], 'string', 'max' => 40],
            [['code', 'name', 'address', 'country_code', 'state_code', 'district_code', 'mobile_no', 'head_name',], 'required'],
            [['code', 'country_code', 'state_code', 'district_code', 'is_active', 'modified_by', 'created_by'], 'integer'],
            [['designation'], 'string', 'max' => 100],
            [['area', 'states_covered'], 'string', 'max' => 255],
            [['address'], 'string', 'max' => 500],
            [['mobile_no', 'fax_no'], 'string', 'max' => 11],
            [['phone_no'], 'string', 'max' => 12],
            [['regional_email', 'alternet_email'], 'string', 'max' => 50],
            [['regional_email', 'alternet_email'], 'email'],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\location\Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\location\District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\location\State::className(), 'targetAttribute' => ['state_code' => 'code']],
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
            
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
        return TRUE;
    }

}
