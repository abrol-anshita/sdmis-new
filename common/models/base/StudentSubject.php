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
 * @property int $is_tma
 * @property int $created_on
 * @property int $modified_on
 * @property int $created_by
 * @property int $modified_by
 * @property int $is_transfer_of_credit
 * @property double $transfer_of_credit_theory_mark
 * @property double $transfer_of_credit_practical_mark
 * @property int $transfer_of_credit_status
 * @property int $tma_marks
 * @property int $tma_revised_marks
 * @property int $tma_status
 *
 * @property Subject $subjectCode
 * @property CourseGroup $courseGroup
 * @property Student $student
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
            [['student_id', 'subject_code', 'result', 'course_group_id', 'is_tma', 'created_on', 'modified_on', 'created_by', 'modified_by', 'is_transfer_of_credit', 'transfer_of_credit_status', 'tma_marks', 'tma_revised_marks', 'tma_status'], 'integer'],
            [['transfer_of_credit_theory_mark', 'transfer_of_credit_practical_mark'], 'number'],
            [['student_id', 'subject_code'], 'unique', 'targetAttribute' => ['student_id', 'subject_code']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::className(), 'targetAttribute' => ['course_group_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'student_id' => Yii::t('app', 'Student ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'result' => Yii::t('app', 'Result'),
            'course_group_id' => Yii::t('app', 'Course Group ID'),
            'is_tma' => Yii::t('app', 'Is Tma'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'is_transfer_of_credit' => Yii::t('app', 'Is Transfer Of Credit'),
            'transfer_of_credit_theory_mark' => Yii::t('app', 'Transfer Of Credit Theory Mark'),
            'transfer_of_credit_practical_mark' => Yii::t('app', 'Transfer Of Credit Practical Mark'),
            'transfer_of_credit_status' => Yii::t('app', 'Transfer Of Credit Status'),
            'tma_marks' => Yii::t('app', 'Tma Marks'),
            'tma_revised_marks' => Yii::t('app', 'Tma Revised Marks'),
            'tma_status' => Yii::t('app', 'Tma Status'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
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
}
