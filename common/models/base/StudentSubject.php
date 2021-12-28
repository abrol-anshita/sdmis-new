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
 * @property int|null $is_tma
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $is_transfer_of_credit
 * @property float|null $transfer_of_credit_theory_mark
 * @property float|null $transfer_of_credit_practical_mark
 * @property int|null $transfer_of_credit_status
 * @property int|null $tma_media_id
 * @property int|null $tma_marks
 * @property int|null $tma_revised_marks
 * @property int|null $is_tma_checked
 * @property int $tma_status
 * @property int|null $tma_received
 *
 * @property CourseGroup $courseGroup
 * @property Student $student
 * @property Subject $subjectCode
 * @property Media $tmaMedia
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
            [['student_id', 'subject_code', 'result', 'course_group_id', 'is_tma', 'created_on', 'modified_on', 'created_by', 'modified_by', 'is_transfer_of_credit', 'transfer_of_credit_status', 'tma_media_id', 'tma_marks', 'tma_revised_marks', 'is_tma_checked', 'tma_status', 'tma_received'], 'integer'],
            [['transfer_of_credit_theory_mark', 'transfer_of_credit_practical_mark'], 'number'],
            [['student_id', 'subject_code'], 'unique', 'targetAttribute' => ['student_id', 'subject_code']],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::className(), 'targetAttribute' => ['course_group_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
            [['tma_media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['tma_media_id' => 'id']],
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
            'is_tma' => 'Is Tma',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'is_transfer_of_credit' => 'Is Transfer Of Credit',
            'transfer_of_credit_theory_mark' => 'Transfer Of Credit Theory Mark',
            'transfer_of_credit_practical_mark' => 'Transfer Of Credit Practical Mark',
            'transfer_of_credit_status' => 'Transfer Of Credit Status',
            'tma_media_id' => 'Tma Media ID',
            'tma_marks' => 'Tma Marks',
            'tma_revised_marks' => 'Tma Revised Marks',
            'is_tma_checked' => 'Is Tma Checked',
            'tma_status' => 'Tma Status',
            'tma_received' => 'Tma Received',
        ];
    }

    /**
     * Gets query for [[CourseGroup]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroup()
    {
        return $this->hasOne(CourseGroup::className(), ['id' => 'course_group_id']);
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }

    /**
     * Gets query for [[TmaMedia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTmaMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'tma_media_id']);
    }
}
