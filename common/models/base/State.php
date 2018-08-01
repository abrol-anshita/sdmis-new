<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "state".
 *
 * @property string $guid
 * @property int $country_code
 * @property string $name
 * @property int $code
 * @property int $is_aadhaar_state
 * @property int $is_study_center_state
 * @property string $pincode
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property District[] $districts
 * @property Country $countryCode
 * @property User $createdBy
 * @property User $modifiedBy
 */
class State extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'state';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_code', 'is_permanent', 'code', 'is_aadhaar_state', 'is_study_center_state', 'is_active', 'is_deleted', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['name', 'code'], 'required'],
            [['guid'], 'string', 'max' => 36],
            [['name', 'pincode'], 'string', 'max' => 100],
            [['name'], 'unique'],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'guid' => Yii::t('app', 'Guid'),
            'country_code' => Yii::t('app', 'Country Code'),
            'name' => Yii::t('app', 'Name'),
            'code' => Yii::t('app', 'Code'),
            'is_aadhaar_state' => Yii::t('app', 'Is Aadhaar State'),
            'is_study_center_state' => Yii::t('app', 'Is Study Center State'),
            'pincode' => Yii::t('app', 'Pincode'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDistricts()
    {
        return $this->hasMany(District::className(), ['state_code' => 'code']);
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
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }
}
