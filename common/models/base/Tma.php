<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "tma".
 *
 * @property int $id
 * @property string $guid
 * @property int $academic_year_code
 * @property int $subject_code
 * @property int|null $medium_code
 * @property int|null $media_id
 * @property float|null $weightage_marks
 * @property int|null $is_verified
 * @property int|null $is_active
 * @property int $is_deleted
 * @property int $created_by
 * @property int|null $created_on
 *
 * @property AcademicYear $academicYearCode
 * @property User $createdBy
 * @property Media $media
 * @property Medium $mediumCode
 * @property Subject $subjectCode
 */
class Tma extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tma';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'academic_year_code', 'subject_code', 'created_by'], 'required'],
            [['academic_year_code', 'subject_code', 'medium_code', 'media_id', 'is_verified', 'is_active', 'is_deleted', 'created_by', 'created_on'], 'integer'],
            [['weightage_marks'], 'number'],
            [['guid'], 'string', 'max' => 36],
            [['guid'], 'unique'],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::class, 'targetAttribute' => ['academic_year_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::class, 'targetAttribute' => ['media_id' => 'id']],
            [['medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::class, 'targetAttribute' => ['medium_code' => 'code']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::class, 'targetAttribute' => ['subject_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'academic_year_code' => 'Academic Year Code',
            'subject_code' => 'Subject Code',
            'medium_code' => 'Medium Code',
            'media_id' => 'Media ID',
            'weightage_marks' => 'Weightage Marks',
            'is_verified' => 'Is Verified',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[AcademicYearCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::class, ['code' => 'academic_year_code']);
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
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::class, ['id' => 'media_id']);
    }

    /**
     * Gets query for [[MediumCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMediumCode()
    {
        return $this->hasOne(Medium::class, ['code' => 'medium_code']);
    }

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::class, ['code' => 'subject_code']);
    }
}
