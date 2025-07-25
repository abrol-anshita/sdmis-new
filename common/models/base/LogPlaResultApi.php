<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_pla_result_api".
 *
 * @property int $id
 * @property string|null $nic_result_id
 * @property string|null $learner_id
 * @property string|null $enrollment_no
 * @property string|null $mhtno
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $father_name
 * @property string|null $mother_name
 * @property int|null $age
 * @property string|null $gender
 * @property string|null $social_category
 * @property string|null $profession
 * @property string|null $udise_code
 * @property string|null $state
 * @property string|null $district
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
 * @property string|null $result
 * @property string|null $result_date
 * @property int|null $status
 * @property string|null $discrepancy_details
 * @property string|null $nic_api_error
 * @property int|null $created_on
 * @property int|null $nios_state_code
 * @property int|null $nios_district_code
 *
 * @property District $niosStateCode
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
            [['nic_result_id', 'learner_id', 'enrollment_no', 'mhtno', 'first_name', 'last_name', 'father_name', 'mother_name', 'age', 'gender', 'social_category', 'profession', 'udise_code', 'state', 'district', 'mobile', 'exam_id', 'exam_title', 'exam_date', 'financial_year', 'total_marks', 'marks_status', 'status_key', 'reading', 'writing', 'numeracy', 'reading_grace_mark', 'writing_grace_mark', 'numeracy_grace_mark', 'exam_year', 'exam_month', 'result', 'result_date', 'discrepancy_details', 'nic_api_error', 'created_on', 'nios_state_code', 'nios_district_code'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 0],
            [['age', 'exam_year', 'exam_month', 'status', 'created_on', 'nios_state_code', 'nios_district_code'], 'integer'],
            [['total_marks', 'reading', 'writing', 'numeracy', 'reading_grace_mark', 'writing_grace_mark', 'numeracy_grace_mark'], 'number'],
            [['result_date'], 'safe'],
            [['nic_result_id', 'learner_id', 'first_name', 'last_name', 'father_name', 'mother_name', 'gender', 'social_category', 'profession', 'state', 'district', 'mobile', 'exam_id', 'exam_title', 'exam_date', 'financial_year', 'marks_status', 'status_key'], 'string', 'max' => 100],
            [['enrollment_no', 'result'], 'string', 'max' => 50],
            [['mhtno'], 'string', 'max' => 20],
            [['udise_code'], 'string', 'max' => 11],
            [['discrepancy_details', 'nic_api_error'], 'string', 'max' => 512],
            [['nios_state_code', 'nios_district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::class, 'targetAttribute' => ['nios_state_code' => 'state_code', 'nios_district_code' => 'code']],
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
            'enrollment_no' => 'Enrollment No',
            'mhtno' => 'Mhtno',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'father_name' => 'Father Name',
            'mother_name' => 'Mother Name',
            'age' => 'Age',
            'gender' => 'Gender',
            'social_category' => 'Social Category',
            'profession' => 'Profession',
            'udise_code' => 'Udise Code',
            'state' => 'State',
            'district' => 'District',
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
            'result' => 'Result',
            'result_date' => 'Result Date',
            'status' => 'Status',
            'discrepancy_details' => 'Discrepancy Details',
            'nic_api_error' => 'Nic Api Error',
            'created_on' => 'Created On',
            'nios_state_code' => 'Nios State Code',
            'nios_district_code' => 'Nios District Code',
        ];
    }

    /**
     * Gets query for [[NiosStateCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNiosStateCode()
    {
        return $this->hasOne(District::class, ['state_code' => 'nios_state_code', 'code' => 'nios_district_code']);
    }

}
