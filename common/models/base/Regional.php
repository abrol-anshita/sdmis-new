<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "regional".
 *
 * @property int $code
 * @property string $guid
 * @property int $user_id
 * @property string $name
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property string $designation
 * @property string $address
 * @property string $mobile_no
 * @property string $phone_no
 * @property string $fax_no
 * @property string $email
 * @property string $alternet_email
 * @property int $is_active
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property Country $countryCode
 * @property User $createdBy
 * @property District $districtCode
 * @property User $modifiedBy
 * @property State $stateCode
 * @property User $user
 */
class Regional extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'regional';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code'], 'required'],
            [['code', 'user_id', 'country_code', 'state_code', 'district_code', 'is_active', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['name'], 'string', 'max' => 255],
            [['designation'], 'string', 'max' => 100],
            [['address'], 'string', 'max' => 500],
            [['mobile_no', 'fax_no'], 'string', 'max' => 11],
            [['phone_no'], 'string', 'max' => 12],
            [['email', 'alternet_email'], 'string', 'max' => 50],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'code' => Yii::t('app', 'Code'),
            'guid' => Yii::t('app', 'Guid'),
            'user_id' => Yii::t('app', 'User ID'),
            'name' => Yii::t('app', 'Name'),
            'country_code' => Yii::t('app', 'Country Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'designation' => Yii::t('app', 'Designation'),
            'address' => Yii::t('app', 'Address'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'phone_no' => Yii::t('app', 'Phone No'),
            'fax_no' => Yii::t('app', 'Fax No'),
            'email' => Yii::t('app', 'Email'),
            'alternet_email' => Yii::t('app', 'Alternet Email'),
            'is_active' => Yii::t('app', 'Is Active'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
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
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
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
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
