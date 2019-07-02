<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "obe_student_address".
 *
 * @property int $id
 * @property int $student_id
 * @property int $address_type
 * @property string $address1
 * @property string $address2
 * @property string $address3
 * @property int $district_code
 * @property int $state_code
 * @property int $country_code
 * @property string $pincode
 * @property string $std_code
 * @property string $telephone
 * @property int $modified_by
 * @property int $modified_on
 *
 * @property Country $countryCode
 * @property District $districtCode
 * @property User $modifiedBy
 * @property ObeStudent $student
 * @property State $stateCode
 */
class ObeStudentAddress extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'obe_student_address';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'address1', 'district_code', 'state_code', 'country_code'], 'required'],
            [['student_id', 'address_type', 'district_code', 'state_code', 'country_code', 'modified_by', 'modified_on'], 'integer'],
            [['address1', 'address2', 'address3'], 'string', 'max' => 255],
            [['pincode'], 'string', 'max' => 6],
            [['std_code', 'telephone'], 'string', 'max' => 11],
            [['student_id', 'address_type'], 'unique', 'targetAttribute' => ['student_id', 'address_type']],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => ObeStudent::className(), 'targetAttribute' => ['student_id' => 'id']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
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
            'address_type' => Yii::t('app', 'Address Type'),
            'address1' => Yii::t('app', 'Address1'),
            'address2' => Yii::t('app', 'Address2'),
            'address3' => Yii::t('app', 'Address3'),
            'district_code' => Yii::t('app', 'District Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'country_code' => Yii::t('app', 'Country Code'),
            'pincode' => Yii::t('app', 'Pincode'),
            'std_code' => Yii::t('app', 'Std Code'),
            'telephone' => Yii::t('app', 'Telephone'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'modified_on' => Yii::t('app', 'Modified On'),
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
    public function getStudent()
    {
        return $this->hasOne(ObeStudent::className(), ['id' => 'student_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
    }
}
