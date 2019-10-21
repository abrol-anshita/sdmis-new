<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "district".
 *
 * @property string $guid
 * @property int $country_code
 * @property int $state_code
 * @property string $name
 * @property int $code
 * @property int $is_study_center_district
 * @property int $is_permanent
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property Country $countryCode
 * @property State $stateCode
 * @property User $modifiedBy
 * @property ExamCenter[] $examCenters
 * @property Regional[] $regionals
 * @property Student[] $students
 * @property Student[] $students0
 * @property Student[] $students1
 * @property Student[] $students2
 * @property StudentAddress[] $studentAddresses
 * @property StudyCenter[] $studyCenters
 */
class District extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'district';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'country_code', 'state_code', 'name', 'code'], 'required'],
            [['country_code', 'state_code', 'code', 'is_study_center_district', 'is_permanent', 'is_active', 'is_deleted', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 100],
            [['state_code', 'name'], 'unique', 'targetAttribute' => ['state_code', 'name']],
            [['guid'], 'unique'],
            [['country_code', 'state_code', 'code'], 'unique', 'targetAttribute' => ['country_code', 'state_code', 'code']],
            [['code'], 'unique'],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'guid' => Yii::t('app', 'Guid'),
            'country_code' => Yii::t('app', 'Country Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'name' => Yii::t('app', 'Name'),
            'code' => Yii::t('app', 'Code'),
            'is_study_center_district' => Yii::t('app', 'Is Study Center District'),
            'is_permanent' => Yii::t('app', 'Is Permanent'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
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
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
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
    public function getExamCenters()
    {
        return $this->hasMany(ExamCenter::className(), ['state_code' => 'state_code', 'district_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionals()
    {
        return $this->hasMany(Regional::className(), ['district_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['cros_district_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::className(), ['district_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents1()
    {
        return $this->hasMany(Student::className(), ['exam_center_district' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents2()
    {
        return $this->hasMany(Student::className(), ['study_center_district' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentAddresses()
    {
        return $this->hasMany(StudentAddress::className(), ['district_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenters()
    {
        return $this->hasMany(StudyCenter::className(), ['district_code' => 'code']);
    }
}
