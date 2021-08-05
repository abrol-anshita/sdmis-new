<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_free_exam_subject".
 *
 * @property int $id
 * @property int $exam_year
 * @property int $exam_block
 * @property int $exam_type
 * @property int|null $student_id
 * @property string $enrollment_no
 * @property int $subject_code
 * @property int|null $created_on
 *
 * @property Student $student
 * @property Subject $subjectCode
 */
class StudentFreeExamSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_free_exam_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_year', 'exam_block', 'exam_type', 'enrollment_no', 'subject_code'], 'required'],
            [['exam_year', 'exam_block', 'exam_type', 'student_id', 'subject_code', 'created_on'], 'integer'],
            [['enrollment_no'], 'string', 'max' => 12],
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
            'id' => 'ID',
            'exam_year' => 'Exam Year',
            'exam_block' => 'Exam Block',
            'exam_type' => 'Exam Type',
            'student_id' => 'Student ID',
            'enrollment_no' => 'Enrollment No',
            'subject_code' => 'Subject Code',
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
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
