<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_activity".
 *
 * @property int $student_id
 * @property int $student_eservice_id
 * @property string $application_type
 * @property int $application_status
 * @property string $comments
 * @property int $user_by
 * @property string $device_type
 * @property string $ip_address
 * @property string $useragent
 * @property int $created_on
 *
 * @property StudentEservice $studentEservice
 * @property Student $student
 * @property User $userBy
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
            [['student_id', 'application_status'], 'required'],
            [['student_id', 'student_eservice_id', 'application_status', 'user_by', 'created_on'], 'integer'],
            [['application_type', 'device_type'], 'string', 'max' => 20],
            [['comments'], 'string', 'max' => 1000],
            [['ip_address'], 'string', 'max' => 15],
            [['useragent'], 'string', 'max' => 255],
            [['student_eservice_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentEservice::className(), 'targetAttribute' => ['student_eservice_id' => 'id']],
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
            'student_eservice_id' => 'Student Eservice ID',
            'application_type' => 'Application Type',
            'application_status' => 'Application Status',
            'comments' => 'Comments',
            'user_by' => 'User By',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'useragent' => 'Useragent',
            'created_on' => 'Created On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservice()
    {
        return $this->hasOne(StudentEservice::className(), ['id' => 'student_eservice_id']);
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
