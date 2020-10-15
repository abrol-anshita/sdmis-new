<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_user_activity".
 *
 * @property int $id
 * @property string $guid
 * @property int $user_id
 * @property int $student_id
 * @property string $type
 * @property int $status
 * @property string $device_type
 * @property string $ip_address
 * @property string $useragent
 * @property int $created_on
 *
 * @property Student $student
 * @property User $user
 */
class LogUserActivity extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_user_activity';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'student_id', 'status', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['type'], 'string', 'max' => 100],
            [['device_type'], 'string', 'max' => 20],
            [['ip_address'], 'string', 'max' => 15],
            [['useragent'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'user_id' => 'User ID',
            'student_id' => 'Student ID',
            'type' => 'Type',
            'status' => 'Status',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'useragent' => 'Useragent',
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
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
