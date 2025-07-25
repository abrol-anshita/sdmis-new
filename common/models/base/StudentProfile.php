<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_profile".
 *
 * @property int $id
 * @property int $student_id
 * @property int $last_login
 * @property string|null $agniveer_batch_id
 * @property int $karnataka_sync
 * @property int|null $orphan_id
 * @property string|null $guardian_name
 * @property int|null $disadvantage_group_id
 * @property int|null $mother_tongue_id
 * @property int|null $nationality_id
 * @property int|null $religion_id
 * @property int|null $father_edu_qualification_id
 * @property int|null $mother_edu_qualification_id
 * @property int|null $residence_place_id
 * @property int|null $geographical_area_id
 * @property int|null $employment_id
 * @property int|null $extra_curricular_id
 * @property int|null $annual_family_income_id
 * @property int|null $economically_backward_class_id
 * @property int $is_books_sent
 * @property int|null $is_books_received
 * @property string|null $books_received_response_date
 * @property string|null $publisher_download_date
 * @property string|null $publishers_comments
 * @property string|null $dispatch_date
 * @property string|null $book_status
 * @property string|null $post_office
 * @property string|null $tracking_no
 * @property int $is_nta
 * @property string|null $nta_application_no
 * @property int|null $tp_id
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property ListType $annualFamilyIncome
 * @property ListType $disadvantageGroup
 * @property ListType $economicallyBackwardClass
 * @property ListType $employment
 * @property ListType $extraCurricular
 * @property ListType $fatherEduQualification
 * @property ListType $geographicalArea
 * @property ListType $motherEduQualification
 * @property ListType $motherTongue
 * @property ListType $nationality
 * @property ListType $orphan
 * @property ListType $religion
 * @property ListType $residencePlace
 * @property Student $student
 */
class StudentProfile extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_profile';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'last_login'], 'required'],
            [['student_id', 'last_login', 'karnataka_sync', 'orphan_id', 'disadvantage_group_id', 'mother_tongue_id', 'nationality_id', 'religion_id', 'father_edu_qualification_id', 'mother_edu_qualification_id', 'residence_place_id', 'geographical_area_id', 'employment_id', 'extra_curricular_id', 'annual_family_income_id', 'economically_backward_class_id', 'is_books_sent', 'is_books_received', 'is_nta', 'tp_id', 'created_on', 'modified_on'], 'integer'],
            [['books_received_response_date', 'publisher_download_date', 'dispatch_date'], 'safe'],
            [['agniveer_batch_id'], 'string', 'max' => 20],
            [['guardian_name'], 'string', 'max' => 255],
            [['publishers_comments'], 'string', 'max' => 200],
            [['book_status', 'post_office', 'tracking_no'], 'string', 'max' => 100],
            [['nta_application_no'], 'string', 'max' => 12],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::class, 'targetAttribute' => ['student_id' => 'id']],
            [['annual_family_income_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['annual_family_income_id' => 'id']],
            [['disadvantage_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['disadvantage_group_id' => 'id']],
            [['economically_backward_class_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['economically_backward_class_id' => 'id']],
            [['employment_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['employment_id' => 'id']],
            [['extra_curricular_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['extra_curricular_id' => 'id']],
            [['father_edu_qualification_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['father_edu_qualification_id' => 'id']],
            [['geographical_area_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['geographical_area_id' => 'id']],
            [['mother_edu_qualification_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['mother_edu_qualification_id' => 'id']],
            [['mother_tongue_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['mother_tongue_id' => 'id']],
            [['nationality_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['nationality_id' => 'id']],
            [['orphan_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['orphan_id' => 'id']],
            [['religion_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['religion_id' => 'id']],
            [['residence_place_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['residence_place_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'student_id' => 'Student ID',
            'last_login' => 'Last Login',
            'agniveer_batch_id' => 'Agniveer Batch ID',
            'karnataka_sync' => 'Karnataka Sync',
            'orphan_id' => 'Orphan ID',
            'guardian_name' => 'Guardian Name',
            'disadvantage_group_id' => 'Disadvantage Group ID',
            'mother_tongue_id' => 'Mother Tongue ID',
            'nationality_id' => 'Nationality ID',
            'religion_id' => 'Religion ID',
            'father_edu_qualification_id' => 'Father Edu Qualification ID',
            'mother_edu_qualification_id' => 'Mother Edu Qualification ID',
            'residence_place_id' => 'Residence Place ID',
            'geographical_area_id' => 'Geographical Area ID',
            'employment_id' => 'Employment ID',
            'extra_curricular_id' => 'Extra Curricular ID',
            'annual_family_income_id' => 'Annual Family Income ID',
            'economically_backward_class_id' => 'Economically Backward Class ID',
            'is_books_sent' => 'Is Books Sent',
            'is_books_received' => 'Is Books Received',
            'books_received_response_date' => 'Books Received Response Date',
            'publisher_download_date' => 'Publisher Download Date',
            'publishers_comments' => 'Publishers Comments',
            'dispatch_date' => 'Dispatch Date',
            'book_status' => 'Book Status',
            'post_office' => 'Post Office',
            'tracking_no' => 'Tracking No',
            'is_nta' => 'Is Nta',
            'nta_application_no' => 'Nta Application No',
            'tp_id' => 'Tp ID',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[AnnualFamilyIncome]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAnnualFamilyIncome()
    {
        return $this->hasOne(ListType::class, ['id' => 'annual_family_income_id']);
    }

    /**
     * Gets query for [[DisadvantageGroup]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisadvantageGroup()
    {
        return $this->hasOne(ListType::class, ['id' => 'disadvantage_group_id']);
    }

    /**
     * Gets query for [[EconomicallyBackwardClass]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEconomicallyBackwardClass()
    {
        return $this->hasOne(ListType::class, ['id' => 'economically_backward_class_id']);
    }

    /**
     * Gets query for [[Employment]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployment()
    {
        return $this->hasOne(ListType::class, ['id' => 'employment_id']);
    }

    /**
     * Gets query for [[ExtraCurricular]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExtraCurricular()
    {
        return $this->hasOne(ListType::class, ['id' => 'extra_curricular_id']);
    }

    /**
     * Gets query for [[FatherEduQualification]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFatherEduQualification()
    {
        return $this->hasOne(ListType::class, ['id' => 'father_edu_qualification_id']);
    }

    /**
     * Gets query for [[GeographicalArea]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGeographicalArea()
    {
        return $this->hasOne(ListType::class, ['id' => 'geographical_area_id']);
    }

    /**
     * Gets query for [[MotherEduQualification]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMotherEduQualification()
    {
        return $this->hasOne(ListType::class, ['id' => 'mother_edu_qualification_id']);
    }

    /**
     * Gets query for [[MotherTongue]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMotherTongue()
    {
        return $this->hasOne(ListType::class, ['id' => 'mother_tongue_id']);
    }

    /**
     * Gets query for [[Nationality]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNationality()
    {
        return $this->hasOne(ListType::class, ['id' => 'nationality_id']);
    }

    /**
     * Gets query for [[Orphan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrphan()
    {
        return $this->hasOne(ListType::class, ['id' => 'orphan_id']);
    }

    /**
     * Gets query for [[Religion]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReligion()
    {
        return $this->hasOne(ListType::class, ['id' => 'religion_id']);
    }

    /**
     * Gets query for [[ResidencePlace]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResidencePlace()
    {
        return $this->hasOne(ListType::class, ['id' => 'residence_place_id']);
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::class, ['id' => 'student_id']);
    }
}
