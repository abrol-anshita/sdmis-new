<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_pla_result_api".
 *
 * @property int $id
 * @property string|null $nic_result_id
 * @property string|null $learner_id
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $mobile
 * @property string|null $exam_id
 * @property string|null $exam_title
 * @property string|null $exam_date
 * @property string|null $financial_year
 * @property float|null $total_marks
 * @property string|null $marks_status
 * @property string|null $status_key
 * @property float|null $reading
 * @property float|null $writing
 * @property float|null $numeracy
 * @property float|null $reading_grace_mark
 * @property float|null $writing_grace_mark
 * @property float|null $numeracy_grace_mark
 * @property int|null $exam_year
 * @property int|null $exam_month
 * @property string|null $result_date
 * @property int|null $created_on
 */
class LogPlaResultApi extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_pla_result_api';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['total_marks', 'reading', 'writing', 'numeracy', 'reading_grace_mark', 'writing_grace_mark', 'numeracy_grace_mark'], 'number'],
            [['exam_year', 'exam_month', 'created_on'], 'integer'],
            [['result_date'], 'safe'],
            [['nic_result_id', 'learner_id', 'first_name', 'last_name', 'mobile', 'exam_id', 'exam_title', 'exam_date', 'financial_year', 'marks_status', 'status_key'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nic_result_id' => 'Nic Result ID',
            'learner_id' => 'Learner ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'mobile' => 'Mobile',
            'exam_id' => 'Exam ID',
            'exam_title' => 'Exam Title',
            'exam_date' => 'Exam Date',
            'financial_year' => 'Financial Year',
            'total_marks' => 'Total Marks',
            'marks_status' => 'Marks Status',
            'status_key' => 'Status Key',
            'reading' => 'Reading',
            'writing' => 'Writing',
            'numeracy' => 'Numeracy',
            'reading_grace_mark' => 'Reading Grace Mark',
            'writing_grace_mark' => 'Writing Grace Mark',
            'numeracy_grace_mark' => 'Numeracy Grace Mark',
            'exam_year' => 'Exam Year',
            'exam_month' => 'Exam Month',
            'result_date' => 'Result Date',
            'created_on' => 'Created On',
        ];
    }
}
