<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_subject".
 *
 * @property int $id
 * @property int $student_id
 * @property int $subject_code
 * @property int $result
 * @property int|null $is_appear
 * @property int $course_group_id
 * @property int|null $is_tma
 * @property int|null $is_transfer_of_credit
 * @property float|null $transfer_of_credit_theory_mark
 * @property float|null $transfer_of_credit_practical_mark
 * @property int|null $transfer_of_credit_status
 * @property int|null $tma_media_id
 * @property int|null $theory_marks
 * @property int|null $practical_marks
 * @property int|null $tma_marks
 * @property int|null $tma_revised_marks
 * @property float|null $tma_weightage_marks
 * @property int|null $is_tma_checked
 * @property int $tma_status
 * @property int|null $tma_received
 * @property int|null $tma_medium_code
 * @property int|null $tma_q1_mark
 * @property int|null $tma_q2_mark
 * @property int|null $tma_q3_mark
 * @property int|null $tma_q4_mark
 * @property int|null $tma_q5_mark
 * @property int|null $tma_q6_mark
 * @property int|null $tma_allocation_status
 * @property int|null $tma_evaluation_status
 * @property int|null $subject_expert_id
 * @property int|null $subject_expert_detail_id
 * @property string|null $tma_comments
 * @property string|null $tma_upload_date
 * @property string|null $tma_reupload_date
 * @property string|null $tma_allocated_date
 * @property string|null $tma_evaluation_date
 * @property int|null $is_tma_draft
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $awd_status
 * @property string|null $awd_comments
 * @property int|null $awd_status_on
 * @property int|null $awd_status_by
 * @property int|null $is_formative_fee
 * @property float|null $formative_mark
 *
 * @property CourseGroup $courseGroup
 * @property Student $student
 * @property Subject $subjectCode
 * @property SubjectExpert $subjectExpert
 * @property SubjectExpertDetail $subjectExpertDetail
 * @property Media $tmaMedia
 * @property Medium $tmaMediumCode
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
            [['student_id', 'subject_code', 'result', 'is_appear', 'course_group_id', 'is_tma', 'is_transfer_of_credit', 'transfer_of_credit_status', 'tma_media_id', 'theory_marks', 'practical_marks', 'tma_marks', 'tma_revised_marks', 'is_tma_checked', 'tma_status', 'tma_received', 'tma_medium_code', 'tma_q1_mark', 'tma_q2_mark', 'tma_q3_mark', 'tma_q4_mark', 'tma_q5_mark', 'tma_q6_mark', 'tma_allocation_status', 'tma_evaluation_status', 'subject_expert_id', 'subject_expert_detail_id', 'is_tma_draft', 'created_on', 'modified_on', 'created_by', 'modified_by', 'awd_status', 'awd_status_on', 'awd_status_by', 'is_formative_fee'], 'integer'],
            [['transfer_of_credit_theory_mark', 'transfer_of_credit_practical_mark', 'tma_weightage_marks', 'formative_mark'], 'number'],
            [['tma_upload_date', 'tma_reupload_date', 'tma_allocated_date', 'tma_evaluation_date'], 'safe'],
            [['tma_comments'], 'string', 'max' => 500],
            [['awd_comments'], 'string', 'max' => 255],
            [['student_id', 'subject_code'], 'unique', 'targetAttribute' => ['student_id', 'subject_code']],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::class, 'targetAttribute' => ['course_group_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::class, 'targetAttribute' => ['student_id' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::class, 'targetAttribute' => ['subject_code' => 'code']],
            [['subject_expert_detail_id'], 'exist', 'skipOnError' => true, 'targetClass' => SubjectExpertDetail::class, 'targetAttribute' => ['subject_expert_detail_id' => 'id']],
            [['subject_expert_id'], 'exist', 'skipOnError' => true, 'targetClass' => SubjectExpert::class, 'targetAttribute' => ['subject_expert_id' => 'id']],
            [['tma_media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::class, 'targetAttribute' => ['tma_media_id' => 'id']],
            [['tma_medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::class, 'targetAttribute' => ['tma_medium_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'student_id' => 'Student ID',
            'subject_code' => 'Subject Code',
            'result' => 'Result',
            'is_appear' => 'Is Appear',
            'course_group_id' => 'Course Group ID',
            'is_tma' => 'Is Tma',
            'is_transfer_of_credit' => 'Is Transfer Of Credit',
            'transfer_of_credit_theory_mark' => 'Transfer Of Credit Theory Mark',
            'transfer_of_credit_practical_mark' => 'Transfer Of Credit Practical Mark',
            'transfer_of_credit_status' => 'Transfer Of Credit Status',
            'tma_media_id' => 'Tma Media ID',
            'theory_marks' => 'Theory Marks',
            'practical_marks' => 'Practical Marks',
            'tma_marks' => 'Tma Marks',
            'tma_revised_marks' => 'Tma Revised Marks',
            'tma_weightage_marks' => 'Tma Weightage Marks',
            'is_tma_checked' => 'Is Tma Checked',
            'tma_status' => 'Tma Status',
            'tma_received' => 'Tma Received',
            'tma_medium_code' => 'Tma Medium Code',
            'tma_q1_mark' => 'Tma Q1 Mark',
            'tma_q2_mark' => 'Tma Q2 Mark',
            'tma_q3_mark' => 'Tma Q3 Mark',
            'tma_q4_mark' => 'Tma Q4 Mark',
            'tma_q5_mark' => 'Tma Q5 Mark',
            'tma_q6_mark' => 'Tma Q6 Mark',
            'tma_allocation_status' => 'Tma Allocation Status',
            'tma_evaluation_status' => 'Tma Evaluation Status',
            'subject_expert_id' => 'Subject Expert ID',
            'subject_expert_detail_id' => 'Subject Expert Detail ID',
            'tma_comments' => 'Tma Comments',
            'tma_upload_date' => 'Tma Upload Date',
            'tma_reupload_date' => 'Tma Reupload Date',
            'tma_allocated_date' => 'Tma Allocated Date',
            'tma_evaluation_date' => 'Tma Evaluation Date',
            'is_tma_draft' => 'Is Tma Draft',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'awd_status' => 'Awd Status',
            'awd_comments' => 'Awd Comments',
            'awd_status_on' => 'Awd Status On',
            'awd_status_by' => 'Awd Status By',
            'is_formative_fee' => 'Is Formative Fee',
            'formative_mark' => 'Formative Mark',
        ];
    }

    /**
     * Gets query for [[CourseGroup]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroup()
    {
        return $this->hasOne(CourseGroup::class, ['id' => 'course_group_id']);
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::class, ['id' => 'student_id']);
    }

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::class, ['code' => 'subject_code']);
    }

    /**
     * Gets query for [[SubjectExpert]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpert()
    {
        return $this->hasOne(SubjectExpert::class, ['id' => 'subject_expert_id']);
    }

    /**
     * Gets query for [[SubjectExpertDetail]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertDetail()
    {
        return $this->hasOne(SubjectExpertDetail::class, ['id' => 'subject_expert_detail_id']);
    }

    /**
     * Gets query for [[TmaMedia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTmaMedia()
    {
        return $this->hasOne(Media::class, ['id' => 'tma_media_id']);
    }

    /**
     * Gets query for [[TmaMediumCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTmaMediumCode()
    {
        return $this->hasOne(Medium::class, ['code' => 'tma_medium_code']);
    }
}
