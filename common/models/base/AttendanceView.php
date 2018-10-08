<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "datesheet_attendance_master_view".
 *
 * @property int $regional_code
 * @property int $public_exam_center
 * @property int $public_sub_exam_center
 * @property int $subject_code
 * @property string $exam_date
 * @property int $total_students
 * @property int $total_present
 * @property int $total_absent
 * @property int $total_unfair
 */
class AttendanceView extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'datesheet_attendance_master_view';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['regional_code', 'public_exam_center', 'exam_date'], 'required'],
            [['regional_code', 'public_exam_center', 'public_sub_exam_center', 'subject_code', 'total_students', 'total_present', 'total_absent', 'total_unfair'], 'integer'],
            [['exam_date'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'regional_code' => 'Regional Code',
            'public_exam_center' => 'Public Exam Center',
            'public_sub_exam_center' => 'Public Sub Exam Center',
            'subject_code' => 'Subject Code',
            'exam_date' => 'Exam Date',
            'total_students' => 'Total Students',
            'total_present' => 'Total Present',
            'total_absent' => 'Total Absent',
            'total_unfair' => 'Total Unfair',
        ];
    }
}
