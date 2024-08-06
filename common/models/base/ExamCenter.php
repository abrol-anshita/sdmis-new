<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_center".
 *
 * @property int $code
 * @property string $guid
 * @property int $regional_code
 * @property string $name
 * @property string $address
 * @property string $address1
 * @property string $address2
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property int $pincode
 * @property int $seats_available
 * @property int $is_active
 * @property int $is_deleted
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property Country $countryCode
 * @property User $createdBy
 * @property State $stateCode
 * @property District $districtCode
 * @property User $modifiedBy
 * @property Regional $regionalCode
 * @property ExamCenterCalendar[] $examCenterCalendars
 * @property ExamOnDemand[] $examOnDemands
 * @property Result[] $results
 * @property UserConnection[] $userConnections
 */
class ExamCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'regional_code', 'name', 'address', 'country_code', 'state_code', 'district_code'], 'required'],
            [['code', 'regional_code', 'country_code', 'state_code', 'district_code', 'pincode', 'seats_available', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['address'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['name', 'address1', 'address2'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_code' => 'code']],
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
            'regional_code' => Yii::t('app', 'Regional Code'),
            'name' => Yii::t('app', 'Name'),
            'address' => Yii::t('app', 'Address'),
            'address1' => Yii::t('app', 'Address1'),
            'address2' => Yii::t('app', 'Address2'),
            'country_code' => Yii::t('app', 'Country Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'pincode' => Yii::t('app', 'Pincode'),
            'seats_available' => Yii::t('app', 'Seats Available'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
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
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
    }
    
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
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCalendars()
    {
        return $this->hasMany(ExamCenterCalendar::className(), ['exam_center_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::className(), ['exam_center_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResults()
    {
        return $this->hasMany(Result::className(), ['exam_center_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserConnections()
    {
        return $this->hasMany(UserConnection::className(), ['exam_center_code' => 'code']);
    }
}
