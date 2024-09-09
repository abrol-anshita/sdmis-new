<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $guid
 * @property int|null $ref_id
 * @property int|null $role_id
 * @property string $username
 * @property string $auth_key
 * @property string|null $access_token
 * @property string|null $google_secret_key
 * @property string $password_hash
 * @property string|null $old_password1
 * @property string|null $old_password2
 * @property string|null $old_password3
 * @property string|null $password_reset_token
 * @property string|null $api_auth_token
 * @property string|null $api_auth_token_expiry
 * @property string|null $sso_token
 * @property string $firstname
 * @property string|null $lastname
 * @property int|null $mobile
 * @property string $email
 * @property int $status
 * @property int|null $student_capacity
 * @property int|null $student_count
 * @property int|null $verifier_clock
 * @property int|null $approver_clock
 * @property int|null $is_overflow
 * @property int|null $is_deleted
 * @property int|null $last_login
 * @property int|null $failed_attempt
 * @property int|null $failed_timestamp
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $modified_on
 * @property int|null $created_on
 *
 * @property AcademicYear[] $academicYears
 * @property AcademicYear[] $academicYears0
 * @property AccountHead[] $accountHeads
 * @property ArchivePublicExamCentreChange[] $archivePublicExamCentreChanges
 * @property ArchivePublicExamCentreChange[] $archivePublicExamCentreChanges0
 * @property AuthAssignment[] $authAssignments
 * @property BleapStudentLog[] $bleapStudentLogs
 * @property BlockDate[] $blockDates
 * @property BlockDate[] $blockDates0
 * @property Block[] $blocks
 * @property Block[] $blocks0
 * @property Board[] $boards
 * @property Board[] $boards0
 * @property BulkTransactionDetail[] $bulkTransactionDetails
 * @property BulkTransactionDetail[] $bulkTransactionDetails0
 * @property BulkTransaction[] $bulkTransactions
 * @property BulkTransaction[] $bulkTransactions0
 * @property CenterRegistrationActivity[] $centerRegistrationActivities
 * @property CenterRegistrationDocument[] $centerRegistrationDocuments
 * @property CourseExamGroup[] $courseExamGroups
 * @property CourseGroup[] $courseGroups
 * @property CourseMedium[] $courseMedia
 * @property CourseMedium[] $courseMedia0
 * @property Course[] $courses
 * @property Course[] $courses0
 * @property DashboardNotification[] $dashboardNotifications
 * @property District[] $districts
 * @property DownloadExaminationPaper[] $downloadExaminationPapers
 * @property EserviceDetail[] $eserviceDetails
 * @property EserviceDetail[] $eserviceDetails0
 * @property Eservice[] $eservices
 * @property Eservice[] $eservices0
 * @property ExamBlockDate[] $examBlockDates
 * @property ExamBlockDate[] $examBlockDates0
 * @property ExamCenterCalendar[] $examCenterCalendars
 * @property ExamCenter[] $examCenters
 * @property ExamCenter[] $examCenters0
 * @property ExamCentrePracticalCalendar[] $examCentrePracticalCalendars
 * @property ExamCentrePracticalCentre[] $examCentrePracticalCentres
 * @property ExamCentrePracticalSubject[] $examCentrePracticalSubjects
 * @property ExamCentrePractical[] $examCentrePracticals
 * @property ExamCentrePractical[] $examCentrePracticals0
 * @property ExamOnDemandPractical[] $examOnDemandPracticals
 * @property ExamOnDemandPractical[] $examOnDemandPracticals0
 * @property ExaminationPaper[] $examinationPapers
 * @property ExistingStudentSubjectTmaLog[] $existingStudentSubjectTmaLogs
 * @property FeeDetail[] $feeDetails
 * @property FeeDetail[] $feeDetails0
 * @property Fee[] $fees
 * @property Fee[] $fees0
 * @property AuthItem[] $itemNames
 * @property LabPractical[] $labPracticals
 * @property LabPractical[] $labPracticals0
 * @property ListType[] $listTypes
 * @property ListType[] $listTypes0
 * @property LogStudentApi[] $logStudentApis
 * @property LogStudentResultCorrection[] $logStudentResultCorrections
 * @property LogSubjectExpertAssignment[] $logSubjectExpertAssignments
 * @property LogUserActivity[] $logUserActivities
 * @property Medium[] $media
 * @property Medium[] $media0
 * @property MessageLog[] $messageLogs
 * @property MessageTemplate[] $messageTemplates
 * @property MstQualification[] $mstQualifications
 * @property MstQualification[] $mstQualifications0
 * @property MstUniversity[] $mstUniversities
 * @property MstUniversity[] $mstUniversities0
 * @property Notification[] $notifications
 * @property Notification[] $notifications0
 * @property OndemandAwardMedia[] $ondemandAwardMedia
 * @property OndemandAwardMedia[] $ondemandAwardMedia0
 * @property OndemandAward[] $ondemandAwards
 * @property OndemandAward[] $ondemandAwards0
 * @property OtherFee[] $otherFees
 * @property OtherFee[] $otherFees0
 * @property OtherTransactionRefundActivity[] $otherTransactionRefundActivities
 * @property PcpBatchCalendarMedia[] $pcpBatchCalendarMedia
 * @property PcpBatchCalendarMedia[] $pcpBatchCalendarMedia0
 * @property PcpBatch[] $pcpBatches
 * @property PcpBatch[] $pcpBatches0
 * @property PcpCalendar[] $pcpCalendars
 * @property PcpCalendar[] $pcpCalendars0
 * @property PcpStudyCentreAllocation[] $pcpStudyCentreAllocations
 * @property PcpStudyCentreAllocation[] $pcpStudyCentreAllocations0
 * @property PublicExamAttendance[] $publicExamAttendances
 * @property PublicExamAttendance[] $publicExamAttendances0
 * @property PublicExamCenterAttendanceSummary[] $publicExamCenterAttendanceSummaries
 * @property PublicExamCenterAttendanceSummary[] $publicExamCenterAttendanceSummaries0
 * @property PublicExamCenter[] $publicExamCenters
 * @property PublicExamCenter[] $publicExamCenters0
 * @property PublicExamCentreChange[] $publicExamCentreChanges
 * @property PublicExamCentreChange[] $publicExamCentreChanges0
 * @property PublicExamDatesheet[] $publicExamDatesheets
 * @property PublicExamDatesheet[] $publicExamDatesheets0
 * @property PublicSubExamCenter[] $publicSubExamCenters
 * @property PublicSubExamCenter[] $publicSubExamCenters0
 * @property Regional[] $regionals
 * @property Regional[] $regionals0
 * @property ResultArchieve[] $resultArchieves
 * @property ResultCorrection[] $resultCorrections
 * @property ResultCorrection[] $resultCorrections0
 * @property Result[] $results
 * @property Role $role
 * @property State[] $states
 * @property State[] $states0
 * @property Stream[] $streams
 * @property Stream[] $streams0
 * @property StudentActivity[] $studentActivities
 * @property StudentAddress[] $studentAddresses
 * @property StudentConsent[] $studentConsents
 * @property StudentDocumentArchive[] $studentDocumentArchives
 * @property StudentDocument[] $studentDocuments
 * @property StudentFee[] $studentFees
 * @property StudentFee[] $studentFees0
 * @property StudentResultCorrection[] $studentResultCorrections
 * @property StudentSubjectTmaLog[] $studentSubjectTmaLogs
 * @property StudentVideo[] $studentVideos
 * @property Student[] $students
 * @property Student[] $students0
 * @property StudyCenterDatesheet[] $studyCenterDatesheets
 * @property StudyCenterDatesheet[] $studyCenterDatesheets0
 * @property StudyCenterLog[] $studyCenterLogs
 * @property StudyCenterNotification[] $studyCenterNotifications
 * @property StudyCenterStatus[] $studyCenterStatuses
 * @property StudyCenterStatus[] $studyCenterStatuses0
 * @property SubjectExpert $subjectExpert
 * @property SubjectExpertDocument[] $subjectExpertDocuments
 * @property SubjectExpertYear[] $subjectExpertYears
 * @property SubjectExpert[] $subjectExperts
 * @property SubjectExpert[] $subjectExperts0
 * @property Subject[] $subjects
 * @property Subject[] $subjects0
 * @property TextbookAmount[] $textbookAmounts
 * @property TextbookAmount[] $textbookAmounts0
 * @property Tma[] $tmas
 * @property Trade[] $trades
 * @property TransactionRefundActivity[] $transactionRefundActivities
 * @property UserConnection[] $userConnections
 * @property UserPermission[] $userPermissions
 * @property VideoGallery[] $videoGalleries
 * @property VideoGallery[] $videoGalleries0
 * @property VocationalTrade[] $vocationalTrades
 */
class User extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'username', 'auth_key', 'password_hash', 'firstname', 'email'], 'required'],
            [['ref_id', 'role_id', 'mobile', 'status', 'student_capacity', 'student_count', 'verifier_clock', 'approver_clock', 'is_overflow', 'is_deleted', 'last_login', 'failed_attempt', 'failed_timestamp', 'created_by', 'modified_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['username', 'password_hash', 'old_password1', 'old_password2', 'old_password3', 'password_reset_token', 'api_auth_token', 'api_auth_token_expiry', 'sso_token', 'firstname', 'lastname', 'email'], 'string', 'max' => 255],
            [['auth_key', 'access_token', 'google_secret_key'], 'string', 'max' => 32],
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['guid'], 'unique'],
            [['password_reset_token'], 'unique'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Role::class, 'targetAttribute' => ['role_id' => 'id']],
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
            'ref_id' => 'Ref ID',
            'role_id' => 'Role ID',
            'username' => 'Username',
            'auth_key' => 'Auth Key',
            'access_token' => 'Access Token',
            'google_secret_key' => 'Google Secret Key',
            'password_hash' => 'Password Hash',
            'old_password1' => 'Old Password 1',
            'old_password2' => 'Old Password 2',
            'old_password3' => 'Old Password 3',
            'password_reset_token' => 'Password Reset Token',
            'api_auth_token' => 'Api Auth Token',
            'api_auth_token_expiry' => 'Api Auth Token Expiry',
            'sso_token' => 'Sso Token',
            'firstname' => 'Firstname',
            'lastname' => 'Lastname',
            'mobile' => 'Mobile',
            'email' => 'Email',
            'status' => 'Status',
            'student_capacity' => 'Student Capacity',
            'student_count' => 'Student Count',
            'verifier_clock' => 'Verifier Clock',
            'approver_clock' => 'Approver Clock',
            'is_overflow' => 'Is Overflow',
            'is_deleted' => 'Is Deleted',
            'last_login' => 'Last Login',
            'failed_attempt' => 'Failed Attempt',
            'failed_timestamp' => 'Failed Timestamp',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[AcademicYears]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYears()
    {
        return $this->hasMany(AcademicYear::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[AcademicYears0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYears0()
    {
        return $this->hasMany(AcademicYear::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[AccountHeads]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAccountHeads()
    {
        return $this->hasMany(AccountHead::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ArchivePublicExamCentreChanges]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArchivePublicExamCentreChanges()
    {
        return $this->hasMany(ArchivePublicExamCentreChange::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ArchivePublicExamCentreChanges0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArchivePublicExamCentreChanges0()
    {
        return $this->hasMany(ArchivePublicExamCentreChange::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[AuthAssignments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthAssignments()
    {
        return $this->hasMany(AuthAssignment::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[BleapStudentLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBleapStudentLogs()
    {
        return $this->hasMany(BleapStudentLog::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[BlockDates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockDates()
    {
        return $this->hasMany(BlockDate::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[BlockDates0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockDates0()
    {
        return $this->hasMany(BlockDate::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Blocks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlocks()
    {
        return $this->hasMany(Block::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Blocks0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlocks0()
    {
        return $this->hasMany(Block::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Boards]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoards()
    {
        return $this->hasMany(Board::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Boards0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoards0()
    {
        return $this->hasMany(Board::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[BulkTransactionDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[BulkTransactionDetails0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails0()
    {
        return $this->hasMany(BulkTransactionDetail::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[BulkTransactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactions()
    {
        return $this->hasMany(BulkTransaction::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[BulkTransactions0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactions0()
    {
        return $this->hasMany(BulkTransaction::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[CenterRegistrationActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistrationActivities()
    {
        return $this->hasMany(CenterRegistrationActivity::class, ['action_by' => 'id']);
    }

    /**
     * Gets query for [[CenterRegistrationDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistrationDocuments()
    {
        return $this->hasMany(CenterRegistrationDocument::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[CourseExamGroups]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseExamGroups()
    {
        return $this->hasMany(CourseExamGroup::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[CourseGroups]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups()
    {
        return $this->hasMany(CourseGroup::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[CourseMedia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseMedia()
    {
        return $this->hasMany(CourseMedium::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[CourseMedia0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseMedia0()
    {
        return $this->hasMany(CourseMedium::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Courses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourses()
    {
        return $this->hasMany(Course::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Courses0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourses0()
    {
        return $this->hasMany(Course::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[DashboardNotifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDashboardNotifications()
    {
        return $this->hasMany(DashboardNotification::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Districts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDistricts()
    {
        return $this->hasMany(District::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[DownloadExaminationPapers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDownloadExaminationPapers()
    {
        return $this->hasMany(DownloadExaminationPaper::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[EserviceDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEserviceDetails()
    {
        return $this->hasMany(EserviceDetail::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[EserviceDetails0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEserviceDetails0()
    {
        return $this->hasMany(EserviceDetail::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Eservices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEservices()
    {
        return $this->hasMany(Eservice::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Eservices0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEservices0()
    {
        return $this->hasMany(Eservice::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExamBlockDates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamBlockDates()
    {
        return $this->hasMany(ExamBlockDate::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamBlockDates0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamBlockDates0()
    {
        return $this->hasMany(ExamBlockDate::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCenterCalendars]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCalendars()
    {
        return $this->hasMany(ExamCenterCalendar::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenters()
    {
        return $this->hasMany(ExamCenter::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCenters0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenters0()
    {
        return $this->hasMany(ExamCenter::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCentrePracticalCalendars]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticalCalendars()
    {
        return $this->hasMany(ExamCentrePracticalCalendar::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCentrePracticalCentres]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticalCentres()
    {
        return $this->hasMany(ExamCentrePracticalCentre::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCentrePracticalSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticalSubjects()
    {
        return $this->hasMany(ExamCentrePracticalSubject::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCentrePracticals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticals()
    {
        return $this->hasMany(ExamCentrePractical::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCentrePracticals0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticals0()
    {
        return $this->hasMany(ExamCentrePractical::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExamOnDemandPracticals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemandPracticals()
    {
        return $this->hasMany(ExamOnDemandPractical::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamOnDemandPracticals0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemandPracticals0()
    {
        return $this->hasMany(ExamOnDemandPractical::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExaminationPapers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExaminationPapers()
    {
        return $this->hasMany(ExaminationPaper::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExistingStudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjectTmaLogs()
    {
        return $this->hasMany(ExistingStudentSubjectTmaLog::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[FeeDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeeDetails()
    {
        return $this->hasMany(FeeDetail::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[FeeDetails0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeeDetails0()
    {
        return $this->hasMany(FeeDetail::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Fees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFees()
    {
        return $this->hasMany(Fee::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Fees0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFees0()
    {
        return $this->hasMany(Fee::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ItemNames]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getItemNames()
    {
        return $this->hasMany(AuthItem::class, ['name' => 'item_name'])->viaTable('auth_assignment', ['user_id' => 'id']);
    }

    /**
     * Gets query for [[LabPracticals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLabPracticals()
    {
        return $this->hasMany(LabPractical::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[LabPracticals0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLabPracticals0()
    {
        return $this->hasMany(LabPractical::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ListTypes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getListTypes()
    {
        return $this->hasMany(ListType::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ListTypes0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getListTypes0()
    {
        return $this->hasMany(ListType::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[LogStudentApis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogStudentApis()
    {
        return $this->hasMany(LogStudentApi::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[LogStudentResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogStudentResultCorrections()
    {
        return $this->hasMany(LogStudentResultCorrection::class, ['user_by' => 'id']);
    }

    /**
     * Gets query for [[LogSubjectExpertAssignments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogSubjectExpertAssignments()
    {
        return $this->hasMany(LogSubjectExpertAssignment::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[LogUserActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogUserActivities()
    {
        return $this->hasMany(LogUserActivity::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasMany(Medium::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Media0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia0()
    {
        return $this->hasMany(Medium::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[MessageLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMessageLogs()
    {
        return $this->hasMany(MessageLog::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[MessageTemplates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMessageTemplates()
    {
        return $this->hasMany(MessageTemplate::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[MstQualifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMstQualifications()
    {
        return $this->hasMany(MstQualification::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[MstQualifications0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMstQualifications0()
    {
        return $this->hasMany(MstQualification::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[MstUniversities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMstUniversities()
    {
        return $this->hasMany(MstUniversity::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[MstUniversities0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMstUniversities0()
    {
        return $this->hasMany(MstUniversity::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Notifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notification::class, ['user_created_by' => 'id']);
    }

    /**
     * Gets query for [[Notifications0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications0()
    {
        return $this->hasMany(Notification::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[OndemandAwardMedia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwardMedia()
    {
        return $this->hasMany(OndemandAwardMedia::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[OndemandAwardMedia0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwardMedia0()
    {
        return $this->hasMany(OndemandAwardMedia::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[OndemandAwards]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwards()
    {
        return $this->hasMany(OndemandAward::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[OndemandAwards0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwards0()
    {
        return $this->hasMany(OndemandAward::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[OtherFees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOtherFees()
    {
        return $this->hasMany(OtherFee::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[OtherFees0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOtherFees0()
    {
        return $this->hasMany(OtherFee::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[OtherTransactionRefundActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOtherTransactionRefundActivities()
    {
        return $this->hasMany(OtherTransactionRefundActivity::class, ['user_by' => 'id']);
    }

    /**
     * Gets query for [[PcpBatchCalendarMedia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatchCalendarMedia()
    {
        return $this->hasMany(PcpBatchCalendarMedia::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PcpBatchCalendarMedia0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatchCalendarMedia0()
    {
        return $this->hasMany(PcpBatchCalendarMedia::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PcpBatches]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PcpBatches0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches0()
    {
        return $this->hasMany(PcpBatch::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PcpCalendars]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpCalendars()
    {
        return $this->hasMany(PcpCalendar::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PcpCalendars0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpCalendars0()
    {
        return $this->hasMany(PcpCalendar::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PcpStudyCentreAllocations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpStudyCentreAllocations()
    {
        return $this->hasMany(PcpStudyCentreAllocation::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PcpStudyCentreAllocations0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpStudyCentreAllocations0()
    {
        return $this->hasMany(PcpStudyCentreAllocation::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamAttendances]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamAttendances()
    {
        return $this->hasMany(PublicExamAttendance::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamAttendances0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamAttendances0()
    {
        return $this->hasMany(PublicExamAttendance::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCenterAttendanceSummaries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterAttendanceSummaries()
    {
        return $this->hasMany(PublicExamCenterAttendanceSummary::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCenterAttendanceSummaries0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterAttendanceSummaries0()
    {
        return $this->hasMany(PublicExamCenterAttendanceSummary::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenters()
    {
        return $this->hasMany(PublicExamCenter::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCenters0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenters0()
    {
        return $this->hasMany(PublicExamCenter::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCentreChanges]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCentreChanges()
    {
        return $this->hasMany(PublicExamCentreChange::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCentreChanges0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCentreChanges0()
    {
        return $this->hasMany(PublicExamCentreChange::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamDatesheets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheets()
    {
        return $this->hasMany(PublicExamDatesheet::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamDatesheets0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheets0()
    {
        return $this->hasMany(PublicExamDatesheet::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicSubExamCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicSubExamCenters()
    {
        return $this->hasMany(PublicSubExamCenter::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicSubExamCenters0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicSubExamCenters0()
    {
        return $this->hasMany(PublicSubExamCenter::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Regionals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegionals()
    {
        return $this->hasMany(Regional::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Regionals0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegionals0()
    {
        return $this->hasMany(Regional::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ResultArchieves]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultArchieves()
    {
        return $this->hasMany(ResultArchieve::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultCorrections()
    {
        return $this->hasMany(ResultCorrection::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ResultCorrections0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultCorrections0()
    {
        return $this->hasMany(ResultCorrection::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Results]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResults()
    {
        return $this->hasMany(Result::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Role::class, ['id' => 'role_id']);
    }

    /**
     * Gets query for [[States]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStates()
    {
        return $this->hasMany(State::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[States0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStates0()
    {
        return $this->hasMany(State::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Streams]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreams()
    {
        return $this->hasMany(Stream::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Streams0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreams0()
    {
        return $this->hasMany(Stream::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentActivities()
    {
        return $this->hasMany(StudentActivity::class, ['user_by' => 'id']);
    }

    /**
     * Gets query for [[StudentAddresses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentAddresses()
    {
        return $this->hasMany(StudentAddress::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentConsents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentConsents()
    {
        return $this->hasMany(StudentConsent::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudentDocumentArchives]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocumentArchives()
    {
        return $this->hasMany(StudentDocumentArchive::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocuments()
    {
        return $this->hasMany(StudentDocument::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentFees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasMany(StudentFee::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudentFees0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees0()
    {
        return $this->hasMany(StudentFee::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrections()
    {
        return $this->hasMany(StudentResultCorrection::class, ['assigned_user_id' => 'id']);
    }

    /**
     * Gets query for [[StudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectTmaLogs()
    {
        return $this->hasMany(StudentSubjectTmaLog::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudentVideos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentVideos()
    {
        return $this->hasMany(StudentVideo::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Students]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::class, ['approved_by' => 'id']);
    }

    /**
     * Gets query for [[Students0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::class, ['verified_by' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterDatesheets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterDatesheets()
    {
        return $this->hasMany(StudyCenterDatesheet::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterDatesheets0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterDatesheets0()
    {
        return $this->hasMany(StudyCenterDatesheet::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterLogs()
    {
        return $this->hasMany(StudyCenterLog::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterNotifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterNotifications()
    {
        return $this->hasMany(StudyCenterNotification::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterStatuses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterStatuses()
    {
        return $this->hasMany(StudyCenterStatus::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterStatuses0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterStatuses0()
    {
        return $this->hasMany(StudyCenterStatus::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpert]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpert()
    {
        return $this->hasOne(SubjectExpert::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpertDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertDocuments()
    {
        return $this->hasMany(SubjectExpertDocument::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpertYears]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertYears()
    {
        return $this->hasMany(SubjectExpertYear::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[SubjectExperts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExperts()
    {
        return $this->hasMany(SubjectExpert::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[SubjectExperts0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExperts0()
    {
        return $this->hasMany(SubjectExpert::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Subjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjects()
    {
        return $this->hasMany(Subject::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Subjects0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjects0()
    {
        return $this->hasMany(Subject::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[TextbookAmounts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTextbookAmounts()
    {
        return $this->hasMany(TextbookAmount::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[TextbookAmounts0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTextbookAmounts0()
    {
        return $this->hasMany(TextbookAmount::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Tmas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTmas()
    {
        return $this->hasMany(Tma::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Trades]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrades()
    {
        return $this->hasMany(Trade::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[TransactionRefundActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionRefundActivities()
    {
        return $this->hasMany(TransactionRefundActivity::class, ['user_by' => 'id']);
    }

    /**
     * Gets query for [[UserConnections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserConnections()
    {
        return $this->hasMany(UserConnection::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[UserPermissions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserPermissions()
    {
        return $this->hasMany(UserPermission::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[VideoGalleries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideoGalleries()
    {
        return $this->hasMany(VideoGallery::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[VideoGalleries0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideoGalleries0()
    {
        return $this->hasMany(VideoGallery::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[VocationalTrades]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVocationalTrades()
    {
        return $this->hasMany(VocationalTrade::class, ['created_by' => 'id']);
    }
}
