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
 * @property int|null $medium_code
 * @property int|null $is_science
 * @property int|null $is_pilot
 * @property int|null $tma_max_marks
 * @property int|null $tma_min_marks
 * @property int|null $theory_max_marks
 * @property float|null $practical_max_marks
 * @property int|null $is_iti_toc
 * @property int|null $is_toc
 * @property int|null $is_vocational
 * @property int|null $is_agneevir
 * @property int|null $is_active
 * @property int|null $is_deleted
 * @property int|null $created_on
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $modified_by
 *
 * @property ArchPublicExamCentreChange[] $archPublicExamCentreChanges
 * @property Course $courseCode
 * @property CourseExamGroupSubject[] $courseExamGroupSubjects
 * @property CourseGroupSubject[] $courseGroupSubjects
 * @property CourseGroup[] $courseGroups
 * @property User $createdBy
 * @property ExamCenterCalendarDetail[] $examCenterCalendarDetails
 * @property ExamCentrePracticalCalendar[] $examCentrePracticalCalendars
 * @property ExamCentrePracticalSubject[] $examCentrePracticalSubjects
 * @property ExamOnDemand[] $examOnDemands
 * @property ExaminationPaper[] $examinationPapers
 * @property ExistingStudentSubjectTmaLog[] $existingStudentSubjectTmaLogs
 * @property ExistingStudentSubject[] $existingStudentSubjects
 * @property ExistingStudent[] $existingStudents
 * @property LabPractical[] $labPracticals
 * @property LogAwdStudentSubject[] $logAwdStudentSubjects
 * @property LogSubjectExpertAssignment[] $logSubjectExpertAssignments
 * @property Medium $mediumCode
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
 * @property StudentResultCorrection[] $studentResultCorrections
 * @property StudentResult[] $studentResults
 * @property StudentSubjectRecheck[] $studentSubjectRechecks
 * @property StudentSubjectTmaLog[] $studentSubjectTmaLogs
 * @property StudentSubject[] $studentSubjects
 * @property Student[] $students
 * @property Student[] $students0
 * @property StudyCenter[] $studyCenters
 * @property StudyCentreSubject[] $studyCentreSubjects
 * @property SubjectExpertDetail[] $subjectExpertDetails
 * @property TextbookAmount[] $textbookAmounts
 * @property TmaDetail[] $tmaDetails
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
            [['trade_id', 'medium_code', 'tma_max_marks', 'tma_min_marks', 'theory_max_marks', 'practical_max_marks', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'default', 'value' => null],
            [['is_deleted'], 'default', 'value' => 0],
            [['is_active'], 'default', 'value' => 1],
            [['code', 'guid', 'course_code', 'name'], 'required'],
            [['code', 'course_code', 'trade_id', 'is_practical', 'on_demand', 'is_language', 'medium_code', 'is_science', 'is_pilot', 'tma_max_marks', 'tma_min_marks', 'theory_max_marks', 'is_iti_toc', 'is_toc', 'is_vocational', 'is_agneevir', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['practical_max_marks'], 'number'],
            [['guid'], 'string', 'max' => 40],
            [['name'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['course_code', 'code'], 'unique', 'targetAttribute' => ['course_code', 'code']],
            [['code'], 'unique'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::class, 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::class, 'targetAttribute' => ['medium_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['modified_by' => 'id']],
            [['trade_id'], 'exist', 'skipOnError' => true, 'targetClass' => Trade::class, 'targetAttribute' => ['trade_id' => 'id']],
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
            'medium_code' => 'Medium Code',
            'is_science' => 'Is Science',
            'is_pilot' => 'Is Pilot',
            'tma_max_marks' => 'Tma Max Marks',
            'tma_min_marks' => 'Tma Min Marks',
            'theory_max_marks' => 'Theory Max Marks',
            'practical_max_marks' => 'Practical Max Marks',
            'is_iti_toc' => 'Is Iti Toc',
            'is_toc' => 'Is Toc',
            'is_vocational' => 'Is Vocational',
            'is_agneevir' => 'Is Agneevir',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * Gets query for [[ArchPublicExamCentreChanges]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArchPublicExamCentreChanges()
    {
        return $this->hasMany(ArchPublicExamCentreChange::class, ['subject_code' => 'code']);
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
     * Gets query for [[CourseExamGroupSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseExamGroupSubjects()
    {
        return $this->hasMany(CourseExamGroupSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[CourseGroupSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroupSubjects()
    {
        return $this->hasMany(CourseGroupSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[CourseGroups]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups()
    {
        return $this->hasMany(CourseGroup::class, ['id' => 'course_group_id'])->viaTable('course_exam_group_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[ExamCenterCalendarDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCalendarDetails()
    {
        return $this->hasMany(ExamCenterCalendarDetail::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExamCentrePracticalCalendars]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticalCalendars()
    {
        return $this->hasMany(ExamCentrePracticalCalendar::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExamCentrePracticalSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticalSubjects()
    {
        return $this->hasMany(ExamCentrePracticalSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExamOnDemands]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExaminationPapers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExaminationPapers()
    {
        return $this->hasMany(ExaminationPaper::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExistingStudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjectTmaLogs()
    {
        return $this->hasMany(ExistingStudentSubjectTmaLog::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExistingStudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjects()
    {
        return $this->hasMany(ExistingStudentSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ExistingStudents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudents()
    {
        return $this->hasMany(ExistingStudent::class, ['id' => 'existing_student_id'])->viaTable('existing_student_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[LabPracticals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLabPracticals()
    {
        return $this->hasMany(LabPractical::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[LogAwdStudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogAwdStudentSubjects()
    {
        return $this->hasMany(LogAwdStudentSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[LogSubjectExpertAssignments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogSubjectExpertAssignments()
    {
        return $this->hasMany(LogSubjectExpertAssignment::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[MediumCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMediumCode()
    {
        return $this->hasOne(Medium::class, ['code' => 'medium_code']);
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
     * Gets query for [[OndemandAwards]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwards()
    {
        return $this->hasMany(OndemandAward::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[PcpBatches]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[PublicExamCentreChanges]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCentreChanges()
    {
        return $this->hasMany(PublicExamCentreChange::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[PublicExamDatesheets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheets()
    {
        return $this->hasMany(PublicExamDatesheet::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ResultSubjectArchieves]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultSubjectArchieves()
    {
        return $this->hasMany(ResultSubjectArchieve::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[ResultSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultSubjects()
    {
        return $this->hasMany(ResultSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Results]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResults()
    {
        return $this->hasMany(Result::class, ['id' => 'result_id'])->viaTable('result_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Results0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResults0()
    {
        return $this->hasMany(ResultArchieve::class, ['id' => 'result_id'])->viaTable('result_subject_archieve', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentExamOndemands]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamOndemands()
    {
        return $this->hasMany(StudentExamOndemand::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentExamSubjectApril20s]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjectApril20s()
    {
        return $this->hasMany(StudentExamSubjectApril20::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentExamSubjectArchieves]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjectArchieves()
    {
        return $this->hasMany(StudentExamSubjectArchieve::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentExamSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjects()
    {
        return $this->hasMany(StudentExamSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentFreeExamSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFreeExamSubjects()
    {
        return $this->hasMany(StudentFreeExamSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentPreviousSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentPreviousSubjects()
    {
        return $this->hasMany(StudentPreviousSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentRecheckSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrections()
    {
        return $this->hasMany(StudentResultCorrection::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentResults]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResults()
    {
        return $this->hasMany(StudentResult::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentSubjectRechecks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectRechecks()
    {
        return $this->hasMany(StudentSubjectRecheck::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectTmaLogs()
    {
        return $this->hasMany(StudentSubjectTmaLog::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjects()
    {
        return $this->hasMany(StudentSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Students]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::class, ['id' => 'student_id'])->viaTable('student_previous_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Students0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::class, ['id' => 'student_id'])->viaTable('student_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudyCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenters()
    {
        return $this->hasMany(StudyCenter::class, ['id' => 'study_center_id'])->viaTable('study_centre_subject', ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[StudyCentreSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCentreSubjects()
    {
        return $this->hasMany(StudyCentreSubject::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[SubjectExpertDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertDetails()
    {
        return $this->hasMany(SubjectExpertDetail::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[TextbookAmounts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTextbookAmounts()
    {
        return $this->hasMany(TextbookAmount::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[TmaDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTmaDetails()
    {
        return $this->hasMany(TmaDetail::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Tmas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTmas()
    {
        return $this->hasMany(Tma::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[Trade]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrade()
    {
        return $this->hasOne(Trade::class, ['id' => 'trade_id']);
    }

    /**
     * Gets query for [[UploadExams]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUploadExams()
    {
        return $this->hasMany(UploadExam::class, ['subject_code' => 'code']);
    }

    /**
     * Gets query for [[VideoGalleries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideoGalleries()
    {
        return $this->hasMany(VideoGallery::class, ['subject_code' => 'code']);
    }

}
