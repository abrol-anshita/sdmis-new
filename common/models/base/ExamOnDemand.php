<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_on_demand".
 *
 * @property int $id
 * @property int $academic_year_code
 * @property int $block_code
 * @property int $exam_center_code
 * @property int $student_id
 * @property int $subject_code
 * @property string $proposed_date
 * @property string|null $confirm_date
 * @property string|null $attendance
 * @property int|null $qr_attendance
 * @property int|null $unfair_type
 * @property int|null $practical_centre_code
 * @property string|null $practical_date
 * @property string|null $remarks
 * @property int|null $is_appear
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property ExamCenter $examCenterCode
 * @property ExamCenterCalendar $examCenterCode0
 * @property ExamOnDemandPractical[] $examOnDemandPracticals
 * @property ExamCentrePractical $practicalCentreCode
 * @property Student $student
 * @property Subject $subjectCode
 */
class ExamOnDemand extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_on_demand';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['academic_year_code', 'block_code', 'exam_center_code', 'student_id', 'subject_code', 'proposed_date'], 'required'],
            [['academic_year_code', 'block_code', 'exam_center_code', 'student_id', 'subject_code', 'qr_attendance', 'unfair_type', 'practical_centre_code', 'is_appear', 'created_on', 'modified_on'], 'integer'],
            [['proposed_date', 'confirm_date', 'practical_date'], 'safe'],
            [['attendance'], 'string'],
            [['remarks'], 'string', 'max' => 255],
            [['student_id', 'proposed_date'], 'unique', 'targetAttribute' => ['student_id', 'proposed_date']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::class, 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::class, 'targetAttribute' => ['block_code' => 'code']],
            [['exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::class, 'targetAttribute' => ['exam_center_code' => 'code']],
            [['practical_centre_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCentrePractical::class, 'targetAttribute' => ['practical_centre_code' => 'code']],
            [['exam_center_code', 'proposed_date'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenterCalendar::class, 'targetAttribute' => ['exam_center_code' => 'exam_center_code', 'proposed_date' => 'date']],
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
            'academic_year_code' => 'Academic Year Code',
            'block_code' => 'Block Code',
            'exam_center_code' => 'Exam Center Code',
            'student_id' => 'Student ID',
            'subject_code' => 'Subject Code',
            'proposed_date' => 'Proposed Date',
            'confirm_date' => 'Confirm Date',
            'attendance' => 'Attendance',
            'qr_attendance' => 'Qr Attendance',
            'unfair_type' => 'Unfair Type',
            'practical_centre_code' => 'Practical Centre Code',
            'practical_date' => 'Practical Date',
            'remarks' => 'Remarks',
            'is_appear' => 'Is Appear',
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
        return $this->hasOne(AcademicYear::class, ['code' => 'academic_year_code']);
    }

    /**
     * Gets query for [[BlockCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::class, ['code' => 'block_code']);
    }

    /**
     * Gets query for [[ExamCenterCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCode()
    {
        return $this->hasOne(ExamCenter::class, ['code' => 'exam_center_code']);
    }

    /**
     * Gets query for [[ExamCenterCode0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCode0()
    {
        return $this->hasOne(ExamCenterCalendar::class, ['exam_center_code' => 'exam_center_code', 'date' => 'proposed_date']);
    }

    /**
     * Gets query for [[ExamOnDemandPracticals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemandPracticals()
    {
        return $this->hasMany(ExamOnDemandPractical::class, ['exam_on_demand_id' => 'id']);
    }

    /**
     * Gets query for [[PracticalCentreCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPracticalCentreCode()
    {
        return $this->hasOne(ExamCentrePractical::class, ['code' => 'practical_centre_code']);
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
