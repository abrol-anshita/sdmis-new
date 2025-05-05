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
 * @property int|null $is_result
 * @property string|null $result_val
 * @property int|null $is_sub_exam_attempt
 * @property string|null $unfair_tag
 * @property string|null $comments
 *
 * @property Result $result
 * @property Subject $subjectCode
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
            [['result_id', 'subject_code', 'theory_marks', 'practical_marks', 'tma_marks', 'total_marks', 'is_result', 'is_sub_exam_attempt'], 'integer'],
            [['result_val', 'unfair_tag'], 'string', 'max' => 10],
            [['comments'], 'string', 'max' => 255],
            [['result_id', 'subject_code'], 'unique', 'targetAttribute' => ['result_id', 'subject_code']],
            [['result_id'], 'exist', 'skipOnError' => true, 'targetClass' => Result::class, 'targetAttribute' => ['result_id' => 'id']],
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
            'result_id' => 'Result ID',
            'subject_code' => 'Subject Code',
            'theory_marks' => 'Theory Marks',
            'practical_marks' => 'Practical Marks',
            'tma_marks' => 'Tma Marks',
            'total_marks' => 'Total Marks',
            'is_result' => 'Is Result',
            'result_val' => 'Result Val',
            'is_sub_exam_attempt' => 'Is Sub Exam Attempt',
            'unfair_tag' => 'Unfair Tag',
            'comments' => 'Comments',
        ];
    }

    /**
     * Gets query for [[Result]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResult()
    {
        return $this->hasOne(Result::class, ['id' => 'result_id']);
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
