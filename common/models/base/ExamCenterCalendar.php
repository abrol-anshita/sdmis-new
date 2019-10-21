<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_center_calendar".
 *
 * @property int $exam_center_code
 * @property string $date
 * @property int $seats_available
 * @property int $seats_consume
 * @property int $created_by
 * @property int $created_on
 *
 * @property User $createdBy
 * @property ExamCenter $examCenterCode
 * @property ExamOnDemand[] $examOnDemands
 * @property ExamOnDemand[] $examOnDemands0
 */
class ExamCenterCalendar extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_center_calendar';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_center_code', 'date', 'seats_available'], 'required'],
            [['exam_center_code', 'seats_available', 'seats_consume', 'created_by', 'created_on'], 'integer'],
            [['date'], 'safe'],
            [['exam_center_code', 'date'], 'unique', 'targetAttribute' => ['exam_center_code', 'date']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::className(), 'targetAttribute' => ['exam_center_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'exam_center_code' => Yii::t('app', 'Exam Center Code'),
            'date' => Yii::t('app', 'Date'),
            'seats_available' => Yii::t('app', 'Seats Available'),
            'seats_consume' => Yii::t('app', 'Seats Consume'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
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
    public function getExamCenterCode()
    {
        return $this->hasOne(ExamCenter::className(), ['code' => 'exam_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::className(), ['confirm_date' => 'date', 'exam_center_code' => 'exam_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands0()
    {
        return $this->hasMany(ExamOnDemand::className(), ['proposed_date' => 'date', 'exam_center_code' => 'exam_center_code']);
    }
}
