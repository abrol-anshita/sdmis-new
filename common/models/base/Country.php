<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "country".
 *
 * @property int $code
 * @property string $guid
 * @property string $name
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property District[] $districts
 * @property ExamCenter[] $examCenters
 * @property Regional[] $regionals
 * @property State[] $states
 * @property Student[] $students
 * @property Student[] $students0
 * @property Student[] $students1
 * @property Student[] $students2
 * @property StudentAddress[] $studentAddresses
 * @property StudyCenter[] $studyCenters
 */
class Country extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'country';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'name'], 'required'],
            [['code', 'is_active', 'is_deleted', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['name'], 'unique'],
            [['code'], 'unique'],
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
    public function getDistricts()
    {
        return $this->hasMany(District::className(), ['country_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenters()
    {
        return $this->hasMany(ExamCenter::className(), ['country_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionals()
    {
        return $this->hasMany(Regional::className(), ['country_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStates()
    {
        return $this->hasMany(State::className(), ['country_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['country_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::className(), ['cros_country_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents1()
    {
        return $this->hasMany(Student::className(), ['exam_center_country' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents2()
    {
        return $this->hasMany(Student::className(), ['study_center_country' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentAddresses()
    {
        return $this->hasMany(StudentAddress::className(), ['country_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenters()
    {
        return $this->hasMany(StudyCenter::className(), ['country_code' => 'code']);
    }
}
