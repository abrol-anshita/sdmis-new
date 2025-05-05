<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result".
 *
 * @property int $id
 * @property string|null $guid
 * @property int $type 1-on demand exam, 2- public exam
 * @property int|null $academic_year_code
 * @property int|null $regional_code
 * @property int|null $exam_center_code
 * @property string|null $study_center_code
 * @property int|null $course_code
 * @property string $enrollment_no
 * @property string $student_name
 * @property string|null $father_name
 * @property string|null $mother_name
 * @property string|null $guardian_name
 * @property string|null $date_of_birth
 * @property string|null $gender
 * @property int|null $final_result
 * @property int $exam_year
 * @property int $exam_month
 * @property string|null $penalty_tag
 * @property string|null $is_improvement
 * @property int|null $account_sub_head
 * @property string|null $unfair_letter_date
 * @property string|null $unfair_meeting_date
 * @property string|null $unfair_serial_no
 * @property int|null $modified_by
 * @property int|null $modified_on
 * @property int|null $created_on
 * @property string|null $result_date
 *
 * @property AcademicYear $academicYearCode
 * @property Course $courseCode
 * @property ExamCenter $examCenterCode
 * @property User $modifiedBy
 * @property Regional $regionalCode
 * @property ResultSubject[] $resultSubjects
 * @property StudyCenter $studyCenterCode
 * @property Subject[] $subjectCodes
 */
class Result extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'enrollment_no', 'student_name', 'exam_year', 'exam_month'], 'required'],
            [['type', 'academic_year_code', 'regional_code', 'exam_center_code', 'course_code', 'final_result', 'exam_year', 'exam_month', 'account_sub_head', 'modified_by', 'modified_on', 'created_on'], 'integer'],
            [['date_of_birth', 'unfair_letter_date', 'unfair_meeting_date', 'result_date'], 'safe'],
            [['gender'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['study_center_code'], 'string', 'max' => 6],
            [['enrollment_no', 'student_name', 'father_name', 'mother_name', 'guardian_name', 'unfair_serial_no'], 'string', 'max' => 50],
            [['penalty_tag'], 'string', 'max' => 10],
            [['is_improvement'], 'string', 'max' => 1],
            [['academic_year_code', 'enrollment_no', 'exam_year', 'exam_month'], 'unique', 'targetAttribute' => ['academic_year_code', 'enrollment_no', 'exam_year', 'exam_month']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::class, 'targetAttribute' => ['academic_year_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::class, 'targetAttribute' => ['course_code' => 'code']],
            [['exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::class, 'targetAttribute' => ['exam_center_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['modified_by' => 'id']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::class, 'targetAttribute' => ['regional_code' => 'code']],
            [['study_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::class, 'targetAttribute' => ['study_center_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'type' => 'Type',
            'academic_year_code' => 'Academic Year Code',
            'regional_code' => 'Regional Code',
            'exam_center_code' => 'Exam Center Code',
            'study_center_code' => 'Study Center Code',
            'course_code' => 'Course Code',
            'enrollment_no' => 'Enrollment No',
            'student_name' => 'Student Name',
            'father_name' => 'Father Name',
            'mother_name' => 'Mother Name',
            'guardian_name' => 'Guardian Name',
            'date_of_birth' => 'Date Of Birth',
            'gender' => 'Gender',
            'final_result' => 'Final Result',
            'exam_year' => 'Exam Year',
            'exam_month' => 'Exam Month',
            'penalty_tag' => 'Penalty Tag',
            'is_improvement' => 'Is Improvement',
            'account_sub_head' => 'Account Sub Head',
            'unfair_letter_date' => 'Unfair Letter Date',
            'unfair_meeting_date' => 'Unfair Meeting Date',
            'unfair_serial_no' => 'Unfair Serial No',
            'modified_by' => 'Modified By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
            'result_date' => 'Result Date',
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
     * Gets query for [[CourseCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::class, ['code' => 'course_code']);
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
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::class, ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[RegionalCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::class, ['code' => 'regional_code']);
    }

    /**
     * Gets query for [[ResultSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultSubjects()
    {
        return $this->hasMany(ResultSubject::class, ['result_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCode()
    {
        return $this->hasOne(StudyCenter::class, ['code' => 'study_center_code']);
    }

    /**
     * Gets query for [[SubjectCodes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::class, ['code' => 'subject_code'])->viaTable('result_subject', ['result_id' => 'id']);
    }
}
