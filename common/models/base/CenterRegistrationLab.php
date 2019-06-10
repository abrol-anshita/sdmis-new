<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "center_registration_lab".
 *
 * @property int $center_registration_id
 * @property int $lab_type
 * @property int $is_available
 * @property int $created_on
 * @property int $created_by
 *
 * @property CenterRegistration $centerRegistration
 */
class CenterRegistrationLab extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'center_registration_lab';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['center_registration_id', 'lab_type', 'is_available', 'created_on', 'created_by'], 'integer'],
            [['lab_type'], 'required'],
            [['center_registration_id'], 'exist', 'skipOnError' => true, 'targetClass' => CenterRegistration::className(), 'targetAttribute' => ['center_registration_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'center_registration_id' => 'Center Registration ID',
            'lab_type' => 'Lab Type',
            'is_available' => 'Is Available',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistration()
    {
        return $this->hasOne(CenterRegistration::className(), ['id' => 'center_registration_id']);
    }
}
