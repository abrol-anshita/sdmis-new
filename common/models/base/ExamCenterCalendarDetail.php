<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_center_calendar_detail".
 *
 * @property int $id
 * @property int $exam_center_calendar_id
 * @property int $subject_code
 * @property int|null $created_on
 */
class ExamCenterCalendarDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_center_calendar_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_center_calendar_id', 'subject_code'], 'required'],
            [['exam_center_calendar_id', 'subject_code', 'created_on'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'exam_center_calendar_id' => 'Exam Center Calendar ID',
            'subject_code' => 'Subject Code',
            'created_on' => 'Created On',
        ];
    }
}
