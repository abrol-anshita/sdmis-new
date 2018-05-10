<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "district".
 *
 * @property int $id
 * @property string $guid
 * @property int $state_id
 * @property string $name
 * @property int $regional_center_id
 * @property string $region_code
 * @property string $code
 * @property int $is_study_center_district
 * @property int $is_active
 * @property int $is_deleted
 * @property int $is_required
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property State $state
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
            [['state_id', 'name'], 'required'],
            [['state_id', 'regional_center_id', 'is_study_center_district', 'is_active', 'is_deleted', 'is_required', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 100],
            [['region_code', 'code'], 'string', 'max' => 10],
            [['state_id'], 'unique'],
            [['guid'], 'unique'],
            [['state_id'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'state_id' => Yii::t('app', 'State ID'),
            'name' => Yii::t('app', 'Name'),
            'regional_center_id' => Yii::t('app', 'Regional Center ID'),
            'region_code' => Yii::t('app', 'Region Code'),
            'code' => Yii::t('app', 'Code'),
            'is_study_center_district' => Yii::t('app', 'Is Study Center District'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'is_required' => Yii::t('app', 'Is Required'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getState()
    {
        return $this->hasOne(State::className(), ['id' => 'state_id']);
    }
}
