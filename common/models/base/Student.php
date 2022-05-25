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
 *
 * @property BleapStudentLog[] $bleapStudentLogs
 * @property BulkTransactionDetail[] $bulkTransactionDetails
 * @property DigilockerTransaction[] $digilockerTransactions
 * @property ExamOnDemand[] $examOnDemands
 * @property LogStudentApi[] $logStudentApis
 * @property LogStudentProfile[] $logStudentProfiles
 * @property LogSubjectExpertAssignment[] $logSubjectExpertAssignments
 * @property LogUserActivity[] $logUserActivities
 * @property Notification[] $notifications
 * @property Notification[] $notifications0
 * @property OndemandAwardMedia[] $ondemandAwardMedia
 * @property OndemandAwardMedia[] $ondemandAwardMedia0
 * @property PcpBatchStudent[] $pcpBatchStudents
 * @property PcpBatch[] $pcpBatches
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
            [['admission_type', 'academic_year_code', 'stream_code', 'block_code', 'course_code', 'trade_id', 'regional_code', 'study_center_id', 'existing_learner', 'medium_code', 'same_as_permanent_address', 'social_class_id', 'is_exserviceman', 'disability_id', 'disadvantage_group_id', 'orphan_id', 'mother_tongue_id', 'nationality_id', 'religion_id', 'previous_qualification_id', 'part_admission', 'father_educational_qualification_id', 'mother_educational_qualification_id', 'residence_place_id', 'geographical_area_id', 'employment_id', 'extra_curricular_id', 'annual_family_income_id', 'economically_backward_class_id', 'persuing_pilot_licence', 'is_toc', 'marksheet_received', 'previous_qualification_status', 'previous_board', 'x_passing_year', 'x_passing_month', 'x_board', 'is_enrolled_in_science', 'is_email_verified', 'is_mobile_verified', 'exam_center', 'exam_center_country', 'exam_center_state', 'exam_center_district', 'study_center_country', 'study_center_state', 'study_center_district', 'is_books_sent', 'is_books_received', 'form_step', 'application_status', 'pay_status', 'vos_pay_status', 'is_ai_register', 'is_nepia', 'command_id', 'is_army_ward', 'is_active', 'is_deleted', 'is_ftl', 'is_api', 'is_processed', 'beanstalk_job_id', 'is_result', 'modified_by', 'created_by', 'modified_on', 'created_on', 'is_nta', 'is_self_certificate', 'is_jail', 'is_exam_fee', 'is_toc_fee_due', 'is_special_category', 'parent_child_id', 'alternate_mobile', 'failed_attempt', 'failed_timestamp', 'pcp_centre_id', 'approved_by', 'verified_by'], 'integer'],
            [['stream_code', 'course_code', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'mobile_no', 'master_name'], 'required'],
            [['date_of_birth', 'books_received_response_date', 'publisher_download_date', 'registration_date'], 'safe'],
            [['gender', 'publishers_comments'], 'string'],
            [['guid'], 'string', 'max' => 40],
            [['reference_no', 'nta_application_no'], 'string', 'max' => 12],
            [['identity_type', 'identity_no', 'enrollment_no', 'dispatch_date'], 'string', 'max' => 50],
            [['auth_key'], 'string', 'max' => 32],
            [['api_auth_token', 'password_hash', 'old_password1', 'old_password2', 'old_password3', 'password_reset_token', 'name', 'father_name', 'mother_name', 'email', 'guardian_name', 'other_docname', 'alternate_email', 'bleap_email'], 'string', 'max' => 255],
            [['aadhaar_number', 'previous_roll_number', 'x_roll_number', 'device_type'], 'string', 'max' => 20],
            [['mobile_no'], 'string', 'max' => 10],
            [['application_for', 'previous_year_of_passing', 'book_status', 'post_office', 'tracking_no'], 'string', 'max' => 100],
            [['nearest_post_office'], 'string', 'max' => 700],
            [['otp_token'], 'string', 'max' => 43],
            [['ip_address'], 'string', 'max' => 15],
            [['master_name'], 'string', 'max' => 500],
            [['course_code', 'master_name'], 'unique', 'targetAttribute' => ['course_code', 'master_name']],
            [['reference_no'], 'unique'],
            [['enrollment_no'], 'unique'],
            [['guid'], 'unique'],
            [['email'], 'unique'],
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
        ];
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
     * Gets query for [[BulkTransactionDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::className(), ['student_id' => 'id']);
    }

    /**
     * Gets query for [[DigilockerTransactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDigilockerTransactions()
    {
        return $this->hasMany(DigilockerTransaction::className(), ['student_id' => 'id']);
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
     * Gets query for [[LogUserActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogUserActivities()
    {
        return $this->hasMany(LogUserActivity::className(), ['student_id' => 'id']);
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
     * Gets query for [[OndemandAwardMedia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwardMedia()
    {
        return $this->hasMany(OndemandAwardMedia::className(), ['created_by' => 'id']);
    }

    /**
     * Gets query for [[OndemandAwardMedia0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOndemandAwardMedia0()
    {
        return $this->hasMany(OndemandAwardMedia::className(), ['modified_by' => 'id']);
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
}
