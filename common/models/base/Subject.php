<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject".
 *
 * @property int $code
 * @property string $guid
 * @property int $course_code
 * @property string $name
 * @property int $is_practical
 * @property int $on_demand
 * @property int $is_science
 * @property int $is_pilot
 * @property double $tma_marks
 * @property double $tma_passing_marks
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property CourseExamGroupSubject[] $courseExamGroupSubjects
 * @property CourseGroup[] $courseGroups
 * @property CourseGroupSubject[] $courseGroupSubjects
 * @property CourseGroup[] $courseGroups0
 * @property ExamOnDemand[] $examOnDemands
 * @property ExaminationPaper[] $examinationPapers
 * @property PublicExamDatesheet[] $publicExamDatesheets
 * @property StudentExamSubject[] $studentExamSubjects
 * @property Student[] $students
 * @property StudentPreviousSubject[] $studentPreviousSubjects
 * @property StudentRecheckSubject[] $studentRecheckSubjects
 * @property Student[] $students0
 * @property StudentSubject[] $studentSubjects
 * @property Student[] $students1
 * @property Course $courseCode
 * @property User $createdBy
 * @property User $modifiedBy
 * @property UploadExam[] $uploadExams
 */
class Subject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'course_code', 'name'], 'required'],
            [['code', 'course_code', 'is_practical', 'on_demand', 'is_science', 'is_pilot', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['tma_marks', 'tma_passing_marks'], 'number'],
            [['guid'], 'string', 'max' => 40],
            [['name'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['course_code', 'code'], 'unique', 'targetAttribute' => ['course_code', 'code']],
            [['code'], 'unique'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'code' => 'Code',
            'guid' => 'Guid',
            'course_code' => 'Course Code',
            'name' => 'Name',
            'is_practical' => 'Is Practical',
            'on_demand' => 'On Demand',
            'is_science' => 'Is Science',
            'is_pilot' => 'Is Pilot',
            'tma_marks' => 'Tma Marks',
            'tma_passing_marks' => 'Tma Passing Marks',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseExamGroupSubjects()
    {
        return $this->hasMany(CourseExamGroupSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups()
    {
        return $this->hasMany(CourseGroup::className(), ['id' => 'course_group_id'])->viaTable('course_exam_group_subject', ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroupSubjects()
    {
        return $this->hasMany(CourseGroupSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups0()
    {
        return $this->hasMany(CourseGroup::className(), ['id' => 'course_group_id'])->viaTable('course_group_subject', ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::className(), ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExaminationPapers()
    {
        return $this->hasMany(ExaminationPaper::className(), ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamDatesheets()
    {
        return $this->hasMany(PublicExamDatesheet::className(), ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjects()
    {
        return $this->hasMany(StudentExamSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['id' => 'student_id'])->viaTable('student_exam_subject', ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentPreviousSubjects()
    {
        return $this->hasMany(StudentPreviousSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::className(), ['id' => 'student_id'])->viaTable('student_recheck_subject', ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjects()
    {
        return $this->hasMany(StudentSubject::className(), ['subject_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents1()
    {
        return $this->hasMany(Student::className(), ['id' => 'student_id'])->viaTable('student_subject', ['subject_code' => 'code']);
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
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUploadExams()
    {
        return $this->hasMany(UploadExam::className(), ['subject_code' => 'code']);
    }
}
