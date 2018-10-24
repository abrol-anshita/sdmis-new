<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_address".
 *
 * @property int $id
 * @property int $student_id
 * @property string $house_number
 * @property string $street
 * @property string $village
 * @property int $district_code
 * @property int $state_code
 * @property int $country_code
 * @property string $pincode
 * @property int $modified_by
 * @property int $modified_on
 * @property int $address_type
 * @property string $std_code
 * @property string $telephone
 *
 * @property Country $countryCode
 * @property District $districtCode
 * @property User $modifiedBy
 * @property State $stateCode
 * @property Student $student
 */
class StudentAddress extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_address';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id'], 'required'],
            [['student_id', 'district_code', 'state_code', 'country_code', 'modified_by', 'modified_on', 'address_type'], 'integer'],
            [['house_number', 'street', 'village'], 'string', 'max' => 255],
            [['pincode'], 'string', 'max' => 6],
            [['std_code', 'telephone'], 'string', 'max' => 11],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'student_id' => Yii::t('app', 'Student ID'),
            'house_number' => Yii::t('app', 'House Number'),
            'street' => Yii::t('app', 'Street'),
            'village' => Yii::t('app', 'Village'),
            'district_code' => Yii::t('app', 'District Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'country_code' => Yii::t('app', 'Country Code'),
            'pincode' => Yii::t('app', 'Pincode'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'address_type' => Yii::t('app', 'Address Type'),
            'std_code' => Yii::t('app', 'Std Code'),
            'telephone' => Yii::t('app', 'Telephone'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountryCode()
    {
        return $this->hasOne(Country::className(), ['code' => 'country_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDistrictCode()
    {
        return $this->hasOne(District::className(), ['code' => 'district_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
