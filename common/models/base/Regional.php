<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "regional".
 *
 * @property int $code
 * @property string $guid
 * @property string $name
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property string $designation
 * @property string $address
 * @property string $mobile_no
 * @property string $phone_no
 * @property string $fax_no
 * @property string $email
 * @property string $alternet_email
 * @property int $is_active
 * @property int $is_deleted
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 * @property string $head_name
 * @property string $area
 * @property string $address1
 * @property string $states_covered
 *
 * @property ExamCenter[] $examCenters
 * @property PublicExamCenter[] $publicExamCenters
 * @property Country $countryCode
 * @property User $createdBy
 * @property District $districtCode
 * @property User $modifiedBy
 * @property State $stateCode
 * @property Student[] $students
 * @property StudyCenter[] $studyCenters
 * @property UserConnection[] $userConnections
 */
class Regional extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'regional';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'name', 'country_code', 'state_code', 'district_code', 'created_by'], 'required'],
            [['code', 'country_code', 'state_code', 'district_code', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['name', 'address1', 'states_covered'], 'string', 'max' => 255],
            [['designation'], 'string', 'max' => 100],
            [['address'], 'string', 'max' => 500],
            [['mobile_no', 'fax_no'], 'string', 'max' => 11],
            [['phone_no'], 'string', 'max' => 12],
            [['email', 'alternet_email', 'area'], 'string', 'max' => 50],
            [['head_name'], 'string', 'max' => 30],
            [['code'], 'unique'],
            [['guid'], 'unique'],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'code' => Yii::t('app', 'Code'),
            'guid' => Yii::t('app', 'Guid'),
            'name' => Yii::t('app', 'Name'),
            'country_code' => Yii::t('app', 'Country Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'designation' => Yii::t('app', 'Designation'),
            'address' => Yii::t('app', 'Address'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'phone_no' => Yii::t('app', 'Phone No'),
            'fax_no' => Yii::t('app', 'Fax No'),
            'email' => Yii::t('app', 'Email'),
            'alternet_email' => Yii::t('app', 'Alternet Email'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
            'head_name' => Yii::t('app', 'Head Name'),
            'area' => Yii::t('app', 'Area'),
            'address1' => Yii::t('app', 'Address1'),
            'states_covered' => Yii::t('app', 'States Covered'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenters()
    {
        return $this->hasMany(ExamCenter::className(), ['regional_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenters()
    {
        return $this->hasMany(PublicExamCenter::className(), ['regional_code' => 'code']);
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
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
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
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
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
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['regional_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenters()
    {
        return $this->hasMany(StudyCenter::className(), ['regional_center_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserConnections()
    {
        return $this->hasMany(UserConnection::className(), ['regional_code' => 'code']);
    }
}
