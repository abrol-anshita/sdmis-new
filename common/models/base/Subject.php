<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject".
 *
 * @property int $code
 * @property string $guid
 * @property int $course_code
 * @property int|null $trade_id
 * @property string $name
 * @property int|null $is_practical
 * @property int|null $on_demand
 * @property int|null $is_language
 * @property int|null $is_science
 * @property int|null $is_pilot
 * @property int|null $tma_max_marks
 * @property int|null $tma_min_marks
 * @property int|null $is_iti_toc
 * @property int|null $is_toc
 * @property int|null $is_vocational
 * @property int|null $is_active
 * @property int|null $is_deleted
 * @property int|null $created_on
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $modified_by
 *
 * @property ArchivePublicExamCentreChange[] $archivePublicExamCentreChanges
 * @property Course $courseCode
 * @property CourseExamGroupSubject[] $courseExamGroupSubjects
 * @property CourseGroupSubject[] $courseGroupSubjects
 * @property CourseGroup[] $courseGroups
 * @property CourseGroup[] $courseGroups0
 * @property User $createdBy
 * @property ExamCentrePracticalCalendar[] $examCentrePracticalCalendars
 * @property ExamCentrePracticalSubject[] $examCentrePracticalSubjects
 * @property ExamDatesheet[] $examDatesheets
 * @property ExamOnDemand[] $examOnDemands
 * @property ExaminationPaper[] $examinationPapers
 * @property ExistingStudentSubjectTmaLog[] $existingStudentSubjectTmaLogs
 * @property ExistingStudentSubject[] $existingStudentSubjects
 * @property ExistingStudent[] $existingStudents
 * @property User $modifiedBy
 * @property OndemandAward[] $ondemandAwards
 * @property PcpBatch[] $pcpBatches
 * @property PublicExamCentreChange[] $publicExamCentreChanges
 * @property PublicExamDatesheet[] $publicExamDatesheets
 * @property ResultSubjectArchieve[] $resultSubjectArchieves
 * @property ResultSubject[] $resultSubjects
 * @property Result[] $results
 * @property ResultArchieve[] $results0
 * @property StudentExamOndemand[] $studentExamOndemands
 * @property StudentExamSubjectApril20[] $studentExamSubjectApril20s
 * @property StudentExamSubjectArchieve[] $studentExamSubjectArchieves
 * @property StudentExamSubject[] $studentExamSubjects
 * @property StudentFreeExamSubject[] $studentFreeExamSubjects
 * @property StudentPreviousSubject[] $studentPreviousSubjects
 * @property StudentRecheckSubject[] $studentRecheckSubjects
 * @property StudentResult[] $studentResults
 * @property StudentSubjectTmaLog[] $studentSubjectTmaLogs
 * @property StudentSubject[] $studentSubjects
 * @property Student[] $students
 * @property Student[] $students0
 * @property TextbookAmount[] $textbookAmounts
 * @property Tma[] $tmas
 * @property Trade $trade
 * @property UploadExam[] $uploadExams
 * @property VideoGallery[] $videoGalleries
 */
class Subject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'course_code', 'name'], 'required'],
            [['code', 'course_code', 'trade_id', 'is_practical', 'on_demand', 'is_language', 'is_science', 'is_pilot', 'tma_max_marks', 'tma_min_marks', 'is_iti_toc', 'is_toc', 'is_vocational', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['name'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['course_code', 'code'], 'unique', 'targetAttribute' => ['course_code', 'code']],
            [['code'], 'unique'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['trade_id'], 'exist', 'skipOnError' => true, 'targetClass' => Trade::className(), 'targetAttribute' => ['trade_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'code' => 'Code',
            'guid' => 'Guid',
            'course_code' => 'Course Code',
            'trade_id' => 'Trade ID',
            'name' => 'Name',
            'is_practical' => 'Is Practical',
            'on_demand' => 'On Demand',
            'is_language' => 'Is Language',
            'is_science' => 'Is Science',
            'is_pilot' => 'Is Pilot',
            'tma_max_marks' => 'Tma Max Marks',
            'tma_min_marks' => 'Tma Min Marks',
            'is_iti_toc' => 'Is Iti Toc',
            'is_toc' => 'Is Toc',
            'is_vocational' => 'Is Vocational',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * Gets query for [[ArchivePublicExamCentreChanges]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArchivePublicExamCentreChanges()
    {
        return $this->hasMany(ArchivePublicExamCentreChange::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[CourseCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
    }

    /**
     * Gets query for [[CourseExamGroupSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseExamGroupSubjects()
    {
        return $this->hasMany(CourseExamGroupSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[CourseGroupSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroupSubjects()
    {
        return $this->hasMany(CourseGroupSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[CourseGroups]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups()
    {
        return $this->hasMany(CourseGroup::className(), ['id' => 'course_group_id'])->viaTable('course_exam_group_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[CourseGroups0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups0()
    {
        return $this->hasMany(CourseGroup::className(), ['id' => 'course_group_id'])->viaTable('course_group_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[ExamCentrePracticalCalendars]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticalCalendars()
    {
        return $this->hasMany(ExamCentrePracticalCalendar::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExamCentrePracticalSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticalSubjects()
    {
        return $this->hasMany(ExamCentrePracticalSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExamDatesheets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamDatesheets()
    {
        return $this->hasMany(ExamDatesheet::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExamOnDemands]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExaminationPapers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExaminationPapers()
    {
        return $this->hasMany(ExaminationPaper::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExistingStudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjectTmaLogs()
    {
        return $this->hasMany(ExistingStudentSubjectTmaLog::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExistingStudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjects()
    {
        return $this->hasMany(ExistingStudentSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExistingStudents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudents()
    {
        return $this->hasMany(ExistingStudent::className(), ['id' => 'existing_student_id'])->viaTable('existing_student_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[OndemandAwards]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwards()
    {
        return $this->hasMany(OndemandAward::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[PcpBatches]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[PublicExamCentreChanges]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCentreChanges()
    {
        return $this->hasMany(PublicExamCentreChange::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[PublicExamDatesheets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheets()
    {
        return $this->hasMany(PublicExamDatesheet::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ResultSubjectArchieves]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultSubjectArchieves()
    {
        return $this->hasMany(ResultSubjectArchieve::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ResultSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultSubjects()
    {
        return $this->hasMany(ResultSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Results]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResults()
    {
        return $this->hasMany(Result::className(), ['id' => 'result_id'])->viaTable('result_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Results0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResults0()
    {
        return $this->hasMany(ResultArchieve::className(), ['id' => 'result_id'])->viaTable('result_subject_archieve', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentExamOndemands]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamOndemands()
    {
        return $this->hasMany(StudentExamOndemand::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentExamSubjectApril20s]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjectApril20s()
    {
        return $this->hasMany(StudentExamSubjectApril20::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentExamSubjectArchieves]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjectArchieves()
    {
        return $this->hasMany(StudentExamSubjectArchieve::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentExamSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjects()
    {
        return $this->hasMany(StudentExamSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentFreeExamSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFreeExamSubjects()
    {
        return $this->hasMany(StudentFreeExamSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentPreviousSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentPreviousSubjects()
    {
        return $this->hasMany(StudentPreviousSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentRecheckSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentResults]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResults()
    {
        return $this->hasMany(StudentResult::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectTmaLogs()
    {
        return $this->hasMany(StudentSubjectTmaLog::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjects()
    {
        return $this->hasMany(StudentSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Students]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['id' => 'student_id'])->viaTable('student_previous_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Students0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::className(), ['id' => 'student_id'])->viaTable('student_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[TextbookAmounts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTextbookAmounts()
    {
        return $this->hasMany(TextbookAmount::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Tmas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTmas()
    {
        return $this->hasMany(Tma::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Trade]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrade()
    {
        return $this->hasOne(Trade::className(), ['id' => 'trade_id']);
    }

    /**
     * Gets query for [[UploadExams]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUploadExams()
    {
        return $this->hasMany(UploadExam::className(), ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[VideoGalleries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideoGalleries()
    {
        return $this->hasMany(VideoGallery::className(), ['subject_code' => 'code']);
    }
}
