<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center".
 *
 * @property int $id
 * @property string $code
 * @property string $guid
 * @property int $regional_center_code
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property string $name
 * @property string $is_science
 * @property string $jail
 * @property int $type
 * @property string $school
 * @property string $address1
 * @property string $address2
 * @property string $address3
 * @property string $pincode
 * @property string $phone_no
 * @property string $mobile_no
 * @property string $std_code
 * @property string $email
 * @property string $gender_for
 * @property string $town_name
 * @property int $is_disabled
 * @property int $is_army
 * @property int $command_id
 * @property int $is_email_verified
 * @property int $is_mobile_verified
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 * @property string $temp
 *
 * @property Student[] $students
 * @property StudentStudyCenter[] $studentStudyCenters
 * @property Country $countryCode
 * @property District $districtCode
 * @property Regional $regionalCenterCode
 * @property State $stateCode
 * @property StudyCenterCourse[] $studyCenterCourses
 * @property Course[] $courseCodes
 * @property StudyCenterMedium[] $studyCenterMedia
 * @property Medium[] $studyMediumCodes
 * @property StudyCenterSeat[] $studyCenterSeats
 * @property UserConnection[] $userConnections
 */
class StudyCenter extends \yii\db\ActiveRecord
{
    const SCENARIO_LOCATE_AI = 'locate-ai';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'regional_center_code', 'country_code', 'state_code', 'district_code', 'name', 'is_science', 'jail', 
                'gender_for','address1',  'pincode', 'type', 'phone_no', 'email'], 'required', 'on' => self::SCENARIO_DEFAULT],
            ['command_id', 'required', 'when' => function($model){
                    return $model->is_army == 1;
                },
                'whenClient' => "function (attribute, value) { 
                    return $('#studycenter-is_army').val() == '1'; 
                }"
            ],
            [['country_code', 'state_code', 'district_code', 'code'], 'safe', 'on' => self::SCENARIO_LOCATE_AI],
            [['regional_center_code', 'country_code', 'state_code', 'district_code', 'type', 'is_disabled', 'is_army', 'command_id', 'is_email_verified', 'is_mobile_verified', 'is_active', 'is_deleted', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['is_science', 'jail'], 'string'],
            [['code', 'pincode', 'std_code'], 'string', 'max' => 6],
            [['code', 'pincode'], 'string', 'min' => 6],
            [['guid', 'gender_for'], 'string', 'max' => 36],
            [['name', 'town_name'], 'string', 'max' => 100],
            [['school'], 'string', 'max' => 150],
            [['address1', 'address2', 'address3'], 'string', 'max' => 255],
            [['phone_no', 'std_code', 'email'], 'string', 'max' => 50],
            [['mobile_no'], 'string', 'max' => 10],
            [['email'], 'email'],
            //[['gender_for'], 'in','range' => array('BOTH','BOY','GIRL')],
            [['code'], 'unique'],
            [['name'], 'unique','on'=>'updateuser'],
            [['guid'], 'unique'],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['regional_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_center_code' => 'code']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
        ];
    }
    
    public function scenarios() {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_LOCATE_AI] = ['country_code', 'state_code', 'district_code', 'code'];
        return $scenarios;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'code' => Yii::t('app', 'Code'),
            'guid' => Yii::t('app', 'Guid'),
            'regional_center_code' => Yii::t('app', 'Regional Center Code'),
            'country_code' => Yii::t('app', 'Country Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'name' => Yii::t('app', 'Name'),
            'is_science' => Yii::t('app', 'Is Science'),
            'jail' => Yii::t('app', 'Jail'),
            'type' => Yii::t('app', 'Type'),
            'school' => Yii::t('app', 'School'),
            'address1' => Yii::t('app', 'Address1'),
            'address2' => Yii::t('app', 'Address2'),
            'address3' => Yii::t('app', 'Address3'),
            'pincode' => Yii::t('app', 'Pincode'),
            'phone_no' => Yii::t('app', 'Phone No'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'std_code' => Yii::t('app', 'Std Code'),
            'email' => Yii::t('app', 'Email'),
            'gender_for' => Yii::t('app', 'Gender For'),
            'town_name' => Yii::t('app', 'Town Name'),
            'is_disabled' => Yii::t('app', 'Is Disabled'),
            'is_army' => Yii::t('app', 'Is Army'),
            'command_id' => Yii::t('app', 'Command ID'),
            'is_email_verified' => Yii::t('app', 'Is Email Verified'),
            'is_mobile_verified' => Yii::t('app', 'Is Mobile Verified'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'temp' => Yii::t('app', 'Temp'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentStudyCenters()
    {
        return $this->hasMany(StudentStudyCenter::className(), ['study_center_id' => 'id']);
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
    public function getDistrictCode()
    {
        return $this->hasOne(District::className(), ['code' => 'district_code']);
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
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCourses()
    {
        return $this->hasMany(StudyCenterCourse::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCodes()
    {
        return $this->hasMany(Course::className(), ['code' => 'course_code'])->viaTable('study_center_course', ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterMedia()
    {
        return $this->hasMany(StudyCenterMedium::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyMediumCodes()
    {
        return $this->hasMany(Medium::className(), ['code' => 'study_medium_code'])->viaTable('study_center_medium', ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterSeats()
    {
        return $this->hasMany(StudyCenterSeat::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserConnections()
    {
        return $this->hasMany(UserConnection::className(), ['study_center_id' => 'id']);
    }
}
