<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student".
 *
 * @property int $id
 * @property string $guid
 * @property int $admission_type
 * @property string $reference_no
 * @property int $academic_year_code
 * @property int $stream_code
 * @property int $block_code
 * @property int $course_code
 * @property int $trade_id
 * @property int $regional_code
 * @property int $study_center_id
 * @property string $identity_type
 * @property string $identity_no
 * @property int $existing_learner
 * @property string $auth_key
 * @property string $api_auth_token
 * @property string $password_hash
 * @property string $old_password1
 * @property string $old_password2
 * @property string $old_password3
 * @property string $password_reset_token
 * @property string $enrollment_no
 * @property string $name
 * @property string $father_name
 * @property string $mother_name
 * @property string $date_of_birth
 * @property string $gender
 * @property string $aadhaar_number
 * @property string $email
 * @property string $mobile_no
 * @property string $house_number
 * @property string $street
 * @property string $village
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property int $medium_code
 * @property string $std_code
 * @property string $telephone
 * @property string $pincode
 * @property string $cros_house_number
 * @property string $cros_street
 * @property string $cros_village
 * @property int $cros_country_code
 * @property int $cros_state_code
 * @property int $cros_district_code
 * @property string $cros_std_code
 * @property string $cros_telephone
 * @property int $cros_pincode
 * @property int $same_as_permanent_address
 * @property int $social_class_id
 * @property int $is_exserviceman
 * @property int $disability_id
 * @property int $disadvantage_group_id
 * @property int $orphan_id
 * @property string $guardian_name
 * @property int $mother_tongue_id
 * @property int $nationality_id
 * @property int $religion_id
 * @property int $previous_qualification_id
 * @property int $part_admission
 * @property int $father_educational_qualification_id
 * @property int $mother_educational_qualification_id
 * @property int $residence_place_id
 * @property int $geographical_area_id
 * @property int $employment_id
 * @property int $extra_curricular_id
 * @property int $annual_family_income_id
 * @property int $economically_backward_class_id
 * @property int $persuing_pilot_licence
 * @property string $application_for
 * @property int $is_toc
 * @property int $marksheet_received
 * @property int $previous_qualification_status
 * @property int $previous_board
 * @property string $previous_year_of_passing
 * @property string $previous_roll_number
 * @property int $x_passing_year
 * @property int $x_passing_month
 * @property string $x_roll_number
 * @property int $x_board
 * @property int $is_enrolled_in_science
 * @property int $is_email_verified
 * @property int $is_mobile_verified
 * @property int $exam_center
 * @property int $exam_center_country
 * @property int $exam_center_state
 * @property int $exam_center_district
 * @property int $study_center_country
 * @property int $study_center_state
 * @property int $study_center_district
 * @property int $is_books_sent
 * @property string $publisher_download_date
 * @property string $publishers_comments
 * @property string $dispatch_date
 * @property string $book_status
 * @property string $post_office
 * @property string $tracking_no
 * @property int $form_step
 * @property int $transaction_id
 * @property int $application_status
 * @property int $pay_status
 * @property string $registration_date
 * @property int $is_nepia
 * @property int $command_id
 * @property int $is_army_ward
 * @property int $is_active
 * @property int $is_deleted
 * @property int $is_ftl
 * @property int $is_processed
 * @property int $beanstalk_job_id
 * @property string $otp_token
 * @property int $is_result
 * @property int $verified_by
 * @property int $rejected_by
 * @property int $approved_by
 * @property int $verified_on
 * @property int $rejected_on
 * @property int $approved_on
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 * @property int $is_nta
 * @property string $nta_application_no
 * @property string $other_docname
 * @property string $device_type
 * @property string $ip_address
 * @property int $test_district
 * @property string $test_enrollment_no
 * @property int $district
 * @property string $master_name
 * @property int $is_self_certificate
 * @property int $is_jail
 * @property int $is_exam_fee
 * @property int $is_toc_fee_due
 * @property int $is_special_category
 * @property int $parent_child_id
 * @property string $alternate_email
 * @property string $alternate_mobile
 * @property int $failed_attempt
 * @property int $failed_timestamp
 *
 * @property CscRefundTransaction[] $cscRefundTransactions
 * @property ExamOnDemand[] $examOnDemands
 * @property LogUserActivity[] $logUserActivities
 * @property Notification[] $notifications
 * @property Notification[] $notifications0
 * @property PcpBatchStudent[] $pcpBatchStudents
 * @property PcpBatch[] $pcpBatches
 * @property ListType $residencePlace
 * @property AcademicYear $academicYearCode
 * @property ListType $annualFamilyIncome
 * @property User $approvedBy
 * @property BeanstalkJob $beanstalkJob
 * @property Block $blockCode
 * @property Country $countryCode
 * @property Course $courseCode
 * @property Country $crosCountryCode
 * @property District $crosDistrictCode
 * @property State $crosStateCode
 * @property ListType $disability
 * @property ListType $disadvantageGroup
 * @property District $districtCode
 * @property ListType $economicallyBackwardClass
 * @property Country $examCenterCountry
 * @property District $examCenterDistrict
 * @property State $examCenterState
 * @property ListType $extraCurricular
 * @property ListType $fatherEducationalQualification
 * @property ListType $geographicalArea
 * @property Medium $mediumCode
 * @property ListType $motherEducationalQualification
 * @property ListType $motherTongue
 * @property ListType $nationality
 * @property ListType $orphan
 * @property Student $parentChild
 * @property Student[] $students
 * @property Board $previousBoard
 * @property ListType $previousQualification
 * @property Regional $regionalCode
 * @property User $rejectedBy
 * @property ListType $religion
 * @property ListType $socialClass
 * @property State $stateCode
 * @property Stream $streamCode
 * @property Country $studyCenterCountry
 * @property District $studyCenterDistrict
 * @property State $studyCenterState
 * @property Trade $trade
 * @property User $verifiedBy
 * @property Board $xBoard
 * @property StudyCenter $studyCenter
 * @property ListType $employment
 * @property StudentActivity[] $studentActivities
 * @property StudentAddress[] $studentAddresses
 * @property StudentBookTrack[] $studentBookTracks
 * @property StudentConnection[] $studentConnections
 * @property StudentDocument[] $studentDocuments
 * @property StudentDocumentArchive[] $studentDocumentArchives
 * @property StudentEservice[] $studentEservices
 * @property StudentEservice[] $studentEservices0
 * @property StudentEservice[] $studentEservices1
 * @property StudentExamOndemand[] $studentExamOndemands
 * @property StudentExamSubject[] $studentExamSubjects
 * @property Subject[] $subjectCodes
 * @property StudentFee[] $studentFees
 * @property StudentPreviousSubject[] $studentPreviousSubjects
 * @property Subject[] $subjectCodes0
 * @property StudentRecheckSubject[] $studentRecheckSubjects
 * @property StudentStudyCenter[] $studentStudyCenters
 * @property StudentSubject[] $studentSubjects
 * @property Subject[] $subjectCodes1
 * @property StudentSubjectTmaLog[] $studentSubjectTmaLogs
 * @property StudentWriter[] $studentWriters
 * @property Transaction[] $transactions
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
            [['admission_type', 'academic_year_code', 'stream_code', 'block_code', 'course_code', 'trade_id', 'regional_code', 'study_center_id', 'existing_learner', 'country_code', 'state_code', 'district_code', 'medium_code', 'cros_country_code', 'cros_state_code', 'cros_district_code', 'cros_pincode', 'same_as_permanent_address', 'social_class_id', 'is_exserviceman', 'disability_id', 'disadvantage_group_id', 'orphan_id', 'mother_tongue_id', 'nationality_id', 'religion_id', 'previous_qualification_id', 'part_admission', 'father_educational_qualification_id', 'mother_educational_qualification_id', 'residence_place_id', 'geographical_area_id', 'employment_id', 'extra_curricular_id', 'annual_family_income_id', 'economically_backward_class_id', 'persuing_pilot_licence', 'is_toc', 'marksheet_received', 'previous_qualification_status', 'previous_board', 'x_passing_year', 'x_passing_month', 'x_board', 'is_enrolled_in_science', 'is_email_verified', 'is_mobile_verified', 'exam_center', 'exam_center_country', 'exam_center_state', 'exam_center_district', 'study_center_country', 'study_center_state', 'study_center_district', 'is_books_sent', 'form_step', 'transaction_id', 'application_status', 'pay_status', 'is_nepia', 'command_id', 'is_army_ward', 'is_active', 'is_deleted', 'is_ftl', 'is_processed', 'beanstalk_job_id', 'is_result', 'verified_by', 'rejected_by', 'approved_by', 'verified_on', 'rejected_on', 'approved_on', 'modified_by', 'created_by', 'modified_on', 'created_on', 'is_nta', 'test_district', 'district', 'is_self_certificate', 'is_jail', 'is_exam_fee', 'is_toc_fee_due', 'is_special_category', 'parent_child_id', 'alternate_mobile', 'failed_attempt', 'failed_timestamp'], 'integer'],
            [['stream_code', 'course_code', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'mobile_no', 'master_name'], 'required'],
            [['date_of_birth', 'publisher_download_date', 'registration_date'], 'safe'],
            [['gender', 'publishers_comments'], 'string'],
            [['guid'], 'string', 'max' => 40],
            [['reference_no', 'nta_application_no', 'test_enrollment_no'], 'string', 'max' => 12],
            [['identity_type', 'identity_no', 'enrollment_no', 'dispatch_date'], 'string', 'max' => 50],
            [['auth_key'], 'string', 'max' => 32],
            [['api_auth_token', 'password_hash', 'old_password1', 'old_password2', 'old_password3', 'password_reset_token', 'name', 'father_name', 'mother_name', 'email', 'house_number', 'street', 'village', 'pincode', 'cros_house_number', 'cros_street', 'cros_village', 'guardian_name', 'other_docname', 'alternate_email'], 'string', 'max' => 255],
            [['aadhaar_number', 'previous_roll_number', 'x_roll_number', 'device_type'], 'string', 'max' => 20],
            [['mobile_no'], 'string', 'max' => 10],
            [['std_code', 'telephone', 'cros_std_code', 'cros_telephone'], 'string', 'max' => 11],
            [['application_for', 'previous_year_of_passing', 'book_status', 'post_office', 'tracking_no'], 'string', 'max' => 100],
            [['otp_token'], 'string', 'max' => 43],
            [['ip_address'], 'string', 'max' => 15],
            [['master_name'], 'string', 'max' => 500],
            [['course_code', 'master_name'], 'unique', 'targetAttribute' => ['course_code', 'master_name']],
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
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['cros_country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['cros_country_code' => 'code']],
            [['cros_district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['cros_district_code' => 'code']],
            [['cros_state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['cros_state_code' => 'code']],
            [['disability_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['disability_id' => 'id']],
            [['disadvantage_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['disadvantage_group_id' => 'id']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['economically_backward_class_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['economically_backward_class_id' => 'id']],
            [['exam_center_country'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['exam_center_country' => 'code']],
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
            [['previous_board'], 'exist', 'skipOnError' => true, 'targetClass' => Board::className(), 'targetAttribute' => ['previous_board' => 'code']],
            [['previous_qualification_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['previous_qualification_id' => 'id']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_code' => 'code']],
            [['rejected_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['rejected_by' => 'id']],
            [['religion_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['religion_id' => 'id']],
            [['social_class_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['social_class_id' => 'id']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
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
            'house_number' => 'House Number',
            'street' => 'Street',
            'village' => 'Village',
            'country_code' => 'Country Code',
            'state_code' => 'State Code',
            'district_code' => 'District Code',
            'medium_code' => 'Medium Code',
            'std_code' => 'Std Code',
            'telephone' => 'Telephone',
            'pincode' => 'Pincode',
            'cros_house_number' => 'Cros House Number',
            'cros_street' => 'Cros Street',
            'cros_village' => 'Cros Village',
            'cros_country_code' => 'Cros Country Code',
            'cros_state_code' => 'Cros State Code',
            'cros_district_code' => 'Cros District Code',
            'cros_std_code' => 'Cros Std Code',
            'cros_telephone' => 'Cros Telephone',
            'cros_pincode' => 'Cros Pincode',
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
            'publisher_download_date' => 'Publisher Download Date',
            'publishers_comments' => 'Publishers Comments',
            'dispatch_date' => 'Dispatch Date',
            'book_status' => 'Book Status',
            'post_office' => 'Post Office',
            'tracking_no' => 'Tracking No',
            'form_step' => 'Form Step',
            'transaction_id' => 'Transaction ID',
            'application_status' => 'Application Status',
            'pay_status' => 'Pay Status',
            'registration_date' => 'Registration Date',
            'is_nepia' => 'Is Nepia',
            'command_id' => 'Command ID',
            'is_army_ward' => 'Is Army Ward',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'is_ftl' => 'Is Ftl',
            'is_processed' => 'Is Processed',
            'beanstalk_job_id' => 'Beanstalk Job ID',
            'otp_token' => 'Otp Token',
            'is_result' => 'Is Result',
            'verified_by' => 'Verified By',
            'rejected_by' => 'Rejected By',
            'approved_by' => 'Approved By',
            'verified_on' => 'Verified On',
            'rejected_on' => 'Rejected On',
            'approved_on' => 'Approved On',
            'modified_by' => 'Modified By',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
            'is_nta' => 'Is Nta',
            'nta_application_no' => 'Nta Application No',
            'other_docname' => 'Other Docname',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'test_district' => 'Test District',
            'test_enrollment_no' => 'Test Enrollment No',
            'district' => 'District',
            'master_name' => 'Master Name',
            'is_self_certificate' => 'Is Self Certificate',
            'is_jail' => 'Is Jail',
            'is_exam_fee' => 'Is Exam Fee',
            'is_toc_fee_due' => 'Is Toc Fee Due',
            'is_special_category' => 'Is Special Category',
            'parent_child_id' => 'Parent Child ID',
            'alternate_email' => 'Alternate Email',
            'alternate_mobile' => 'Alternate Mobile',
            'failed_attempt' => 'Failed Attempt',
            'failed_timestamp' => 'Failed Timestamp',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCscRefundTransactions()
    {
        return $this->hasMany(CscRefundTransaction::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLogUserActivities()
    {
        return $this->hasMany(LogUserActivity::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notification::className(), ['student_created_by' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications0()
    {
        return $this->hasMany(Notification::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatchStudents()
    {
        return $this->hasMany(PcpBatchStudent::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::className(), ['id' => 'pcp_batch_id'])->viaTable('pcp_batch_student', ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResidencePlace()
    {
        return $this->hasOne(ListType::className(), ['id' => 'residence_place_id']);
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
    public function getAnnualFamilyIncome()
    {
        return $this->hasOne(ListType::className(), ['id' => 'annual_family_income_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApprovedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'approved_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBeanstalkJob()
    {
        return $this->hasOne(BeanstalkJob::className(), ['id' => 'beanstalk_job_id']);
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
    public function getCountryCode()
    {
        return $this->hasOne(Country::className(), ['code' => 'country_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCrosCountryCode()
    {
        return $this->hasOne(Country::className(), ['code' => 'cros_country_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCrosDistrictCode()
    {
        return $this->hasOne(District::className(), ['code' => 'cros_district_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCrosStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'cros_state_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDisability()
    {
        return $this->hasOne(ListType::className(), ['id' => 'disability_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDisadvantageGroup()
    {
        return $this->hasOne(ListType::className(), ['id' => 'disadvantage_group_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDistrictCode()
    {
        return $this->hasOne(District::className(), ['code' => 'district_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEconomicallyBackwardClass()
    {
        return $this->hasOne(ListType::className(), ['id' => 'economically_backward_class_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCountry()
    {
        return $this->hasOne(Country::className(), ['code' => 'exam_center_country']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterDistrict()
    {
        return $this->hasOne(District::className(), ['code' => 'exam_center_district']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterState()
    {
        return $this->hasOne(State::className(), ['code' => 'exam_center_state']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExtraCurricular()
    {
        return $this->hasOne(ListType::className(), ['id' => 'extra_curricular_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFatherEducationalQualification()
    {
        return $this->hasOne(ListType::className(), ['id' => 'father_educational_qualification_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGeographicalArea()
    {
        return $this->hasOne(ListType::className(), ['id' => 'geographical_area_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMediumCode()
    {
        return $this->hasOne(Medium::className(), ['code' => 'medium_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMotherEducationalQualification()
    {
        return $this->hasOne(ListType::className(), ['id' => 'mother_educational_qualification_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMotherTongue()
    {
        return $this->hasOne(ListType::className(), ['id' => 'mother_tongue_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNationality()
    {
        return $this->hasOne(ListType::className(), ['id' => 'nationality_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrphan()
    {
        return $this->hasOne(ListType::className(), ['id' => 'orphan_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParentChild()
    {
        return $this->hasOne(Student::className(), ['id' => 'parent_child_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['parent_child_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPreviousBoard()
    {
        return $this->hasOne(Board::className(), ['code' => 'previous_board']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPreviousQualification()
    {
        return $this->hasOne(ListType::className(), ['id' => 'previous_qualification_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRejectedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'rejected_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReligion()
    {
        return $this->hasOne(ListType::className(), ['id' => 'religion_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSocialClass()
    {
        return $this->hasOne(ListType::className(), ['id' => 'social_class_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCountry()
    {
        return $this->hasOne(Country::className(), ['code' => 'study_center_country']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterDistrict()
    {
        return $this->hasOne(District::className(), ['code' => 'study_center_district']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterState()
    {
        return $this->hasOne(State::className(), ['code' => 'study_center_state']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTrade()
    {
        return $this->hasOne(Trade::className(), ['id' => 'trade_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVerifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'verified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getXBoard()
    {
        return $this->hasOne(Board::className(), ['code' => 'x_board']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmployment()
    {
        return $this->hasOne(ListType::className(), ['id' => 'employment_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentActivities()
    {
        return $this->hasMany(StudentActivity::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentAddresses()
    {
        return $this->hasMany(StudentAddress::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentBookTracks()
    {
        return $this->hasMany(StudentBookTrack::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentConnections()
    {
        return $this->hasMany(StudentConnection::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocuments()
    {
        return $this->hasMany(StudentDocument::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocumentArchives()
    {
        return $this->hasMany(StudentDocumentArchive::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices()
    {
        return $this->hasMany(StudentEservice::className(), ['created_by' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices0()
    {
        return $this->hasMany(StudentEservice::className(), ['modified_by' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices1()
    {
        return $this->hasMany(StudentEservice::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamOndemands()
    {
        return $this->hasMany(StudentExamOndemand::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjects()
    {
        return $this->hasMany(StudentExamSubject::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('student_exam_subject', ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasMany(StudentFee::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentPreviousSubjects()
    {
        return $this->hasMany(StudentPreviousSubject::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes0()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('student_previous_subject', ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentStudyCenters()
    {
        return $this->hasMany(StudentStudyCenter::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjects()
    {
        return $this->hasMany(StudentSubject::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes1()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('student_subject', ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectTmaLogs()
    {
        return $this->hasMany(StudentSubjectTmaLog::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentWriters()
    {
        return $this->hasMany(StudentWriter::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::className(), ['student_id' => 'id']);
    }
}
