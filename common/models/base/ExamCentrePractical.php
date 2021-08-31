<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_centre_practical".
 *
 * @property int $code
 * @property string $guid
 * @property int $regional_code
 * @property string $name
 * @property string $address
 * @property string|null $address1
 * @property string|null $address2
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property int|null $pincode
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $modified_by
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $created_on
 *
 * @property Country $countryCode
 * @property User $createdBy
 * @property ExamCentrePracticalCalendar[] $examCentrePracticalCalendars
 * @property User $modifiedBy
 * @property Regional $regionalCode
 * @property District $stateCode
 */
class ExamCentrePractical extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_centre_practical';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'regional_code', 'name', 'address', 'country_code', 'state_code', 'district_code'], 'required'],
            [['code', 'regional_code', 'country_code', 'state_code', 'district_code', 'pincode', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name', 'address', 'address1', 'address2'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['state_code', 'district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['state_code' => 'state_code', 'district_code' => 'code']],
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
            'code' => 'Code',
            'guid' => 'Guid',
            'regional_code' => 'Regional Code',
            'name' => 'Name',
            'address' => 'Address',
            'address1' => 'Address1',
            'address2' => 'Address2',
            'country_code' => 'Country Code',
            'state_code' => 'State Code',
            'district_code' => 'District Code',
            'pincode' => 'Pincode',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'modified_by' => 'Modified By',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[CountryCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountryCode()
    {
        return $this->hasOne(Country::className(), ['code' => 'country_code']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[ExamCentrePracticalCalendars]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentrePracticalCalendars()
    {
        return $this->hasMany(ExamCentrePracticalCalendar::className(), ['exam_centre_code' => 'code']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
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
     * Gets query for [[StateCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode()
    {
        return $this->hasOne(District::className(), ['state_code' => 'state_code', 'code' => 'district_code']);
    }
}
