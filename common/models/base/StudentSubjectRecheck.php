<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_subject_recheck".
 *
 * @property int $id
 * @property int $exam_year
 * @property int $exam_block
 * @property int $student_id
 * @property int $student_fee_id
 * @property int $subject_code
 * @property int $exam_type
 * @property int $recheck_type
 * @property string|null $exam_date
 * @property string $applied_date
 * @property int|null $created_on
 *
 * @property AcademicYear $examYear
 * @property Student $student
 * @property StudentFee $studentFee
 * @property Subject $subjectCode
 */
class StudentSubjectRecheck extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_subject_recheck';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_year', 'exam_block', 'student_id', 'student_fee_id', 'subject_code', 'exam_type', 'recheck_type', 'applied_date'], 'required'],
            [['exam_year', 'exam_block', 'student_id', 'student_fee_id', 'subject_code', 'exam_type', 'recheck_type', 'created_on'], 'integer'],
            [['exam_date', 'applied_date'], 'safe'],
            [['exam_year', 'exam_block', 'student_id', 'subject_code'], 'unique', 'targetAttribute' => ['exam_year', 'exam_block', 'student_id', 'subject_code']],
            [['exam_year'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['exam_year' => 'code']],
            [['student_fee_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentFee::className(), 'targetAttribute' => ['student_fee_id' => 'id']],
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
            'student_id' => 'Student ID',
            'student_fee_id' => 'Student Fee ID',
            'subject_code' => 'Subject Code',
            'exam_type' => 'Exam Type',
            'recheck_type' => 'Recheck Type',
            'exam_date' => 'Exam Date',
            'applied_date' => 'Applied Date',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[ExamYear]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamYear()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'exam_year']);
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
     * Gets query for [[StudentFee]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFee()
    {
        return $this->hasOne(StudentFee::className(), ['id' => 'student_fee_id']);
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
