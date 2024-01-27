<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_exam_subject".
 *
 * @property int $id
 * @property int $student_id
 * @property int $academic_year_code
 * @property int $block_code
 * @property int $subject_code
 * @property string|null $exam_date
 * @property int|null $is_appear
 * @property int $is_fa
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Student $student
 * @property Subject $subjectCode
 */
class StudentExamSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_exam_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'academic_year_code', 'block_code', 'subject_code', 'is_fa'], 'required'],
            [['student_id', 'academic_year_code', 'block_code', 'subject_code', 'is_appear', 'is_fa', 'created_on', 'modified_on'], 'integer'],
            [['exam_date'], 'safe'],
            [['academic_year_code', 'block_code', 'student_id', 'subject_code', 'is_fa'], 'unique', 'targetAttribute' => ['academic_year_code', 'block_code', 'student_id', 'subject_code', 'is_fa']],
            [['student_id', 'academic_year_code', 'block_code', 'subject_code', 'is_fa'], 'unique', 'targetAttribute' => ['student_id', 'academic_year_code', 'block_code', 'subject_code', 'is_fa']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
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
            'student_id' => 'Student ID',
            'academic_year_code' => 'Academic Year Code',
            'block_code' => 'Block Code',
            'subject_code' => 'Subject Code',
            'exam_date' => 'Exam Date',
            'is_appear' => 'Is Appear',
            'is_fa' => 'Is Fa',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[AcademicYearCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * Gets query for [[BlockCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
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
