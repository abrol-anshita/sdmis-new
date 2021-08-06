<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_activity".
 *
 * @property int $student_id
 * @property int|null $student_eservice_id
 * @property string|null $application_type
 * @property int $application_status
 * @property string|null $comments
 * @property string|null $old_values
 * @property string|null $new_values
 * @property int|null $user_by
 * @property string|null $device_type
 * @property string|null $ip_address
 * @property string|null $useragent
 * @property int|null $created_on
 *
 * @property Student $student
 * @property StudentEservice $studentEservice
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
            [['old_values', 'new_values'], 'string', 'max' => 700],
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
            'old_values' => 'Old Values',
            'new_values' => 'New Values',
            'user_by' => 'User By',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'useragent' => 'Useragent',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    /**
     * Gets query for [[StudentEservice]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservice()
    {
        return $this->hasOne(StudentEservice::className(), ['id' => 'student_eservice_id']);
    }

    /**
     * Gets query for [[UserBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserBy()
    {
        return $this->hasOne(User::className(), ['id' => 'user_by']);
    }
}
