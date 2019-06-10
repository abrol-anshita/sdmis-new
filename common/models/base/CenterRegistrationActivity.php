<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "center_registration_activity".
 *
 * @property int $center_registration_id
 * @property int $application_status
 * @property int $action_by
 * @property string $device_type
 * @property string $ip_address
 * @property string $useragent
 * @property int $created_on
 *
 * @property User $actionBy
 * @property CenterRegistration $centerRegistration
 */
class CenterRegistrationActivity extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'center_registration_activity';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['center_registration_id', 'application_status'], 'required'],
            [['center_registration_id', 'application_status', 'action_by', 'created_on'], 'integer'],
            [['device_type'], 'string', 'max' => 20],
            [['ip_address'], 'string', 'max' => 15],
            [['useragent'], 'string', 'max' => 255],
            [['action_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['action_by' => 'id']],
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
            'application_status' => 'Application Status',
            'action_by' => 'Action By',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'useragent' => 'Useragent',
            'created_on' => 'Created On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActionBy()
    {
        return $this->hasOne(User::className(), ['id' => 'action_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistration()
    {
        return $this->hasOne(CenterRegistration::className(), ['id' => 'center_registration_id']);
    }
}
