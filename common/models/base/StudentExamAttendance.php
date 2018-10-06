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
 * @property int $exam_center_code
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
 * @property int $parent_exam_center
 * @property string $student_name
 *
 * @property AcademicYear $academicYearCode
 * @property Course $courseCode
 * @property User $createdBy
 * @property PublicExamDatesheet $examDate
 * @property User $modifiedBy
 * @property Stream $streamCode
 * @property Subject $subjectCode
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
            [['academic_year_code', 'exam_type', 'exam_center_code', 'course_code', 'stream_code', 'subject_code', 'qr_attendance', 'created_by', 'modified_by', 'created_on', 'modified_on', 'parent_exam_center'], 'integer'],
            [['enrollment_no', 'exam_center_code', 'course_code', 'stream_code', 'subject_code', 'exam_date'], 'required'],
            [['exam_date'], 'safe'],
            [['attendance'], 'string'],
            [['guid', 'enrollment_no', 'time_slot', 'student_name'], 'string', 'max' => 50],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['exam_date'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamDatesheet::className(), 'targetAttribute' => ['exam_date' => 'date1']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'academic_year_code' => 'Academic Year Code',
            'enrollment_no' => 'Enrollment No',
            'exam_type' => 'Exam Type',
            'exam_center_code' => 'Exam Center Code',
            'course_code' => 'Course Code',
            'stream_code' => 'Stream Code',
            'subject_code' => 'Subject Code',
            'exam_date' => 'Exam Date',
            'time_slot' => 'Time Slot',
            'attendance' => 'Attendance',
            'qr_attendance' => 'Qr Attendance',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'parent_exam_center' => 'Parent Exam Center',
            'student_name' => 'Student Name',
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
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
