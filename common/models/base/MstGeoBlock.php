<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "mst_geo_block".
 *
 * @property int $code
 * @property string $guid
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property string $name
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property District $countryCode
 * @property User $createdBy
 * @property User $modifiedBy
 * @property StudyCenter[] $studyCenters
 */
class MstGeoBlock extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mst_geo_block';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'country_code', 'state_code', 'district_code', 'name'], 'required'],
            [['code', 'country_code', 'state_code', 'district_code', 'is_active', 'is_deleted', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 100],
            [['district_code', 'name'], 'unique', 'targetAttribute' => ['district_code', 'name']],
            [['country_code', 'state_code', 'district_code', 'code'], 'unique', 'targetAttribute' => ['country_code', 'state_code', 'district_code', 'code']],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['country_code', 'state_code', 'district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::class, 'targetAttribute' => ['country_code' => 'country_code', 'state_code' => 'state_code', 'district_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['modified_by' => 'id']],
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
            'country_code' => 'Country Code',
            'state_code' => 'State Code',
            'district_code' => 'District Code',
            'name' => 'Name',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[CountryCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountryCode()
    {
        return $this->hasOne(District::class, ['country_code' => 'country_code', 'state_code' => 'state_code', 'code' => 'district_code']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::class, ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[StudyCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenters()
    {
        return $this->hasMany(StudyCenter::class, ['geo_block_code' => 'code']);
    }
}
