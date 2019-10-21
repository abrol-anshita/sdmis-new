<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "course".
 *
 * @property int $code
 * @property string $guid
 * @property int $category
 * @property string $name
 * @property int $maximum_subjects
 * @property int $part_admission_maximum_subjects
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 * @property CourseExamGroup[] $courseExamGroups
 * @property CourseGroup[] $courseGroups
 * @property CourseMedium[] $courseMedia
 * @property Medium[] $mediumCodes
 * @property ExaminationPaper[] $examinationPapers
 * @property Fee[] $fees
 * @property PcpBatch[] $pcpBatches
 * @property PublicExamAttendance[] $publicExamAttendances
 * @property PublicExamCentreChange[] $publicExamCentreChanges
 * @property Student[] $students
 * @property StudyCenterCourse[] $studyCenterCourses
 * @property StudyCenter[] $studyCenters
 * @property Subject[] $subjects
 * @property Trade[] $trades
 * @property UploadExam[] $uploadExams
 */
class Course extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'course';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'name'], 'required'],
            [['code', 'category', 'maximum_subjects', 'part_admission_maximum_subjects', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 30],
            [['guid'], 'unique'],
            [['name'], 'unique'],
            [['code'], 'unique'],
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
            'category' => Yii::t('app', 'Category'),
            'name' => Yii::t('app', 'Name'),
            'maximum_subjects' => Yii::t('app', 'Maximum Subjects'),
            'part_admission_maximum_subjects' => Yii::t('app', 'Part Admission Maximum Subjects'),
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
    public function getCourseExamGroups()
    {
        return $this->hasMany(CourseExamGroup::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups()
    {
        return $this->hasMany(CourseGroup::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseMedia()
    {
        return $this->hasMany(CourseMedium::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMediumCodes()
    {
        return $this->hasMany(Medium::className(), ['code' => 'medium_code'])->viaTable('course_medium', ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExaminationPapers()
    {
        return $this->hasMany(ExaminationPaper::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFees()
    {
        return $this->hasMany(Fee::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamAttendances()
    {
        return $this->hasMany(PublicExamAttendance::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCentreChanges()
    {
        return $this->hasMany(PublicExamCentreChange::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCourses()
    {
        return $this->hasMany(StudyCenterCourse::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenters()
    {
        return $this->hasMany(StudyCenter::className(), ['id' => 'study_center_id'])->viaTable('study_center_course', ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjects()
    {
        return $this->hasMany(Subject::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTrades()
    {
        return $this->hasMany(Trade::className(), ['course_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUploadExams()
    {
        return $this->hasMany(UploadExam::className(), ['course_code' => 'code']);
    }
}
