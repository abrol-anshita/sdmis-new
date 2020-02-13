<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_recheck_subject".
 *
 * @property int $id
 * @property int $student_id
 * @property int $academic_year_code
 * @property int $block_code
 * @property int $subject_code
 * @property int $exam_type
 * @property int $type
 * @property string $exam_date
 * @property int $student_fees_id
 * @property int $created_on
 * @property int $modified_on
 * @property string $comment
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property StudentFee $studentFees
 * @property Student $student
 * @property Subject $subjectCode
 */
class StudentRecheckSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_recheck_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'subject_code'], 'required'],
            [['student_id', 'academic_year_code', 'block_code', 'subject_code', 'exam_type', 'type', 'student_fees_id', 'created_on', 'modified_on'], 'integer'],
            [['exam_date'], 'safe'],
            [['comment'], 'string', 'max' => 100],
            [['student_id', 'subject_code', 'academic_year_code', 'block_code', 'exam_date'], 'unique', 'targetAttribute' => ['student_id', 'subject_code', 'academic_year_code', 'block_code', 'exam_date']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['student_fees_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentFee::className(), 'targetAttribute' => ['student_fees_id' => 'id']],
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
            'id' => Yii::t('app', 'ID'),
            'student_id' => Yii::t('app', 'Student ID'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'exam_type' => Yii::t('app', 'Exam Type'),
            'type' => Yii::t('app', 'Type'),
            'exam_date' => Yii::t('app', 'Exam Date'),
            'student_fees_id' => Yii::t('app', 'Student Fees ID'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'comment' => Yii::t('app', 'Comment'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasOne(StudentFee::className(), ['id' => 'student_fees_id']);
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
