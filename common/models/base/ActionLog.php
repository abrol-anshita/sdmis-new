<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "action_log".
 *
 * @property int $student_id
 * @property int $application_status
 * @property int $user_by
 * @property string $device_type
 * @property string $ip_address
 * @property string $browser_name
 * @property int $created_on
 *
 * @property Student $student
 * @property User $userBy
 */
class ActionLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'action_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'application_status', 'user_by', 'device_type', 'ip_address', 'browser_name', 'created_on'], 'required'],
            [['student_id', 'application_status', 'user_by', 'created_on'], 'integer'],
            [['device_type'], 'string', 'max' => 20],
            [['ip_address'], 'string', 'max' => 15],
            [['browser_name'], 'string', 'max' => 30],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
            [['user_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'student_id' => 'Student ID',
            'application_status' => 'Application Status',
            'user_by' => 'User By',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'browser_name' => 'Browser Name',
            'created_on' => 'Created On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserBy()
    {
        return $this->hasOne(User::className(), ['id' => 'user_by']);
    }
}
