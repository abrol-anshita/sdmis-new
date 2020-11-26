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
 * @property int $medium_code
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
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 * @property int $is_nta
 * @property string $nta_application_no
 * @property string $other_docname
 * @property string $device_type
 * @property string $ip_address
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
 * @property int $approved_by
 * @property int $verified_by
 *
 * @property BulkTransactionDetail[] $bulkTransactionDetails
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
 * @property Course $courseCode
 * @property ListType $disability
 * @property ListType $disadvantageGroup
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
 * @property ListType $religion
 * @property ListType $socialClass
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
 * @property StudentConsent[] $studentConsents
 * @property StudentDocument[] $studentDocuments
 * @property StudentDocumentArchive[] $studentDocumentArchives
 * @property StudentEservice[] $studentEservices
 * @property StudentEservice[] $studentEservices0
 * @property StudentEservice[] $studentEservices1
 * @property StudentExamOndemand[] $studentExamOndemands
 * @property StudentExamSubject[] $studentExamSubjects
 * @property Subject[] $subjectCodes
 * @property StudentExamSubjectApril20[] $studentExamSubjectApril20s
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
            [['admission_type', 'academic_year_code', 'stream_code', 'block_code', 'course_code', 'trade_id', 'regional_code', 'study_center_id', 'existing_learner', 'medium_code', 'same_as_permanent_address', 'social_class_id', 'is_exserviceman', 'disability_id', 'disadvantage_group_id', 'orphan_id', 'mother_tongue_id', 'nationality_id', 'religion_id', 'previous_qualification_id', 'part_admission', 'father_educational_qualification_id', 'mother_educational_qualification_id', 'residence_place_id', 'geographical_area_id', 'employment_id', 'extra_curricular_id', 'annual_family_income_id', 'economically_backward_class_id', 'persuing_pilot_licence', 'is_toc', 'marksheet_received', 'previous_qualification_status', 'previous_board', 'x_passing_year', 'x_passing_month', 'x_board', 'is_enrolled_in_science', 'is_email_verified', 'is_mobile_verified', 'exam_center', 'exam_center_country', 'exam_center_state', 'exam_center_district', 'study_center_country', 'study_center_state', 'study_center_district', 'is_books_sent', 'form_step', 'application_status', 'pay_status', 'is_nepia', 'command_id', 'is_army_ward', 'is_active', 'is_deleted', 'is_ftl', 'is_processed', 'beanstalk_job_id', 'is_result', 'modified_by', 'created_by', 'modified_on', 'created_on', 'is_nta', 'is_self_certificate', 'is_jail', 'is_exam_fee', 'is_toc_fee_due', 'is_special_category', 'parent_child_id', 'alternate_mobile', 'failed_attempt', 'failed_timestamp', 'approved_by', 'verified_by'], 'integer'],
            [['stream_code', 'course_code', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'mobile_no', 'master_name'], 'required'],
            [['date_of_birth', 'publisher_download_date', 'registration_date'], 'safe'],
            [['gender', 'publishers_comments'], 'string'],
            [['guid'], 'string', 'max' => 40],
            [['reference_no', 'nta_application_no'], 'string', 'max' => 12],
            [['identity_type', 'identity_no', 'enrollment_no', 'dispatch_date'], 'string', 'max' => 50],
            [['auth_key'], 'string', 'max' => 32],
            [['api_auth_token', 'password_hash', 'old_password1', 'old_password2', 'old_password3', 'password_reset_token', 'name', 'father_name', 'mother_name', 'email', 'guardian_name', 'other_docname', 'alternate_email'], 'string', 'max' => 255],
            [['aadhaar_number', 'previous_roll_number', 'x_roll_number', 'device_type'], 'string', 'max' => 20],
            [['mobile_no'], 'string', 'max' => 10],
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
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['disability_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['disability_id' => 'id']],
            [['disadvantage_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['disadvantage_group_id' => 'id']],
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
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'admission_type' => Yii::t('app', 'Admission Type'),
            'reference_no' => Yii::t('app', 'Reference No'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'course_code' => Yii::t('app', 'Course Code'),
            'trade_id' => Yii::t('app', 'Trade ID'),
            'regional_code' => Yii::t('app', 'Regional Code'),
            'study_center_id' => Yii::t('app', 'Study Center ID'),
            'identity_type' => Yii::t('app', 'Identity Type'),
            'identity_no' => Yii::t('app', 'Identity No'),
            'existing_learner' => Yii::t('app', 'Existing Learner'),
            'auth_key' => Yii::t('app', 'Auth Key'),
            'api_auth_token' => Yii::t('app', 'Api Auth Token'),
            'password_hash' => Yii::t('app', 'Password Hash'),
            'old_password1' => Yii::t('app', 'Old Password1'),
            'old_password2' => Yii::t('app', 'Old Password2'),
            'old_password3' => Yii::t('app', 'Old Password3'),
            'password_reset_token' => Yii::t('app', 'Password Reset Token'),
            'enrollment_no' => Yii::t('app', 'Enrollment No'),
            'name' => Yii::t('app', 'Name'),
            'father_name' => Yii::t('app', 'Father Name'),
            'mother_name' => Yii::t('app', 'Mother Name'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'gender' => Yii::t('app', 'Gender'),
            'aadhaar_number' => Yii::t('app', 'Aadhaar Number'),
            'email' => Yii::t('app', 'Email'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'medium_code' => Yii::t('app', 'Medium Code'),
            'same_as_permanent_address' => Yii::t('app', 'Same As Permanent Address'),
            'social_class_id' => Yii::t('app', 'Social Class ID'),
            'is_exserviceman' => Yii::t('app', 'Is Exserviceman'),
            'disability_id' => Yii::t('app', 'Disability ID'),
            'disadvantage_group_id' => Yii::t('app', 'Disadvantage Group ID'),
            'orphan_id' => Yii::t('app', 'Orphan ID'),
            'guardian_name' => Yii::t('app', 'Guardian Name'),
            'mother_tongue_id' => Yii::t('app', 'Mother Tongue ID'),
            'nationality_id' => Yii::t('app', 'Nationality ID'),
            'religion_id' => Yii::t('app', 'Religion ID'),
            'previous_qualification_id' => Yii::t('app', 'Previous Qualification ID'),
            'part_admission' => Yii::t('app', 'Part Admission'),
            'father_educational_qualification_id' => Yii::t('app', 'Father Educational Qualification ID'),
            'mother_educational_qualification_id' => Yii::t('app', 'Mother Educational Qualification ID'),
            'residence_place_id' => Yii::t('app', 'Residence Place ID'),
            'geographical_area_id' => Yii::t('app', 'Geographical Area ID'),
            'employment_id' => Yii::t('app', 'Employment ID'),
            'extra_curricular_id' => Yii::t('app', 'Extra Curricular ID'),
            'annual_family_income_id' => Yii::t('app', 'Annual Family Income ID'),
            'economically_backward_class_id' => Yii::t('app', 'Economically Backward Class ID'),
            'persuing_pilot_licence' => Yii::t('app', 'Persuing Pilot Licence'),
            'application_for' => Yii::t('app', 'Application For'),
            'is_toc' => Yii::t('app', 'Is Toc'),
            'marksheet_received' => Yii::t('app', 'Marksheet Received'),
            'previous_qualification_status' => Yii::t('app', 'Previous Qualification Status'),
            'previous_board' => Yii::t('app', 'Previous Board'),
            'previous_year_of_passing' => Yii::t('app', 'Previous Year Of Passing'),
            'previous_roll_number' => Yii::t('app', 'Previous Roll Number'),
            'x_passing_year' => Yii::t('app', 'X Passing Year'),
            'x_passing_month' => Yii::t('app', 'X Passing Month'),
            'x_roll_number' => Yii::t('app', 'X Roll Number'),
            'x_board' => Yii::t('app', 'X Board'),
            'is_enrolled_in_science' => Yii::t('app', 'Is Enrolled In Science'),
            'is_email_verified' => Yii::t('app', 'Is Email Verified'),
            'is_mobile_verified' => Yii::t('app', 'Is Mobile Verified'),
            'exam_center' => Yii::t('app', 'Exam Center'),
            'exam_center_country' => Yii::t('app', 'Exam Center Country'),
            'exam_center_state' => Yii::t('app', 'Exam Center State'),
            'exam_center_district' => Yii::t('app', 'Exam Center District'),
            'study_center_country' => Yii::t('app', 'Study Center Country'),
            'study_center_state' => Yii::t('app', 'Study Center State'),
            'study_center_district' => Yii::t('app', 'Study Center District'),
            'is_books_sent' => Yii::t('app', 'Is Books Sent'),
            'publisher_download_date' => Yii::t('app', 'Publisher Download Date'),
            'publishers_comments' => Yii::t('app', 'Publishers Comments'),
            'dispatch_date' => Yii::t('app', 'Dispatch Date'),
            'book_status' => Yii::t('app', 'Book Status'),
            'post_office' => Yii::t('app', 'Post Office'),
            'tracking_no' => Yii::t('app', 'Tracking No'),
            'form_step' => Yii::t('app', 'Form Step'),
            'application_status' => Yii::t('app', 'Application Status'),
            'pay_status' => Yii::t('app', 'Pay Status'),
            'registration_date' => Yii::t('app', 'Registration Date'),
            'is_nepia' => Yii::t('app', 'Is Nepia'),
            'command_id' => Yii::t('app', 'Command ID'),
            'is_army_ward' => Yii::t('app', 'Is Army Ward'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'is_ftl' => Yii::t('app', 'Is Ftl'),
            'is_processed' => Yii::t('app', 'Is Processed'),
            'beanstalk_job_id' => Yii::t('app', 'Beanstalk Job ID'),
            'otp_token' => Yii::t('app', 'Otp Token'),
            'is_result' => Yii::t('app', 'Is Result'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
            'is_nta' => Yii::t('app', 'Is Nta'),
            'nta_application_no' => Yii::t('app', 'Nta Application No'),
            'other_docname' => Yii::t('app', 'Other Docname'),
            'device_type' => Yii::t('app', 'Device Type'),
            'ip_address' => Yii::t('app', 'Ip Address'),
            'master_name' => Yii::t('app', 'Master Name'),
            'is_self_certificate' => Yii::t('app', 'Is Self Certificate'),
            'is_jail' => Yii::t('app', 'Is Jail'),
            'is_exam_fee' => Yii::t('app', 'Is Exam Fee'),
            'is_toc_fee_due' => Yii::t('app', 'Is Toc Fee Due'),
            'is_special_category' => Yii::t('app', 'Is Special Category'),
            'parent_child_id' => Yii::t('app', 'Parent Child ID'),
            'alternate_email' => Yii::t('app', 'Alternate Email'),
            'alternate_mobile' => Yii::t('app', 'Alternate Mobile'),
            'failed_attempt' => Yii::t('app', 'Failed Attempt'),
            'failed_timestamp' => Yii::t('app', 'Failed Timestamp'),
            'approved_by' => Yii::t('app', 'Approved By'),
            'verified_by' => Yii::t('app', 'Verified By'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::className(), ['student_id' => 'id']);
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
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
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
    public function getStudentConsents()
    {
        return $this->hasMany(StudentConsent::className(), ['student_id' => 'id']);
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
    public function getStudentExamSubjectApril20s()
    {
        return $this->hasMany(StudentExamSubjectApril20::className(), ['student_id' => 'id']);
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
