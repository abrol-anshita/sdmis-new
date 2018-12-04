<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_on_demand".
 *
 * @property int $id
 * @property int $exam_center_code
 * @property int $student_id
 * @property int $subject_code
 * @property string $proposed_date
 * @property string $confirm_date
 * @property string $attendance
 * @property int $qr_attendance
 * @property int $unfair_type
 * @property string $remarks
 * @property int $created_on
 * @property int $modified_on
 *
 * @property ExamCenter $examCenterCode
 * @property Student $student
 * @property Subject $subjectCode
 */
class ExamOnDemand extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_on_demand';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_center_code', 'student_id', 'subject_code'], 'required'],
            [['exam_center_code', 'student_id', 'subject_code', 'qr_attendance', 'unfair_type', 'created_on', 'modified_on'], 'integer'],
            [['proposed_date', 'confirm_date'], 'safe'],
            [['attendance'], 'string'],
            [['remarks'], 'string', 'max' => 255],
            [['exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::className(), 'targetAttribute' => ['exam_center_code' => 'code']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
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
            'exam_center_code' => Yii::t('app', 'Exam Center Code'),
            'student_id' => Yii::t('app', 'Student ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'proposed_date' => Yii::t('app', 'Proposed Date'),
            'confirm_date' => Yii::t('app', 'Confirm Date'),
            'attendance' => Yii::t('app', 'Attendance'),
            'qr_attendance' => Yii::t('app', 'Qr Attendance'),
            'unfair_type' => Yii::t('app', 'Unfair Type'),
            'remarks' => Yii::t('app', 'Remarks'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCode()
    {
        return $this->hasOne(ExamCenter::className(), ['code' => 'exam_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
