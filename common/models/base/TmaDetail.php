<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "tma_detail".
 *
 * @property int $id
 * @property int $academic_year_code
 * @property int $subject_code
 * @property int $question_no
 * @property float $max_marks
 * @property int|null $status
 * @property int $created_by
 * @property int|null $created_on
 *
 * @property AcademicYear $academicYearCode
 * @property User $createdBy
 * @property Subject $subjectCode
 */
class TmaDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tma_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['academic_year_code', 'subject_code', 'question_no', 'max_marks', 'created_by'], 'required'],
            [['academic_year_code', 'subject_code', 'question_no', 'status', 'created_by', 'created_on'], 'integer'],
            [['max_marks'], 'number'],
            [['academic_year_code', 'subject_code', 'question_no'], 'unique', 'targetAttribute' => ['academic_year_code', 'subject_code', 'question_no']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::class, 'targetAttribute' => ['academic_year_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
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
            'academic_year_code' => 'Academic Year Code',
            'subject_code' => 'Subject Code',
            'question_no' => 'Question No',
            'max_marks' => 'Max Marks',
            'status' => 'Status',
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
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::class, ['code' => 'subject_code']);
    }
}
