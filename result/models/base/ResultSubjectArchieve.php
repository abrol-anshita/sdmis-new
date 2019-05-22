<?php

namespace result\models\base;

use Yii;

/**
 * This is the model class for table "result_subject_archieve".
 *
 * @property int $id
 * @property int $result_id
 * @property int $subject_code
 * @property int $theory_marks
 * @property int $practical_marks
 * @property int $tma_marks
 * @property int $total_marks
 * @property int $is_result
 * @property int $is_sub_exam_attempt
 *
 * @property ResultArchieve $result
 * @property Subject $subjectCode
 */
class ResultSubjectArchieve extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_subject_archieve';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['result_id', 'subject_code'], 'required'],
            [['result_id', 'subject_code', 'theory_marks', 'practical_marks', 'tma_marks', 'total_marks', 'is_result', 'is_sub_exam_attempt'], 'integer'],
            [['result_id', 'subject_code'], 'unique', 'targetAttribute' => ['result_id', 'subject_code']],
            [['result_id'], 'exist', 'skipOnError' => true, 'targetClass' => ResultArchieve::className(), 'targetAttribute' => ['result_id' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'result_id' => Yii::t('app', 'Result ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'theory_marks' => Yii::t('app', 'Theory Marks'),
            'practical_marks' => Yii::t('app', 'Practical Marks'),
            'tma_marks' => Yii::t('app', 'Tma Marks'),
            'total_marks' => Yii::t('app', 'Total Marks'),
            'is_result' => Yii::t('app', 'Is Result'),
            'is_sub_exam_attempt' => Yii::t('app', 'Is Sub Exam Attempt'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResult()
    {
        return $this->hasOne(ResultArchieve::className(), ['id' => 'result_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
