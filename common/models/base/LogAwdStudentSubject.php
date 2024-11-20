<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_awd_student_subject".
 *
 * @property int $id
 * @property int $student_id
 * @property int $subject_code
 * @property int|null $is_appear
 * @property int|null $theory_marks
 * @property int|null $practical_marks
 * @property int|null $tma_marks
 * @property string|null $device_type
 * @property string|null $ip_address
 * @property string|null $useragent
 * @property int|null $awd_status
 * @property string|null $awd_comments
 * @property int|null $awd_status_on
 * @property int|null $awd_status_by
 *
 * @property Student $student
 * @property Subject $subjectCode
 */
class LogAwdStudentSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_awd_student_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'subject_code'], 'required'],
            [['student_id', 'subject_code', 'is_appear', 'theory_marks', 'practical_marks', 'tma_marks', 'awd_status', 'awd_status_on', 'awd_status_by'], 'integer'],
            [['device_type'], 'string', 'max' => 20],
            [['ip_address'], 'string', 'max' => 15],
            [['useragent', 'awd_comments'], 'string', 'max' => 255],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::class, 'targetAttribute' => ['student_id' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::class, 'targetAttribute' => ['subject_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'student_id' => 'Student ID',
            'subject_code' => 'Subject Code',
            'is_appear' => 'Is Appear',
            'theory_marks' => 'Theory Marks',
            'practical_marks' => 'Practical Marks',
            'tma_marks' => 'Tma Marks',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'useragent' => 'Useragent',
            'awd_status' => 'Awd Status',
            'awd_comments' => 'Awd Comments',
            'awd_status_on' => 'Awd Status On',
            'awd_status_by' => 'Awd Status By',
        ];
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::class, ['id' => 'student_id']);
    }

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::class, ['code' => 'subject_code']);
    }
}
