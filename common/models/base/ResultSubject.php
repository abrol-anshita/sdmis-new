<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_subject".
 *
 * @property int $id
 * @property int $result_id
 * @property int $subject_code
 * @property int $Theory_marks
 * @property int $Practical_marks
 * @property int $tma_marks
 * @property int $total_marks
 * @property int $is_result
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
            [['result_id', 'subject_code', 'Theory_marks', 'Practical_marks', 'tma_marks', 'total_marks', 'is_result'], 'integer'],
            [['result_id', 'subject_code'], 'unique', 'targetAttribute' => ['result_id', 'subject_code']],
            [['result_id'], 'exist', 'skipOnError' => true, 'targetClass' => Result::className(), 'targetAttribute' => ['result_id' => 'id']],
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
            'Theory_marks' => Yii::t('app', 'Theory Marks'),
            'Practical_marks' => Yii::t('app', 'Practical Marks'),
            'tma_marks' => Yii::t('app', 'Tma Marks'),
            'total_marks' => Yii::t('app', 'Total Marks'),
            'is_result' => Yii::t('app', 'Is Result'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResult()
    {
        return $this->hasOne(Result::className(), ['id' => 'result_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
