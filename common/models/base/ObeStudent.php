<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "obe_student".
 *
 * @property int $id
 * @property string $guid
 * @property int $academic_year_code
 * @property string $level
 * @property int $regional_code
 * @property int $study_center_id
 * @property string $enrollment_no
 * @property string $name
 * @property string $father_name
 * @property string $mother_name
 * @property string $guardian_name
 * @property string $date_of_birth
 * @property string $gender
 * @property string $aadhaar_number
 * @property int $social_class_id
 * @property int $religion_id
 * @property string $previous_qualification
 * @property int $pay_status
 * @property int $application_status
 * @property int $is_active
 * @property int $is_deleted
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property AcademicYear $academicYearCode
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Regional $regionalCode
 * @property ListType $religion
 * @property ListType $socialClass
 * @property StudyCenter $studyCenter
 * @property ObeStudentAddress[] $obeStudentAddresses
 * @property ObeStudentSubject[] $obeStudentSubjects
 */
class ObeStudent extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'obe_student';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'academic_year_code', 'level', 'regional_code', 'study_center_id', 'enrollment_no', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'modified_by', 'created_by'], 'required'],
            [['academic_year_code', 'regional_code', 'study_center_id', 'aadhaar_number', 'social_class_id', 'religion_id', 'pay_status', 'application_status', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['date_of_birth'], 'safe'],
            [['gender'], 'string'],
            [['guid'], 'string', 'max' => 40],
            [['level'], 'string', 'max' => 1],
            [['enrollment_no', 'previous_qualification'], 'string', 'max' => 20],
            [['name', 'father_name', 'mother_name', 'guardian_name'], 'string', 'max' => 50],
            [['enrollment_no'], 'unique'],
            [['guid'], 'unique'],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_code' => 'code']],
            [['religion_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['religion_id' => 'id']],
            [['social_class_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::className(), 'targetAttribute' => ['social_class_id' => 'id']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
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
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'level' => Yii::t('app', 'Level'),
            'regional_code' => Yii::t('app', 'Regional Code'),
            'study_center_id' => Yii::t('app', 'Study Center ID'),
            'enrollment_no' => Yii::t('app', 'Enrollment No'),
            'name' => Yii::t('app', 'Name'),
            'father_name' => Yii::t('app', 'Father Name'),
            'mother_name' => Yii::t('app', 'Mother Name'),
            'guardian_name' => Yii::t('app', 'Guardian Name'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'gender' => Yii::t('app', 'Gender'),
            'aadhaar_number' => Yii::t('app', 'Aadhaar Number'),
            'social_class_id' => Yii::t('app', 'Social Class ID'),
            'religion_id' => Yii::t('app', 'Religion ID'),
            'previous_qualification' => Yii::t('app', 'Previous Qualification'),
            'pay_status' => Yii::t('app', 'Pay Status'),
            'application_status' => Yii::t('app', 'Application Status'),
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
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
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
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getObeStudentAddresses()
    {
        return $this->hasMany(ObeStudentAddress::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getObeStudentSubjects()
    {
        return $this->hasMany(ObeStudentSubject::className(), ['student_id' => 'id']);
    }
}
