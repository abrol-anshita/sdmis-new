<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "st_exam_attendance".
 *
 * @property int $id
 * @property string $guid
 * @property int $academic_year_code
 * @property string $enrollment_no
 * @property int $exam_type
 * @property int $public_exam_center_code
 * @property int $public_sub_exam_center_code
 * @property int $course_code
 * @property int $stream_code
 * @property int $subject_code
 * @property string $exam_date
 * @property string $time_slot
 * @property string $attendance
 * @property int $qr_attendance
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 * @property string $student_name
 * @property int $p_code
 * @property int $s_code
 * @property int $is_overseas
 * @property int $unfair_type
 * @property string $remarks
 *
 * @property AcademicYear $academicYearCode
 * @property Course $courseCode
 * @property User $createdBy
 * @property PublicExamDatesheet $examDate
 * @property PublicExamDatesheet $isOverseas
 * @property PublicExamDatesheet $subjectCode
 * @property User $modifiedBy
 * @property PublicExamCenter $publicExamCenterCode
 * @property Stream $streamCode
 */
class StudentExamAttendance extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'st_exam_attendance';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['academic_year_code', 'exam_type', 'public_exam_center_code', 'public_sub_exam_center_code', 'course_code', 'stream_code', 'subject_code', 'qr_attendance', 'created_by', 'modified_by', 'created_on', 'modified_on', 'p_code', 's_code', 'is_overseas', 'unfair_type'], 'integer'],
            [['enrollment_no', 'public_sub_exam_center_code', 'course_code', 'stream_code', 'subject_code', 'exam_date'], 'required'],
            [['exam_date'], 'safe'],
            [['attendance'], 'string'],
            [['guid', 'enrollment_no', 'time_slot', 'student_name'], 'string', 'max' => 50],
            [['remarks'], 'string', 'max' => 255],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['exam_date'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamDatesheet::className(), 'targetAttribute' => ['exam_date' => 'date1']],
            [['is_overseas'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamDatesheet::className(), 'targetAttribute' => ['is_overseas' => 'is_overseas']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamDatesheet::className(), 'targetAttribute' => ['subject_code' => 'subject_code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['public_exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamCenter::className(), 'targetAttribute' => ['public_exam_center_code' => 'code']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'enrollment_no' => Yii::t('app', 'Enrollment No'),
            'exam_type' => Yii::t('app', 'Exam Type'),
            'public_exam_center_code' => Yii::t('app', 'Public Exam Center Code'),
            'public_sub_exam_center_code' => Yii::t('app', 'Public Sub Exam Center Code'),
            'course_code' => Yii::t('app', 'Course Code'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'exam_date' => Yii::t('app', 'Exam Date'),
            'time_slot' => Yii::t('app', 'Time Slot'),
            'attendance' => Yii::t('app', 'Attendance'),
            'qr_attendance' => Yii::t('app', 'Qr Attendance'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'student_name' => Yii::t('app', 'Student Name'),
            'p_code' => Yii::t('app', 'P Code'),
            's_code' => Yii::t('app', 'S Code'),
            'is_overseas' => Yii::t('app', 'Is Overseas'),
            'unfair_type' => Yii::t('app', 'Unfair Type'),
            'remarks' => Yii::t('app', 'Remarks'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamDate()
    {
        return $this->hasOne(PublicExamDatesheet::className(), ['date1' => 'exam_date']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIsOverseas()
    {
        return $this->hasOne(PublicExamDatesheet::className(), ['is_overseas' => 'is_overseas']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(PublicExamDatesheet::className(), ['subject_code' => 'subject_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterCode()
    {
        return $this->hasOne(PublicExamCenter::className(), ['code' => 'public_exam_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }
}
