<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject_expert".
 *
 * @property int $id
 * @property int $user_id
 * @property string $guid
 * @property string|null $application_no
 * @property int|null $regional_code
 * @property int|null $study_center_id
 * @property string $name
 * @property string $designation
 * @property string $date_of_birth
 * @property int $gender
 * @property int|null $level
 * @property int|null $aadhaar_no
 * @property int|null $is_working
 * @property string|null $retirement_date
 * @property int|null $experience_year
 * @property int|null $application_status
 * @property int $is_email_verified
 * @property int $is_mobile_verified
 * @property int|null $same_as_permanent
 * @property int $form_step
 * @property int $status
 * @property int $is_deleted
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property int|null $created_by
 * @property int|null $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Regional $regionalCode
 * @property StudyCenter $studyCenter
 * @property SubjectExpertAddress[] $subjectExpertAddresses
 * @property SubjectExpertApplication[] $subjectExpertApplications
 * @property SubjectExpertDetail[] $subjectExpertDetails
 * @property SubjectExpertDocument[] $subjectExpertDocuments
 * @property SubjectExpertEmployment[] $subjectExpertEmployments
 * @property SubjectExpertQualification[] $subjectExpertQualifications
 * @property SubjectExpertSubject[] $subjectExpertSubjects
 * @property SubjectExpertYear[] $subjectExpertYears
 * @property User $user
 */
class SubjectExpert extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subject_expert';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'guid', 'name', 'designation', 'date_of_birth', 'gender'], 'required'],
            [['user_id', 'regional_code', 'study_center_id', 'gender', 'level', 'aadhaar_no', 'is_working', 'experience_year', 'application_status', 'is_email_verified', 'is_mobile_verified', 'same_as_permanent', 'form_step', 'status', 'is_deleted', 'created_on', 'modified_on', 'created_by', 'modified_by'], 'integer'],
            [['date_of_birth', 'retirement_date'], 'safe'],
            [['guid'], 'string', 'max' => 36],
            [['application_no'], 'string', 'max' => 16],
            [['name', 'designation'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['user_id'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'guid' => 'Guid',
            'application_no' => 'Application No',
            'regional_code' => 'Regional Code',
            'study_center_id' => 'Study Center ID',
            'name' => 'Name',
            'designation' => 'Designation',
            'date_of_birth' => 'Date Of Birth',
            'gender' => 'Gender',
            'level' => 'Level',
            'aadhaar_no' => 'Aadhaar No',
            'is_working' => 'Is Working',
            'retirement_date' => 'Retirement Date',
            'experience_year' => 'Experience Year',
            'application_status' => 'Application Status',
            'is_email_verified' => 'Is Email Verified',
            'is_mobile_verified' => 'Is Mobile Verified',
            'same_as_permanent' => 'Same As Permanent',
            'form_step' => 'Form Step',
            'status' => 'Status',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
        ];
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
     * Gets query for [[StudyCenter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }

    /**
     * Gets query for [[SubjectExpertAddresses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertAddresses()
    {
        return $this->hasMany(SubjectExpertAddress::className(), ['subject_expert_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpertApplications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertApplications()
    {
        return $this->hasMany(SubjectExpertApplication::className(), ['subject_expert_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpertDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertDetails()
    {
        return $this->hasMany(SubjectExpertDetail::className(), ['subject_expert_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpertDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertDocuments()
    {
        return $this->hasMany(SubjectExpertDocument::className(), ['subject_expert_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpertEmployments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertEmployments()
    {
        return $this->hasMany(SubjectExpertEmployment::className(), ['subject_expert_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpertQualifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertQualifications()
    {
        return $this->hasMany(SubjectExpertQualification::className(), ['subject_expert_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpertSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertSubjects()
    {
        return $this->hasMany(SubjectExpertSubject::className(), ['subject_expert_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectExpertYears]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertYears()
    {
        return $this->hasMany(SubjectExpertYear::className(), ['subject_expert_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
