<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "test_exam_subject_fee".
 *
 * @property int $student_id
 * @property int $exam_subjects
 * @property string $paid_entries
 * @property string $un_paid_entries
 * @property string $total_entries
 * @property int $paid_subjects
 * @property int $unpaid_subjects
 * @property int $status
 */
class TestExamSubjectFee extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'test_exam_subject_fee';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id'], 'required'],
            [['student_id', 'exam_subjects', 'paid_entries', 'un_paid_entries', 'total_entries', 'paid_subjects', 'unpaid_subjects', 'status'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'student_id' => Yii::t('app', 'Student ID'),
            'exam_subjects' => Yii::t('app', 'Exam Subjects'),
            'paid_entries' => Yii::t('app', 'Paid Entries'),
            'un_paid_entries' => Yii::t('app', 'Un Paid Entries'),
            'total_entries' => Yii::t('app', 'Total Entries'),
            'paid_subjects' => Yii::t('app', 'Paid Subjects'),
            'unpaid_subjects' => Yii::t('app', 'Unpaid Subjects'),
            'status' => Yii::t('app', 'Status'),
        ];
    }
}
