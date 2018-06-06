<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_center_calendar".
 *
 * @property int $exam_center_id
 * @property string $date
 * @property int $created_by
 * @property int $created_on
 *
 * @property ExamCenter $examCenter
 * @property User $createdBy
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
            [['exam_center_id', 'created_by', 'created_on'], 'integer'],
            [['date'], 'safe'],
            [['exam_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::className(), 'targetAttribute' => ['exam_center_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'exam_center_id' => Yii::t('app', 'Exam Center ID'),
            'date' => Yii::t('app', 'Date'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenter()
    {
        return $this->hasOne(ExamCenter::className(), ['id' => 'exam_center_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }
}
