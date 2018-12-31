<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_subject".
 *
 * @property int $student_id
 * @property int $subject_code
 * @property string $result
 * @property int $course_group_id
 * @property int $is_tma
 * @property int $created_on
 * @property int $modified_on
 * @property int $created_by
 * @property int $modified_by
 *
 * @property CourseGroup $courseGroup
 * @property Student $student
 * @property Subject $subjectCode
 */
class StudentSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'subject_code', 'course_group_id'], 'required'],
            [['student_id', 'subject_code', 'course_group_id', 'is_tma', 'created_on', 'modified_on', 'created_by', 'modified_by'], 'integer'],
            [['result'], 'string', 'max' => 2],
            [['student_id', 'subject_code'], 'unique', 'targetAttribute' => ['student_id', 'subject_code']],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::className(), 'targetAttribute' => ['course_group_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'student_id' => Yii::t('app', 'Student ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'result' => Yii::t('app', 'Result'),
            'course_group_id' => Yii::t('app', 'Course Group ID'),
            'is_tma' => Yii::t('app', 'Is Tma'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroup()
    {
        return $this->hasOne(CourseGroup::className(), ['id' => 'course_group_id']);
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
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
