<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_exam_ondemand".
 *
 * @property int $id
 * @property int $academic_year_code
 * @property int $block_code
 * @property int $exam_center_code
 * @property int $student_id
 * @property int $subject_code
 * @property string $proposed_date
 * @property int $created_on
 * @property int $modified_on
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property ExamCenter $examCenterCode
 * @property ExamCenterCalendar $proposedDate
 * @property Student $student
 * @property Subject $subjectCode
 */
class StudentExamOndemand extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_exam_ondemand';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['academic_year_code', 'block_code', 'exam_center_code', 'student_id', 'subject_code', 'proposed_date'], 'required'],
            [['academic_year_code', 'block_code', 'exam_center_code', 'student_id', 'subject_code', 'created_on', 'modified_on'], 'integer'],
            [['proposed_date'], 'safe'],
            [['exam_center_code', 'student_id', 'subject_code', 'proposed_date'], 'unique', 'targetAttribute' => ['exam_center_code', 'student_id', 'subject_code', 'proposed_date']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::className(), 'targetAttribute' => ['exam_center_code' => 'code']],
            [['proposed_date', 'exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenterCalendar::className(), 'targetAttribute' => ['proposed_date' => 'date', 'exam_center_code' => 'exam_center_code']],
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
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'exam_center_code' => Yii::t('app', 'Exam Center Code'),
            'student_id' => Yii::t('app', 'Student ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'proposed_date' => Yii::t('app', 'Proposed Date'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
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
    public function getExamCenterCode()
    {
        return $this->hasOne(ExamCenter::className(), ['code' => 'exam_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProposedDate()
    {
        return $this->hasOne(ExamCenterCalendar::className(), ['date' => 'proposed_date', 'exam_center_code' => 'exam_center_code']);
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
