<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "district".
 *
 * @property string $guid
 * @property string $regional_center_code
 * @property int $state_code
 * @property string $name
 * @property string $region_code
 * @property int $code
 * @property int $is_study_center_district
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property State $stateCode
 */
class District extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'district';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['state_code', 'code', 'is_study_center_district', 'is_active', 'is_deleted', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['name', 'code'], 'required'],
            [['guid'], 'string', 'max' => 36],
            [['regional_center_code', 'region_code'], 'string', 'max' => 10],
            [['name'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'guid' => Yii::t('app', 'Guid'),
            'regional_center_code' => Yii::t('app', 'Regional Center Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'name' => Yii::t('app', 'Name'),
            'region_code' => Yii::t('app', 'Region Code'),
            'code' => Yii::t('app', 'Code'),
            'is_study_center_district' => Yii::t('app', 'Is Study Center District'),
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

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
    }
}
