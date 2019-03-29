<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject".
 *
 * @property int $code
 * @property string $guid
 * @property int $course_code
 * @property int $trade_id
 * @property string $name
 * @property int $is_practical
 * @property int $on_demand
 * @property int $is_science
 * @property int $is_pilot
 * @property int $tma_max_marks
 * @property int $tma_min_marks
 * @property int $is_iti_toc
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property CourseGroupSubject[] $courseGroupSubjects
 * @property CourseGroup[] $courseGroups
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
            [['code', 'course_code', 'trade_id', 'is_practical', 'on_demand', 'is_science', 'is_pilot', 'tma_max_marks', 'tma_min_marks', 'is_iti_toc', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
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
            'code' => Yii::t('app', 'Code'),
            'guid' => Yii::t('app', 'Guid'),
            'course_code' => Yii::t('app', 'Course Code'),
            'trade_id' => Yii::t('app', 'Trade ID'),
            'name' => Yii::t('app', 'Name'),
            'is_practical' => Yii::t('app', 'Is Practical'),
            'on_demand' => Yii::t('app', 'On Demand'),
            'is_science' => Yii::t('app', 'Is Science'),
            'is_pilot' => Yii::t('app', 'Is Pilot'),
            'tma_max_marks' => Yii::t('app', 'Tma Max Marks'),
            'tma_min_marks' => Yii::t('app', 'Tma Min Marks'),
            'is_iti_toc' => Yii::t('app', 'Is Iti Toc'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'modified_by' => Yii::t('app', 'Modified By'),
        ];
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
    public function getCourseGroups()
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
