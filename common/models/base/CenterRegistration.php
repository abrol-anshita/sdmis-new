<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "center_registration".
 *
 * @property int $id
 * @property string $guid
 * @property string $center_type
 * @property string $auth_key
 * @property string $api_auth_token
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $application_no
 * @property int $academic_year
 * @property string $reference_code
 * @property string $code
 * @property int $category
 * @property int $regional_center_code
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property string $name
 * @property string $address1
 * @property string $address2
 * @property string $address3
 * @property string $pincode
 * @property int $phone_no
 * @property int $std_code
 * @property string $mobile_no
 * @property string $lat
 * @property string $lng
 * @property string $email
 * @property int $is_science
 * @property int $seat_type
 * @property int $gender
 * @property int $is_disabled
 * @property int $special_category
 * @property int $command_id if special_category is NEPIA
 * @property int $school_level
 * @property string $principal_name
 * @property string $viceprincipal_name
 * @property string $coordinator_name
 * @property int $pgt_tch
 * @property int $tgt_tch
 * @property int $sec_boys
 * @property int $srsec_boys
 * @property int $sec_girls
 * @property int $srsec_girls
 * @property int $classroom
 * @property int $hall
 * @property int $computers
 * @property int $is_library
 * @property int $library_book
 * @property string $management_name
 * @property string $management_address
 * @property int $registration_year
 * @property string $registration_no
 * @property int $registration_period
 * @property int $affiliation_board_code
 * @property string $other_board_name
 * @property string $affiliation_no
 * @property int $affiliation_year
 * @property int $affiliation_level
 * @property int $affiliation_type
 * @property int $affiliation_period
 * @property string $certificate_enclosed
 * @property string $bank_account_holder_name
 * @property string $bank_name
 * @property string $bank_account_number
 * @property string $ifsc_code
 * @property int $is_email_verified
 * @property int $is_mobile_verified
 * @property int $pay_status
 * @property int $form_step
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property District $countryCode
 * @property Regional $regionalCenterCode
 * @property CenterRegistrationActivity[] $centerRegistrationActivities
 * @property CenterRegistrationCourseTradeMedium[] $centerRegistrationCourseTradeMedia
 * @property CenterRegistrationDocument[] $centerRegistrationDocuments
 * @property CenterRegistrationLab[] $centerRegistrationLabs
 */
class CenterRegistration extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'center_registration';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'center_type', 'country_code', 'state_code', 'district_code', 'name'], 'required'],
            [['center_type'], 'string'],
            [['academic_year', 'category', 'regional_center_code', 'country_code', 'state_code', 'district_code', 'phone_no', 'std_code', 'mobile_no', 'is_science', 'seat_type', 'gender', 'is_disabled', 'special_category', 'command_id', 'school_level', 'pgt_tch', 'tgt_tch', 'sec_boys', 'srsec_boys', 'sec_girls', 'srsec_girls', 'classroom', 'hall', 'computers', 'is_library', 'library_book', 'registration_year', 'registration_period', 'affiliation_board_code', 'affiliation_year', 'affiliation_level', 'affiliation_type', 'affiliation_period', 'is_email_verified', 'is_mobile_verified', 'pay_status', 'form_step', 'is_active', 'is_deleted', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['lat', 'lng'], 'number'],
            [['guid'], 'string', 'max' => 40],
            [['auth_key'], 'string', 'max' => 32],
            [['api_auth_token', 'password_hash', 'password_reset_token', 'address1', 'address2', 'address3', 'management_address', 'other_board_name', 'bank_account_holder_name', 'bank_name', 'bank_account_number', 'ifsc_code'], 'string', 'max' => 255],
            [['application_no'], 'string', 'max' => 11],
            [['reference_code'], 'string', 'max' => 12],
            [['code', 'pincode'], 'string', 'max' => 6],
            [['name', 'principal_name', 'viceprincipal_name', 'coordinator_name', 'management_name'], 'string', 'max' => 100],
            [['email'], 'string', 'max' => 50],
            [['registration_no', 'affiliation_no', 'certificate_enclosed'], 'string', 'max' => 20],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['code', 'country_code', 'state_code', 'district_code'], 'unique', 'targetAttribute' => ['code', 'country_code', 'state_code', 'district_code']],
            [['country_code', 'state_code', 'district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['country_code' => 'country_code', 'state_code' => 'state_code', 'district_code' => 'code']],
            [['regional_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_center_code' => 'code']],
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
            'center_type' => 'Center Type',
            'auth_key' => 'Auth Key',
            'api_auth_token' => 'Api Auth Token',
            'password_hash' => 'Password Hash',
            'password_reset_token' => 'Password Reset Token',
            'application_no' => 'Application No',
            'academic_year' => 'Academic Year',
            'reference_code' => 'Reference Code',
            'code' => 'Code',
            'category' => 'Category',
            'regional_center_code' => 'Regional Center Code',
            'country_code' => 'Country Code',
            'state_code' => 'State Code',
            'district_code' => 'District Code',
            'name' => 'Name',
            'address1' => 'Address1',
            'address2' => 'Address2',
            'address3' => 'Address3',
            'pincode' => 'Pincode',
            'phone_no' => 'Phone No',
            'std_code' => 'Std Code',
            'mobile_no' => 'Mobile No',
            'lat' => 'Lat',
            'lng' => 'Lng',
            'email' => 'Email',
            'is_science' => 'Is Science',
            'seat_type' => 'Seat Type',
            'gender' => 'Gender',
            'is_disabled' => 'Is Disabled',
            'special_category' => 'Special Category',
            'command_id' => 'Command ID',
            'school_level' => 'School Level',
            'principal_name' => 'Principal Name',
            'viceprincipal_name' => 'Viceprincipal Name',
            'coordinator_name' => 'Coordinator Name',
            'pgt_tch' => 'Pgt Tch',
            'tgt_tch' => 'Tgt Tch',
            'sec_boys' => 'Sec Boys',
            'srsec_boys' => 'Srsec Boys',
            'sec_girls' => 'Sec Girls',
            'srsec_girls' => 'Srsec Girls',
            'classroom' => 'Classroom',
            'hall' => 'Hall',
            'computers' => 'Computers',
            'is_library' => 'Is Library',
            'library_book' => 'Library Book',
            'management_name' => 'Management Name',
            'management_address' => 'Management Address',
            'registration_year' => 'Registration Year',
            'registration_no' => 'Registration No',
            'registration_period' => 'Registration Period',
            'affiliation_board_code' => 'Affiliation Board Code',
            'other_board_name' => 'Other Board Name',
            'affiliation_no' => 'Affiliation No',
            'affiliation_year' => 'Affiliation Year',
            'affiliation_level' => 'Affiliation Level',
            'affiliation_type' => 'Affiliation Type',
            'affiliation_period' => 'Affiliation Period',
            'certificate_enclosed' => 'Certificate Enclosed',
            'bank_account_holder_name' => 'Bank Account Holder Name',
            'bank_name' => 'Bank Name',
            'bank_account_number' => 'Bank Account Number',
            'ifsc_code' => 'Ifsc Code',
            'is_email_verified' => 'Is Email Verified',
            'is_mobile_verified' => 'Is Mobile Verified',
            'pay_status' => 'Pay Status',
            'form_step' => 'Form Step',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountryCode()
    {
        return $this->hasOne(District::className(), ['country_code' => 'country_code', 'state_code' => 'state_code', 'code' => 'district_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCenterCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistrationActivities()
    {
        return $this->hasMany(CenterRegistrationActivity::className(), ['center_registration_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistrationCourseTradeMedia()
    {
        return $this->hasMany(CenterRegistrationCourseTradeMedium::className(), ['center_registration_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistrationDocuments()
    {
        return $this->hasMany(CenterRegistrationDocument::className(), ['center_registration_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistrationLabs()
    {
        return $this->hasMany(CenterRegistrationLab::className(), ['center_registration_id' => 'id']);
    }
}
