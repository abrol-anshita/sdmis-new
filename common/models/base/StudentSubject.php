<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_subject".
 *
 * @property int $student_id
 * @property int $subject_code
 * @property int $result
 * @property int $course_group_id
 * @property int $is_transfer_of_credit
 * @property double $transfer_of_credit_theory_mark
 * @property double $transfer_of_credit_practical_mark
 * @property int $transfer_of_credit_status
 * @property int $tma_marks
 * @property int $tma_revised_marks
 * @property int $tma_status
 * @property int $created_on
 * @property int $modified_on
 * @property int $created_by
 * @property int $modified_by
 * @property int $is_tma
 *
 * @property CourseGroup $courseGroup
 * @property Student $student
 * @property Subject $subjectCode
 */
class StudentSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'subject_code', 'course_group_id'], 'required'],
            [['student_id', 'subject_code', 'result', 'course_group_id', 'is_transfer_of_credit', 'transfer_of_credit_status', 'tma_marks', 'tma_revised_marks', 'tma_status', 'created_on', 'modified_on', 'created_by', 'modified_by', 'is_tma'], 'integer'],
            [['transfer_of_credit_theory_mark', 'transfer_of_credit_practical_mark'], 'number'],
            [['student_id', 'subject_code'], 'unique', 'targetAttribute' => ['student_id', 'subject_code']],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::className(), 'targetAttribute' => ['course_group_id' => 'id']],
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
            'student_id' => 'Student ID',
            'subject_code' => 'Subject Code',
            'result' => 'Result',
            'course_group_id' => 'Course Group ID',
            'is_transfer_of_credit' => 'Is Transfer Of Credit',
            'transfer_of_credit_theory_mark' => 'Transfer Of Credit Theory Mark',
            'transfer_of_credit_practical_mark' => 'Transfer Of Credit Practical Mark',
            'transfer_of_credit_status' => 'Transfer Of Credit Status',
            'tma_marks' => 'Tma Marks',
            'tma_revised_marks' => 'Tma Revised Marks',
            'tma_status' => 'Tma Status',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'is_tma' => 'Is Tma',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroup()
    {
        return $this->hasOne(CourseGroup::className(), ['id' => 'course_group_id']);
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
