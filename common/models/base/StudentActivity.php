<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_activity".
 *
 * @property int $student_id
 * @property int $application_status
 * @property int $user_by
 * @property string $device_type
 * @property string $ip_address
 * @property string $useragent
 * @property int $created_on
 *
 * @property User $userBy
 * @property Student $student
 */
class StudentActivity extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_activity';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'application_status', 'user_by', 'device_type', 'ip_address', 'useragent', 'created_on'], 'required'],
            [['student_id', 'application_status', 'user_by', 'created_on'], 'integer'],
            [['device_type'], 'string', 'max' => 20],
            [['ip_address'], 'string', 'max' => 15],
            [['useragent'], 'string', 'max' => 30],
            [['user_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_by' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'student_id' => Yii::t('app', 'Student ID'),
            'application_status' => Yii::t('app', 'Application Status'),
            'user_by' => Yii::t('app', 'User By'),
            'device_type' => Yii::t('app', 'Device Type'),
            'ip_address' => Yii::t('app', 'Ip Address'),
            'useragent' => Yii::t('app', 'Useragent'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserBy()
    {
        return $this->hasOne(User::className(), ['id' => 'user_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
