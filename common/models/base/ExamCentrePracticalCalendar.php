<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_centre_practical_calendar".
 *
 * @property int $id
 * @property int $exam_centre_code
 * @property int $subject_code
 * @property string $date
 * @property int $seats_available
 * @property int $seats_consume
 * @property int|null $created_by
 * @property int|null $created_on
 *
 * @property User $createdBy
 * @property ExamCentrePractical $examCentreCode
 * @property Subject $subjectCode
 */
class ExamCentrePracticalCalendar extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_centre_practical_calendar';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_centre_code', 'subject_code', 'date', 'seats_available'], 'required'],
            [['exam_centre_code', 'subject_code', 'seats_available', 'seats_consume', 'created_by', 'created_on'], 'integer'],
            [['date'], 'safe'],
            [['exam_centre_code', 'date'], 'unique', 'targetAttribute' => ['exam_centre_code', 'date']],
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
            'date' => 'Date',
            'seats_available' => 'Seats Available',
            'seats_consume' => 'Seats Consume',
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
