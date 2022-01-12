<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject_expert_address".
 *
 * @property int $id
 * @property int $subject_expert_id
 * @property int|null $address_type
 * @property string|null $address1
 * @property string|null $address2
 * @property string|null $address3
 * @property int|null $district_code
 * @property int|null $state_code
 * @property int|null $country_code
 * @property string|null $pincode
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property string|null $std_code
 * @property string|null $telephone
 *
 * @property Country $countryCode
 * @property District $districtCode
 * @property State $stateCode
 * @property SubjectExpert $subjectExpert
 */
class SubjectExpertAddress extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subject_expert_address';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subject_expert_id'], 'required'],
            [['subject_expert_id', 'address_type', 'district_code', 'state_code', 'country_code', 'created_on', 'modified_on'], 'integer'],
            [['address1', 'address2', 'address3'], 'string', 'max' => 255],
            [['pincode'], 'string', 'max' => 6],
            [['std_code', 'telephone'], 'string', 'max' => 11],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
            [['subject_expert_id'], 'exist', 'skipOnError' => true, 'targetClass' => SubjectExpert::className(), 'targetAttribute' => ['subject_expert_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'subject_expert_id' => 'Subject Expert ID',
            'address_type' => 'Address Type',
            'address1' => 'Address1',
            'address2' => 'Address2',
            'address3' => 'Address3',
            'district_code' => 'District Code',
            'state_code' => 'State Code',
            'country_code' => 'Country Code',
            'pincode' => 'Pincode',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'std_code' => 'Std Code',
            'telephone' => 'Telephone',
        ];
    }

    /**
     * Gets query for [[CountryCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountryCode()
    {
        return $this->hasOne(Country::className(), ['code' => 'country_code']);
    }

    /**
     * Gets query for [[DistrictCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDistrictCode()
    {
        return $this->hasOne(District::className(), ['code' => 'district_code']);
    }

    /**
     * Gets query for [[StateCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
    }

    /**
     * Gets query for [[SubjectExpert]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpert()
    {
        return $this->hasOne(SubjectExpert::className(), ['id' => 'subject_expert_id']);
    }
}
