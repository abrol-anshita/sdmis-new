<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student".
 *
 * @property int $id
 * @property string|null $guid
 * @property int|null $admission_type
 * @property string|null $reference_no
 * @property int|null $academic_year_code
 * @property int $stream_code
 * @property int|null $block_code
 * @property int $course_code
 * @property int|null $trade_id
 * @property int|null $regional_code
 * @property int|null $study_center_id
 * @property string|null $identity_type
 * @property string|null $identity_no
 * @property string|null $abc_apar_id
 * @property int $existing_learner
 * @property string|null $auth_key
 * @property string|null $api_auth_token
 * @property string|null $password_hash
 * @property string|null $old_password1
 * @property string|null $old_password2
 * @property string|null $old_password3
 * @property string|null $password_reset_token
 * @property string|null $enrollment_no
 * @property string $name
 * @property string $father_name
 * @property string $mother_name
 * @property string $date_of_birth
 * @property string $gender
 * @property string|null $aadhaar_number
 * @property string|null $email
 * @property string $mobile_no
 * @property int|null $medium_code
 * @property int $same_as_permanent_address
 * @property int|null $social_class_id
 * @property int|null $is_exserviceman
 * @property int|null $disability_id
 * @property int|null $disadvantage_group_id
 * @property int|null $orphan_id
 * @property string|null $guardian_name
 * @property int|null $mother_tongue_id
 * @property int|null $nationality_id
 * @property int|null $religion_id
 * @property int|null $previous_qualification_id
 * @property int|null $part_admission
 * @property int|null $father_educational_qualification_id
 * @property int|null $mother_educational_qualification_id
 * @property int|null $residence_place_id
 * @property int|null $geographical_area_id
 * @property int|null $employment_id
 * @property int|null $extra_curricular_id
 * @property int|null $annual_family_income_id
 * @property int|null $economically_backward_class_id
 * @property int $persuing_pilot_licence
 * @property string|null $application_for
 * @property int $is_toc
 * @property int|null $marksheet_received
 * @property int|null $previous_qualification_status
 * @property int|null $previous_board
 * @property string|null $previous_year_of_passing
 * @property string|null $previous_roll_number
 * @property int|null $x_passing_year
 * @property int|null $x_passing_month
 * @property string|null $x_roll_number
 * @property int|null $x_board
 * @property int|null $is_enrolled_in_science
 * @property int|null $is_email_verified
 * @property int|null $is_mobile_verified
 * @property int|null $exam_center
 * @property int|null $exam_center_country
 * @property int|null $exam_center_state
 * @property int|null $exam_center_district
 * @property int|null $study_center_country
 * @property int|null $study_center_state
 * @property int|null $study_center_district
 * @property int $is_books_sent
 * @property int|null $is_books_received
 * @property string|null $books_received_response_date
 * @property string|null $publisher_download_date
 * @property string|null $publishers_comments
 * @property string|null $dispatch_date
 * @property string|null $book_status
 * @property string|null $post_office
 * @property string|null $tracking_no
 * @property int|null $form_step
 * @property int|null $application_status
 * @property int|null $pay_status
 * @property int|null $vos_pay_status
 * @property int $is_ai_register
 * @property string|null $registration_date
 * @property int $is_nepia
 * @property int|null $command_id
 * @property int $is_army_ward
 * @property string|null $nearest_post_office
 * @property int $is_active
 * @property int $is_deleted
 * @property int $is_ftl
 * @property int|null $is_api
 * @property int|null $is_processed
 * @property int|null $beanstalk_job_id
 * @property string|null $otp_token
 * @property int|null $is_appear
 * @property int|null $is_result
 * @property int|null $modified_by
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $created_on
 * @property int $is_nta
 * @property string|null $nta_application_no
 * @property string|null $other_docname
 * @property string|null $device_type
 * @property string|null $ip_address
 * @property string $master_name
 * @property int|null $is_self_certificate
 * @property int|null $is_jail
 * @property int|null $is_exam_fee
 * @property int|null $is_toc_fee_due
 * @property int $is_special_category
 * @property int|null $parent_child_id
 * @property string|null $alternate_email
 * @property int|null $alternate_mobile
 * @property string|null $bleap_email
 * @property int|null $failed_attempt
 * @property int|null $failed_timestamp
 * @property int|null $pcp_centre_id
 * @property int|null $approved_by
 * @property int|null $verified_by
 * @property string|null $theory_centre_code
 * @property string|null $practical_centre_code
 *
 * @property AcademicYear $academicYearCode
 * @property ListType $annualFamilyIncome
 * @property ApiLog[] $apiLogs
 * @property User $approvedBy
 * @property BeanstalkJob $beanstalkJob
 * @property BleapStudentLog[] $bleapStudentLogs
 * @property Block $blockCode
 * @property BulkTransactionDetail[] $bulkTransactionDetails
 * @property Student[] $children
 * @property Course $courseCode
 * @property CscRefundTransaction[] $cscRefundTransactions
 * @property ListType $disability
 * @property ListType $disadvantageGroup
 * @property ListType $economicallyBackwardClass
 * @property ListType $employment
 * @property District $examCenterDistrict
 * @property State $examCenterState
 * @property ExamOnDemand[] $examOnDemands
 * @property ListType $extraCurricular
 * @property ListType $fatherEducationalQualification
 * @property ListType $geographicalArea
 * @property LogAwdStudentSubject[] $logAwdStudentSubjects
 * @property LogStudentApi[] $logStudentApis
 * @property LogStudentProfile[] $logStudentProfiles
 * @property LogSubjectExpertAssignment[] $logSubjectExpertAssignments
 * @property LogUnmask[] $logUnmasks
 * @property LogUserActivity[] $logUserActivities
 * @property Medium $mediumCode
 * @property ListType $motherEducationalQualification
 * @property ListType $motherTongue
 * @property ListType $nationality
 * @property Notification[] $notifications
 * @property Notification[] $notifications0
 * @property ListType $orphan
 * @property Student $parentChild
 * @property Student[] $parents
 * @property PcpBatchStudent[] $pcpBatchStudents
 * @property PcpBatch[] $pcpBatches
 * @property StudyCenter $pcpCentre
 * @property Board $previousBoard
 * @property ListType $previousQualification
 * @property Regional $regionalCode
 * @property ListType $religion
 * @property ListType $residencePlace
 * @property ListType $socialClass
 * @property Stream $streamCode
 * @property StudentActivity[] $studentActivities
 * @property StudentAddress[] $studentAddresses
 * @property StudentBookTrack[] $studentBookTracks
 * @property StudentConnection[] $studentConnections
 * @property StudentConsent[] $studentConsents
 * @property StudentDocumentArchive[] $studentDocumentArchives
 * @property StudentDocument[] $studentDocuments
 * @property StudentEdmingle[] $studentEdmingles
 * @property StudentEservice[] $studentEservices
 * @property StudentEservice[] $studentEservices0
 * @property StudentEservice[] $studentEservices1
 * @property StudentExamOndemand[] $studentExamOndemands
 * @property StudentExamSubjectApril20[] $studentExamSubjectApril20s
 * @property StudentExamSubjectArchieve[] $studentExamSubjectArchieves
 * @property StudentExamSubject[] $studentExamSubjects
 * @property StudentFee[] $studentFees
 * @property StudentFreeExamSubject[] $studentFreeExamSubjects
 * @property StudentParentChild[] $studentParentChildren
 * @property StudentParentChild[] $studentParentChildren0
 * @property StudentParentChild[] $studentParentChildren1
 * @property StudentPreviousSubject[] $studentPreviousSubjects
 * @property StudentProfile[] $studentProfiles
 * @property StudentRecheckSubject[] $studentRecheckSubjects
 * @property StudentResultCorrection[] $studentResultCorrections
 * @property StudentResultCorrection[] $studentResultCorrections0
 * @property StudentResult[] $studentResults
 * @property StudentStudyCenter[] $studentStudyCenters
 * @property StudentSubjectRecheck[] $studentSubjectRechecks
 * @property StudentSubjectTmaLog[] $studentSubjectTmaLogs
 * @property StudentSubject[] $studentSubjects
 * @property StudentVideo[] $studentVideos
 * @property StudentWriter[] $studentWriters
 * @property Student[] $students
 * @property Student[] $students0
 * @property Student[] $students1
 * @property StudyCenter $studyCenter
 * @property Country $studyCenterCountry
 * @property District $studyCenterDistrict
 * @property State $studyCenterState
 * @property Subject[] $subjectCodes
 * @property Subject[] $subjectCodes0
 * @property Trade $trade
 * @property User $verifiedBy
 * @property Board $xBoard
 */
class Student extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['admission_type', 'academic_year_code', 'stream_code', 'block_code', 'course_code', 'trade_id', 'regional_code', 'study_center_id', 'existing_learner', 'medium_code', 'same_as_permanent_address', 'social_class_id', 'is_exserviceman', 'disability_id', 'disadvantage_group_id', 'orphan_id', 'mother_tongue_id', 'nationality_id', 'religion_id', 'previous_qualification_id', 'part_admission', 'father_educational_qualification_id', 'mother_educational_qualification_id', 'residence_place_id', 'geographical_area_id', 'employment_id', 'extra_curricular_id', 'annual_family_income_id', 'economically_backward_class_id', 'persuing_pilot_licence', 'is_toc', 'marksheet_received', 'previous_qualification_status', 'previous_board', 'x_passing_year', 'x_passing_month', 'x_board', 'is_enrolled_in_science', 'is_email_verified', 'is_mobile_verified', 'exam_center', 'exam_center_country', 'exam_center_state', 'exam_center_district', 'study_center_country', 'study_center_state', 'study_center_district', 'is_books_sent', 'is_books_received', 'form_step', 'application_status', 'pay_status', 'vos_pay_status', 'is_ai_register', 'is_nepia', 'command_id', 'is_army_ward', 'is_active', 'is_deleted', 'is_ftl', 'is_api', 'is_processed', 'beanstalk_job_id', 'is_appear', 'is_result', 'modified_by', 'created_by', 'modified_on', 'created_on', 'is_nta', 'is_self_certificate', 'is_jail', 'is_exam_fee', 'is_toc_fee_due', 'is_special_category', 'parent_child_id', 'alternate_mobile', 'failed_attempt', 'failed_timestamp', 'pcp_centre_id', 'approved_by', 'verified_by'], 'integer'],
            [['stream_code', 'course_code', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'mobile_no', 'master_name'], 'required'],
            [['date_of_birth', 'books_received_response_date', 'publisher_download_date', 'registration_date'], 'safe'],
            [['gender', 'publishers_comments'], 'string'],
            [['guid'], 'string', 'max' => 40],
            [['reference_no', 'nta_application_no'], 'string', 'max' => 12],
            [['identity_type', 'identity_no', 'enrollment_no', 'dispatch_date'], 'string', 'max' => 50],
            [['abc_apar_id', 'aadhaar_number', 'previous_roll_number', 'x_roll_number', 'device_type'], 'string', 'max' => 20],
            [['auth_key'], 'string', 'max' => 32],
            [['api_auth_token', 'password_hash', 'old_password1', 'old_password2', 'old_password3', 'password_reset_token', 'name', 'father_name', 'mother_name', 'email', 'guardian_name', 'other_docname', 'alternate_email', 'bleap_email'], 'string', 'max' => 255],
            [['mobile_no'], 'string', 'max' => 10],
            [['application_for', 'previous_year_of_passing', 'book_status', 'post_office', 'tracking_no'], 'string', 'max' => 100],
            [['nearest_post_office'], 'string', 'max' => 700],
            [['otp_token'], 'string', 'max' => 43],
            [['ip_address'], 'string', 'max' => 15],
            [['master_name'], 'string', 'max' => 500],
            [['theory_centre_code', 'practical_centre_code'], 'string', 'max' => 6],
            [['course_code', 'master_name', 'is_deleted'], 'unique', 'targetAttribute' => ['course_code', 'master_name', 'is_deleted']],
            [['reference_no'], 'unique'],
            [['enrollment_no'], 'unique'],
            [['guid'], 'unique'],
            [['email'], 'unique'],
            [['residence_place_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['residence_place_id' => 'id']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['annual_family_income_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['annual_family_income_id' => 'id']],
            [['approved_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['approved_by' => 'id']],
            [['beanstalk_job_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::className(), 'targetAttribute' => ['beanstalk_job_id' => 'id']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['disability_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['disability_id' => 'id']],
            [['disadvantage_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['disadvantage_group_id' => 'id']],
            [['economically_backward_class_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['economically_backward_class_id' => 'id']],
            [['exam_center_district'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['exam_center_district' => 'code']],
            [['exam_center_state'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['exam_center_state' => 'code']],
            [['extra_curricular_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['extra_curricular_id' => 'id']],
            [['father_educational_qualification_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['father_educational_qualification_id' => 'id']],
            [['geographical_area_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['geographical_area_id' => 'id']],
            [['medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::className(), 'targetAttribute' => ['medium_code' => 'code']],
            [['mother_educational_qualification_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['mother_educational_qualification_id' => 'id']],
            [['mother_tongue_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['mother_tongue_id' => 'id']],
            [['nationality_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['nationality_id' => 'id']],
            [['orphan_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['orphan_id' => 'id']],
            [['parent_child_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['parent_child_id' => 'id']],
            [['pcp_centre_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['pcp_centre_id' => 'id']],
            [['previous_board'], 'exist', 'skipOnError' => true, 'targetClass' => Board::className(), 'targetAttribute' => ['previous_board' => 'code']],
            [['previous_qualification_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['previous_qualification_id' => 'id']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_code' => 'code']],
            [['religion_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['religion_id' => 'id']],
            [['social_class_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['social_class_id' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
            [['study_center_country'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['study_center_country' => 'code']],
            [['study_center_district'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['study_center_district' => 'code']],
            [['study_center_state'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['study_center_state' => 'code']],
            [['trade_id'], 'exist', 'skipOnError' => true, 'targetClass' => Trade::className(), 'targetAttribute' => ['trade_id' => 'id']],
            [['verified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['verified_by' => 'id']],
            [['x_board'], 'exist', 'skipOnError' => true, 'targetClass' => Board::className(), 'targetAttribute' => ['x_board' => 'code']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
            [['employment_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['employment_id' => 'id']],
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
            'admission_type' => 'Admission Type',
            'reference_no' => 'Reference No',
            'academic_year_code' => 'Academic Year Code',
            'stream_code' => 'Stream Code',
            'block_code' => 'Block Code',
            'course_code' => 'Course Code',
            'trade_id' => 'Trade ID',
            'regional_code' => 'Regional Code',
            'study_center_id' => 'Study Center ID',
            'identity_type' => 'Identity Type',
            'identity_no' => 'Identity No',
            'abc_apar_id' => 'Abc Apar ID',
            'existing_learner' => 'Existing Learner',
            'auth_key' => 'Auth Key',
            'api_auth_token' => 'Api Auth Token',
            'password_hash' => 'Password Hash',
            'old_password1' => 'Old Password1',
            'old_password2' => 'Old Password2',
            'old_password3' => 'Old Password3',
            'password_reset_token' => 'Password Reset Token',
            'enrollment_no' => 'Enrollment No',
            'name' => 'Name',
            'father_name' => 'Father Name',
            'mother_name' => 'Mother Name',
            'date_of_birth' => 'Date Of Birth',
            'gender' => 'Gender',
            'aadhaar_number' => 'Aadhaar Number',
            'email' => 'Email',
            'mobile_no' => 'Mobile No',
            'medium_code' => 'Medium Code',
            'same_as_permanent_address' => 'Same As Permanent Address',
            'social_class_id' => 'Social Class ID',
            'is_exserviceman' => 'Is Exserviceman',
            'disability_id' => 'Disability ID',
            'disadvantage_group_id' => 'Disadvantage Group ID',
            'orphan_id' => 'Orphan ID',
            'guardian_name' => 'Guardian Name',
            'mother_tongue_id' => 'Mother Tongue ID',
            'nationality_id' => 'Nationality ID',
            'religion_id' => 'Religion ID',
            'previous_qualification_id' => 'Previous Qualification ID',
            'part_admission' => 'Part Admission',
            'father_educational_qualification_id' => 'Father Educational Qualification ID',
            'mother_educational_qualification_id' => 'Mother Educational Qualification ID',
            'residence_place_id' => 'Residence Place ID',
            'geographical_area_id' => 'Geographical Area ID',
            'employment_id' => 'Employment ID',
            'extra_curricular_id' => 'Extra Curricular ID',
            'annual_family_income_id' => 'Annual Family Income ID',
            'economically_backward_class_id' => 'Economically Backward Class ID',
            'persuing_pilot_licence' => 'Persuing Pilot Licence',
            'application_for' => 'Application For',
            'is_toc' => 'Is Toc',
            'marksheet_received' => 'Marksheet Received',
            'previous_qualification_status' => 'Previous Qualification Status',
            'previous_board' => 'Previous Board',
            'previous_year_of_passing' => 'Previous Year Of Passing',
            'previous_roll_number' => 'Previous Roll Number',
            'x_passing_year' => 'X Passing Year',
            'x_passing_month' => 'X Passing Month',
            'x_roll_number' => 'X Roll Number',
            'x_board' => 'X Board',
            'is_enrolled_in_science' => 'Is Enrolled In Science',
            'is_email_verified' => 'Is Email Verified',
            'is_mobile_verified' => 'Is Mobile Verified',
            'exam_center' => 'Exam Center',
            'exam_center_country' => 'Exam Center Country',
            'exam_center_state' => 'Exam Center State',
            'exam_center_district' => 'Exam Center District',
            'study_center_country' => 'Study Center Country',
            'study_center_state' => 'Study Center State',
            'study_center_district' => 'Study Center District',
            'is_books_sent' => 'Is Books Sent',
            'is_books_received' => 'Is Books Received',
            'books_received_response_date' => 'Books Received Response Date',
            'publisher_download_date' => 'Publisher Download Date',
            'publishers_comments' => 'Publishers Comments',
            'dispatch_date' => 'Dispatch Date',
            'book_status' => 'Book Status',
            'post_office' => 'Post Office',
            'tracking_no' => 'Tracking No',
            'form_step' => 'Form Step',
            'application_status' => 'Application Status',
            'pay_status' => 'Pay Status',
            'vos_pay_status' => 'Vos Pay Status',
            'is_ai_register' => 'Is Ai Register',
            'registration_date' => 'Registration Date',
            'is_nepia' => 'Is Nepia',
            'command_id' => 'Command ID',
            'is_army_ward' => 'Is Army Ward',
            'nearest_post_office' => 'Nearest Post Office',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'is_ftl' => 'Is Ftl',
            'is_api' => 'Is Api',
            'is_processed' => 'Is Processed',
            'beanstalk_job_id' => 'Beanstalk Job ID',
            'otp_token' => 'Otp Token',
            'is_appear' => 'Is Appear',
            'is_result' => 'Is Result',
            'modified_by' => 'Modified By',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
            'is_nta' => 'Is Nta',
            'nta_application_no' => 'Nta Application No',
            'other_docname' => 'Other Docname',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'master_name' => 'Master Name',
            'is_self_certificate' => 'Is Self Certificate',
            'is_jail' => 'Is Jail',
            'is_exam_fee' => 'Is Exam Fee',
            'is_toc_fee_due' => 'Is Toc Fee Due',
            'is_special_category' => 'Is Special Category',
            'parent_child_id' => 'Parent Child ID',
            'alternate_email' => 'Alternate Email',
            'alternate_mobile' => 'Alternate Mobile',
            'bleap_email' => 'Bleap Email',
            'failed_attempt' => 'Failed Attempt',
            'failed_timestamp' => 'Failed Timestamp',
            'pcp_centre_id' => 'Pcp Centre ID',
            'approved_by' => 'Approved By',
            'verified_by' => 'Verified By',
            'theory_centre_code' => 'Theory Centre Code',
            'practical_centre_code' => 'Practical Centre Code',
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
     * Gets query for [[AnnualFamilyIncome]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAnnualFamilyIncome()
    {
        return $this->hasOne(ListType::className(), ['id' => 'annual_family_income_id']);
    }

    /**
     * Gets query for [[ApiLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApiLogs()
    {
        return $this->hasMany(ApiLog::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[ApprovedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApprovedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'approved_by']);
    }

    /**
     * Gets query for [[BeanstalkJob]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBeanstalkJob()
    {
        return $this->hasOne(BeanstalkJob::className(), ['id' => 'beanstalk_job_id']);
    }

    /**
     * Gets query for [[BleapStudentLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBleapStudentLogs()
    {
        return $this->hasMany(BleapStudentLog::className(), ['student_id' => 'id']);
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
     * Gets query for [[BulkTransactionDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[Children]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChildren()
    {
        return $this->hasMany(Student::className(), ['id' => 'child_id'])->viaTable('student_parent_child', ['student_id' => 'id']);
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
     * Gets query for [[CscRefundTransactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCscRefundTransactions()
    {
        return $this->hasMany(CscRefundTransaction::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[Disability]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisability()
    {
        return $this->hasOne(ListType::className(), ['id' => 'disability_id']);
    }

    /**
     * Gets query for [[DisadvantageGroup]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisadvantageGroup()
    {
        return $this->hasOne(ListType::className(), ['id' => 'disadvantage_group_id']);
    }

    /**
     * Gets query for [[EconomicallyBackwardClass]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEconomicallyBackwardClass()
    {
        return $this->hasOne(ListType::className(), ['id' => 'economically_backward_class_id']);
    }

    /**
     * Gets query for [[Employment]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployment()
    {
        return $this->hasOne(ListType::className(), ['id' => 'employment_id']);
    }

    /**
     * Gets query for [[ExamCenterDistrict]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterDistrict()
    {
        return $this->hasOne(District::className(), ['code' => 'exam_center_district']);
    }

    /**
     * Gets query for [[ExamCenterState]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterState()
    {
        return $this->hasOne(State::className(), ['code' => 'exam_center_state']);
    }

    /**
     * Gets query for [[ExamOnDemands]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[ExtraCurricular]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExtraCurricular()
    {
        return $this->hasOne(ListType::className(), ['id' => 'extra_curricular_id']);
    }

    /**
     * Gets query for [[FatherEducationalQualification]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFatherEducationalQualification()
    {
        return $this->hasOne(ListType::className(), ['id' => 'father_educational_qualification_id']);
    }

    /**
     * Gets query for [[GeographicalArea]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGeographicalArea()
    {
        return $this->hasOne(ListType::className(), ['id' => 'geographical_area_id']);
    }

    /**
     * Gets query for [[LogAwdStudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogAwdStudentSubjects()
    {
        return $this->hasMany(LogAwdStudentSubject::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogStudentApis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogStudentApis()
    {
        return $this->hasMany(LogStudentApi::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogStudentProfiles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogStudentProfiles()
    {
        return $this->hasMany(LogStudentProfile::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogSubjectExpertAssignments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogSubjectExpertAssignments()
    {
        return $this->hasMany(LogSubjectExpertAssignment::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogUnmasks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogUnmasks()
    {
        return $this->hasMany(LogUnmask::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogUserActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogUserActivities()
    {
        return $this->hasMany(LogUserActivity::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[MediumCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMediumCode()
    {
        return $this->hasOne(Medium::className(), ['code' => 'medium_code']);
    }

    /**
     * Gets query for [[MotherEducationalQualification]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMotherEducationalQualification()
    {
        return $this->hasOne(ListType::className(), ['id' => 'mother_educational_qualification_id']);
    }

    /**
     * Gets query for [[MotherTongue]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMotherTongue()
    {
        return $this->hasOne(ListType::className(), ['id' => 'mother_tongue_id']);
    }

    /**
     * Gets query for [[Nationality]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNationality()
    {
        return $this->hasOne(ListType::className(), ['id' => 'nationality_id']);
    }

    /**
     * Gets query for [[Notifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notification::className(), ['student_created_by' => 'id']);
    }

    /**
     * Gets query for [[Notifications0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications0()
    {
        return $this->hasMany(Notification::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[Orphan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrphan()
    {
        return $this->hasOne(ListType::className(), ['id' => 'orphan_id']);
    }

    /**
     * Gets query for [[ParentChild]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParentChild()
    {
        return $this->hasOne(Student::className(), ['id' => 'parent_child_id']);
    }

    /**
     * Gets query for [[Parents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParents()
    {
        return $this->hasMany(Student::className(), ['id' => 'parent_id'])->viaTable('student_parent_child', ['student_id' => 'id']);
    }

    /**
     * Gets query for [[PcpBatchStudents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatchStudents()
    {
        return $this->hasMany(PcpBatchStudent::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[PcpBatches]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::className(), ['id' => 'pcp_batch_id'])->viaTable('pcp_batch_student', ['student_id' => 'id']);
    }

    /**
     * Gets query for [[PcpCentre]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpCentre()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'pcp_centre_id']);
    }

    /**
     * Gets query for [[PreviousBoard]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPreviousBoard()
    {
        return $this->hasOne(Board::className(), ['code' => 'previous_board']);
    }

    /**
     * Gets query for [[PreviousQualification]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPreviousQualification()
    {
        return $this->hasOne(ListType::className(), ['id' => 'previous_qualification_id']);
    }

    /**
     * Gets query for [[RegionalCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_code']);
    }

    /**
     * Gets query for [[Religion]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReligion()
    {
        return $this->hasOne(ListType::className(), ['id' => 'religion_id']);
    }

    /**
     * Gets query for [[ResidencePlace]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResidencePlace()
    {
        return $this->hasOne(ListType::className(), ['id' => 'residence_place_id']);
    }

    /**
     * Gets query for [[SocialClass]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSocialClass()
    {
        return $this->hasOne(ListType::className(), ['id' => 'social_class_id']);
    }

    /**
     * Gets query for [[StreamCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }

    /**
     * Gets query for [[StudentActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentActivities()
    {
        return $this->hasMany(StudentActivity::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentAddresses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentAddresses()
    {
        return $this->hasMany(StudentAddress::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentBookTracks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentBookTracks()
    {
        return $this->hasMany(StudentBookTrack::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentConnections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentConnections()
    {
        return $this->hasMany(StudentConnection::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentConsents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentConsents()
    {
        return $this->hasMany(StudentConsent::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentDocumentArchives]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocumentArchives()
    {
        return $this->hasMany(StudentDocumentArchive::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocuments()
    {
        return $this->hasMany(StudentDocument::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentEdmingles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEdmingles()
    {
        return $this->hasMany(StudentEdmingle::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentEservices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices()
    {
        return $this->hasMany(StudentEservice::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudentEservices0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices0()
    {
        return $this->hasMany(StudentEservice::className(), ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentEservices1]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices1()
    {
        return $this->hasMany(StudentEservice::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentExamOndemands]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamOndemands()
    {
        return $this->hasMany(StudentExamOndemand::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentExamSubjectApril20s]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjectApril20s()
    {
        return $this->hasMany(StudentExamSubjectApril20::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentExamSubjectArchieves]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjectArchieves()
    {
        return $this->hasMany(StudentExamSubjectArchieve::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentExamSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjects()
    {
        return $this->hasMany(StudentExamSubject::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentFees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasMany(StudentFee::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentFreeExamSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFreeExamSubjects()
    {
        return $this->hasMany(StudentFreeExamSubject::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentParentChildren]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentParentChildren()
    {
        return $this->hasMany(StudentParentChild::className(), ['child_id' => 'id']);
    }

    /**
     * Gets query for [[StudentParentChildren0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentParentChildren0()
    {
        return $this->hasMany(StudentParentChild::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentParentChildren1]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentParentChildren1()
    {
        return $this->hasMany(StudentParentChild::className(), ['parent_id' => 'id']);
    }

    /**
     * Gets query for [[StudentPreviousSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentPreviousSubjects()
    {
        return $this->hasMany(StudentPreviousSubject::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentProfiles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentProfiles()
    {
        return $this->hasMany(StudentProfile::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentRecheckSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrections()
    {
        return $this->hasMany(StudentResultCorrection::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudentResultCorrections0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrections0()
    {
        return $this->hasMany(StudentResultCorrection::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentResults]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResults()
    {
        return $this->hasMany(StudentResult::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentStudyCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentStudyCenters()
    {
        return $this->hasMany(StudentStudyCenter::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentSubjectRechecks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectRechecks()
    {
        return $this->hasMany(StudentSubjectRecheck::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectTmaLogs()
    {
        return $this->hasMany(StudentSubjectTmaLog::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjects()
    {
        return $this->hasMany(StudentSubject::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentVideos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentVideos()
    {
        return $this->hasMany(StudentVideo::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentWriters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentWriters()
    {
        return $this->hasMany(StudentWriter::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[Students]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['parent_child_id' => 'id']);
    }

    /**
     * Gets query for [[Students0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::className(), ['id' => 'student_id'])->viaTable('student_parent_child', ['child_id' => 'id']);
    }

    /**
     * Gets query for [[Students1]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents1()
    {
        return $this->hasMany(Student::className(), ['id' => 'student_id'])->viaTable('student_parent_child', ['parent_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }

    /**
     * Gets query for [[StudyCenterCountry]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCountry()
    {
        return $this->hasOne(Country::className(), ['code' => 'study_center_country']);
    }

    /**
     * Gets query for [[StudyCenterDistrict]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterDistrict()
    {
        return $this->hasOne(District::className(), ['code' => 'study_center_district']);
    }

    /**
     * Gets query for [[StudyCenterState]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterState()
    {
        return $this->hasOne(State::className(), ['code' => 'study_center_state']);
    }

    /**
     * Gets query for [[SubjectCodes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('student_previous_subject', ['student_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectCodes0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes0()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('student_subject', ['student_id' => 'id']);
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
     * Gets query for [[VerifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVerifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'verified_by']);
    }

    /**
     * Gets query for [[XBoard]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getXBoard()
    {
        return $this->hasOne(Board::className(), ['code' => 'x_board']);
    }
}
