<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_centre_practical_subject".
 *
 * @property int $id
 * @property int $exam_centre_code
 * @property int $subject_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $created_by
 * @property int|null $created_on
 *
 * @property User $createdBy
 * @property ExamCentrePractical $examCentreCode
 * @property Subject $subjectCode
 */
class ExamCentrePracticalSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_centre_practical_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_centre_code', 'subject_code'], 'required'],
            [['exam_centre_code', 'subject_code', 'is_active', 'is_deleted', 'created_by', 'created_on'], 'integer'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['exam_centre_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCentrePractical::className(), 'targetAttribute' => ['exam_centre_code' => 'code']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'exam_centre_code' => 'Exam Centre Code',
            'subject_code' => 'Subject Code',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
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
     * Gets query for [[ExamCentreCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentreCode()
    {
        return $this->hasOne(ExamCentrePractical::className(), ['code' => 'exam_centre_code']);
    }

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
