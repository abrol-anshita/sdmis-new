<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_subject".
 *
 * @property int $id
 * @property int $result_id
 * @property int $subject_code
 * @property int|null $theory_marks
 * @property int|null $practical_marks
 * @property int|null $tma_marks
 * @property int|null $total_marks
 * @property string|null $is_result
 * @property int|null $is_sub_exam_attempt
 */
class ResultSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['result_id', 'subject_code'], 'required'],
            [['result_id', 'subject_code', 'theory_marks', 'practical_marks', 'tma_marks', 'total_marks', 'is_sub_exam_attempt'], 'integer'],
            [['is_result'], 'string', 'max' => 16],
            [['result_id', 'subject_code'], 'unique', 'targetAttribute' => ['result_id', 'subject_code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'result_id' => 'Result ID',
            'subject_code' => 'Subject Code',
            'theory_marks' => 'Theory Marks',
            'practical_marks' => 'Practical Marks',
            'tma_marks' => 'Tma Marks',
            'total_marks' => 'Total Marks',
            'is_result' => 'Is Result',
            'is_sub_exam_attempt' => 'Is Sub Exam Attempt',
        ];
    }
}
