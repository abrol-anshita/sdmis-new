<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $guid
 * @property int|null $ref_id
 * @property int $role_id
 * @property string $username
 * @property string $auth_key
 * @property string|null $access_token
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
 * @property BlockDate[] $blockDates
 * @property BlockDate[] $blockDates0
 * @property Block[] $blocks
 * @property Block[] $blocks0
 * @property Board[] $boards
 * @property Board[] $boards0
 * @property CenterRegistrationActivity[] $centerRegistrationActivities
 * @property CenterRegistrationDocument[] $centerRegistrationDocuments
 * @property CourseExamGroup[] $courseExamGroups
 * @property CourseGroup[] $courseGroups
 * @property CourseMedium[] $courseMedia
 * @property CourseMedium[] $courseMedia0
 * @property Course[] $courses
 * @property Course[] $courses0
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
 * @property ExamDatesheet[] $examDatesheets
 * @property ExamDatesheet[] $examDatesheets0
 * @property ExamOnDemandPractical[] $examOnDemandPracticals
 * @property ExamOnDemandPractical[] $examOnDemandPracticals0
 * @property ExaminationPaper[] $examinationPapers
 * @property ExistingStudentSubjectTmaLog[] $existingStudentSubjectTmaLogs
 * @property FeeDetail[] $feeDetails
 * @property FeeDetail[] $feeDetails0
 * @property Fee[] $fees
 * @property Fee[] $fees0
 * @property ListType[] $listTypes
 * @property ListType[] $listTypes0
 * @property LogUserActivity[] $logUserActivities
 * @property Medium[] $media
 * @property Medium[] $media0
 * @property MessageLog[] $messageLogs
 * @property MessageTemplate[] $messageTemplates
 * @property Notification[] $notifications
 * @property Notification[] $notifications0
 * @property OndemandAward[] $ondemandAwards
 * @property OndemandAward[] $ondemandAwards0
 * @property OtherFee[] $otherFees
 * @property OtherFee[] $otherFees0
 * @property PcpBatch[] $pcpBatches
 * @property PcpBatch[] $pcpBatches0
 * @property PcpCalendar[] $pcpCalendars
 * @property PcpCalendar[] $pcpCalendars0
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
 * @property Result[] $results
 * @property Role $role
 * @property State[] $states
 * @property State[] $states0
 * @property Stream[] $streams
 * @property Stream[] $streams0
 * @property StudentActivity[] $studentActivities
 * @property StudentAddress[] $studentAddresses
 * @property StudentDocumentArchive[] $studentDocumentArchives
 * @property StudentDocument[] $studentDocuments
 * @property StudentFee[] $studentFees
 * @property StudentFee[] $studentFees0
 * @property StudentSubjectTmaLog[] $studentSubjectTmaLogs
 * @property Student[] $students
 * @property Student[] $students0
 * @property StudyCenterLog[] $studyCenterLogs
 * @property StudyCenterNotification[] $studyCenterNotifications
 * @property Subject[] $subjects
 * @property Subject[] $subjects0
 * @property TextbookAmount[] $textbookAmounts
 * @property TextbookAmount[] $textbookAmounts0
 * @property Trade[] $trades
 * @property TransactionRefundActivity[] $transactionRefundActivities
 * @property UserConnection[] $userConnections
 * @property UserPermission[] $userPermissions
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
            [['guid', 'role_id', 'username', 'auth_key', 'password_hash', 'firstname', 'email'], 'required'],
            [['ref_id', 'role_id', 'mobile', 'status', 'student_capacity', 'student_count', 'verifier_clock', 'approver_clock', 'is_overflow', 'is_deleted', 'last_login', 'failed_attempt', 'failed_timestamp', 'created_by', 'modified_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['username', 'password_hash', 'old_password1', 'old_password2', 'old_password3', 'password_reset_token', 'api_auth_token', 'api_auth_token_expiry', 'sso_token', 'firstname', 'lastname', 'email'], 'string', 'max' => 255],
            [['auth_key', 'access_token'], 'string', 'max' => 32],
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['guid'], 'unique'],
            [['password_reset_token'], 'unique'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Role::className(), 'targetAttribute' => ['role_id' => 'id']],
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
            'password_hash' => 'Password Hash',
            'old_password1' => 'Old Password1',
            'old_password2' => 'Old Password2',
            'old_password3' => 'Old Password3',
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
        return $this->hasMany(AcademicYear::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[AcademicYears0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYears0()
    {
        return $this->hasMany(AcademicYear::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[AccountHeads]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAccountHeads()
    {
        return $this->hasMany(AccountHead::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[BlockDates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockDates()
    {
        return $this->hasMany(BlockDate::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[BlockDates0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockDates0()
    {
        return $this->hasMany(BlockDate::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Blocks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlocks()
    {
        return $this->hasMany(Block::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Blocks0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlocks0()
    {
        return $this->hasMany(Block::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Boards]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoards()
    {
        return $this->hasMany(Board::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Boards0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoards0()
    {
        return $this->hasMany(Board::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[CenterRegistrationActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistrationActivities()
    {
        return $this->hasMany(CenterRegistrationActivity::className(), ['action_by' => 'id']);
    }

    /**
     * Gets query for [[CenterRegistrationDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistrationDocuments()
    {
        return $this->hasMany(CenterRegistrationDocument::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[CourseExamGroups]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseExamGroups()
    {
        return $this->hasMany(CourseExamGroup::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[CourseGroups]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups()
    {
        return $this->hasMany(CourseGroup::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[CourseMedia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseMedia()
    {
        return $this->hasMany(CourseMedium::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[CourseMedia0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseMedia0()
    {
        return $this->hasMany(CourseMedium::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Courses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourses()
    {
        return $this->hasMany(Course::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Courses0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourses0()
    {
        return $this->hasMany(Course::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Districts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDistricts()
    {
        return $this->hasMany(District::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[DownloadExaminationPapers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDownloadExaminationPapers()
    {
        return $this->hasMany(DownloadExaminationPaper::className(), ['user_id' => 'id']);
    }

    /**
     * Gets query for [[EserviceDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEserviceDetails()
    {
        return $this->hasMany(EserviceDetail::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[EserviceDetails0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEserviceDetails0()
    {
        return $this->hasMany(EserviceDetail::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Eservices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEservices()
    {
        return $this->hasMany(Eservice::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Eservices0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEservices0()
    {
        return $this->hasMany(Eservice::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExamBlockDates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamBlockDates()
    {
        return $this->hasMany(ExamBlockDate::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamBlockDates0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamBlockDates0()
    {
        return $this->hasMany(ExamBlockDate::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCenterCalendars]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCalendars()
    {
        return $this->hasMany(ExamCenterCalendar::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenters()
    {
        return $this->hasMany(ExamCenter::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamCenters0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenters0()
    {
        return $this->hasMany(ExamCenter::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExamDatesheets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamDatesheets()
    {
        return $this->hasMany(ExamDatesheet::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamDatesheets0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamDatesheets0()
    {
        return $this->hasMany(ExamDatesheet::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExamOnDemandPracticals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemandPracticals()
    {
        return $this->hasMany(ExamOnDemandPractical::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExamOnDemandPracticals0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemandPracticals0()
    {
        return $this->hasMany(ExamOnDemandPractical::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ExaminationPapers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExaminationPapers()
    {
        return $this->hasMany(ExaminationPaper::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ExistingStudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjectTmaLogs()
    {
        return $this->hasMany(ExistingStudentSubjectTmaLog::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[FeeDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeeDetails()
    {
        return $this->hasMany(FeeDetail::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[FeeDetails0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeeDetails0()
    {
        return $this->hasMany(FeeDetail::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Fees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFees()
    {
        return $this->hasMany(Fee::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Fees0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFees0()
    {
        return $this->hasMany(Fee::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ListTypes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getListTypes()
    {
        return $this->hasMany(ListType::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[ListTypes0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getListTypes0()
    {
        return $this->hasMany(ListType::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[LogUserActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogUserActivities()
    {
        return $this->hasMany(LogUserActivity::className(), ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasMany(Medium::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Media0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia0()
    {
        return $this->hasMany(Medium::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[MessageLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMessageLogs()
    {
        return $this->hasMany(MessageLog::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[MessageTemplates]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMessageTemplates()
    {
        return $this->hasMany(MessageTemplate::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Notifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notification::className(), ['user_created_by' => 'id']);
    }

    /**
     * Gets query for [[Notifications0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications0()
    {
        return $this->hasMany(Notification::className(), ['user_id' => 'id']);
    }

    /**
     * Gets query for [[OndemandAwards]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwards()
    {
        return $this->hasMany(OndemandAward::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[OndemandAwards0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwards0()
    {
        return $this->hasMany(OndemandAward::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[OtherFees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOtherFees()
    {
        return $this->hasMany(OtherFee::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[OtherFees0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOtherFees0()
    {
        return $this->hasMany(OtherFee::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PcpBatches]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PcpBatches0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches0()
    {
        return $this->hasMany(PcpBatch::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PcpCalendars]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpCalendars()
    {
        return $this->hasMany(PcpCalendar::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PcpCalendars0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpCalendars0()
    {
        return $this->hasMany(PcpCalendar::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamAttendances]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamAttendances()
    {
        return $this->hasMany(PublicExamAttendance::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamAttendances0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamAttendances0()
    {
        return $this->hasMany(PublicExamAttendance::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCenterAttendanceSummaries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterAttendanceSummaries()
    {
        return $this->hasMany(PublicExamCenterAttendanceSummary::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCenterAttendanceSummaries0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterAttendanceSummaries0()
    {
        return $this->hasMany(PublicExamCenterAttendanceSummary::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenters()
    {
        return $this->hasMany(PublicExamCenter::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCenters0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenters0()
    {
        return $this->hasMany(PublicExamCenter::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCentreChanges]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCentreChanges()
    {
        return $this->hasMany(PublicExamCentreChange::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamCentreChanges0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCentreChanges0()
    {
        return $this->hasMany(PublicExamCentreChange::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamDatesheets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheets()
    {
        return $this->hasMany(PublicExamDatesheet::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicExamDatesheets0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheets0()
    {
        return $this->hasMany(PublicExamDatesheet::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[PublicSubExamCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicSubExamCenters()
    {
        return $this->hasMany(PublicSubExamCenter::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[PublicSubExamCenters0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublicSubExamCenters0()
    {
        return $this->hasMany(PublicSubExamCenter::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Regionals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegionals()
    {
        return $this->hasMany(Regional::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Regionals0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegionals0()
    {
        return $this->hasMany(Regional::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[ResultArchieves]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultArchieves()
    {
        return $this->hasMany(ResultArchieve::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Results]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResults()
    {
        return $this->hasMany(Result::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Role::className(), ['id' => 'role_id']);
    }

    /**
     * Gets query for [[States]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStates()
    {
        return $this->hasMany(State::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[States0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStates0()
    {
        return $this->hasMany(State::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Streams]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreams()
    {
        return $this->hasMany(Stream::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Streams0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreams0()
    {
        return $this->hasMany(Stream::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentActivities()
    {
        return $this->hasMany(StudentActivity::className(), ['user_by' => 'id']);
    }

    /**
     * Gets query for [[StudentAddresses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentAddresses()
    {
        return $this->hasMany(StudentAddress::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentDocumentArchives]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocumentArchives()
    {
        return $this->hasMany(StudentDocumentArchive::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocuments()
    {
        return $this->hasMany(StudentDocument::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentFees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasMany(StudentFee::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudentFees0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees0()
    {
        return $this->hasMany(StudentFee::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectTmaLogs()
    {
        return $this->hasMany(StudentSubjectTmaLog::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Students]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['approved_by' => 'id']);
    }

    /**
     * Gets query for [[Students0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::className(), ['verified_by' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterLogs()
    {
        return $this->hasMany(StudyCenterLog::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterNotifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterNotifications()
    {
        return $this->hasMany(StudyCenterNotification::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Subjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjects()
    {
        return $this->hasMany(Subject::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[Subjects0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjects0()
    {
        return $this->hasMany(Subject::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[TextbookAmounts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTextbookAmounts()
    {
        return $this->hasMany(TextbookAmount::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[TextbookAmounts0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTextbookAmounts0()
    {
        return $this->hasMany(TextbookAmount::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[Trades]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrades()
    {
        return $this->hasMany(Trade::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[TransactionRefundActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionRefundActivities()
    {
        return $this->hasMany(TransactionRefundActivity::className(), ['user_by' => 'id']);
    }

    /**
     * Gets query for [[UserConnections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserConnections()
    {
        return $this->hasMany(UserConnection::className(), ['user_id' => 'id']);
    }

    /**
     * Gets query for [[UserPermissions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserPermissions()
    {
        return $this->hasMany(UserPermission::className(), ['user_id' => 'id']);
    }

    /**
     * Gets query for [[VocationalTrades]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVocationalTrades()
    {
        return $this->hasMany(VocationalTrade::className(), ['created_by' => 'id']);
    }
}
