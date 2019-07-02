<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "pcp_batch".
 *
 * @property int $id
 * @property string $guid
 * @property int $study_center_id
 * @property int $academic_year_code
 * @property int $block_code
 * @property int $course_code
 * @property int $medium_code
 * @property int $subject_code
 * @property string $name
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Course $courseCode
 * @property User $createdBy
 * @property Medium $mediumCode
 * @property User $modifiedBy
 * @property StudyCenter $studyCenter
 * @property Subject $subjectCode
 * @property PcpBatchStudent[] $pcpBatchStudents
 * @property Student[] $students
 * @property PcpCalendar[] $pcpCalendars
 */
class PcpBatch extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pcp_batch';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'study_center_id', 'academic_year_code', 'block_code', 'subject_code', 'name'], 'required'],
            [['study_center_id', 'academic_year_code', 'block_code', 'course_code', 'medium_code', 'subject_code', 'name', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['guid'], 'unique'],
            [['study_center_id', 'academic_year_code', 'block_code', 'subject_code', 'name'], 'unique', 'targetAttribute' => ['study_center_id', 'academic_year_code', 'block_code', 'subject_code', 'name']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::className(), 'targetAttribute' => ['medium_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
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
            'study_center_id' => 'Study Center ID',
            'academic_year_code' => 'Academic Year Code',
            'block_code' => 'Block Code',
            'course_code' => 'Course Code',
            'medium_code' => 'Medium Code',
            'subject_code' => 'Subject Code',
            'name' => 'Name',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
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
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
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
    public function getMediumCode()
    {
        return $this->hasOne(Medium::className(), ['code' => 'medium_code']);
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
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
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
    public function getPcpBatchStudents()
    {
        return $this->hasMany(PcpBatchStudent::className(), ['pcp_batch_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['id' => 'student_id'])->viaTable('pcp_batch_student', ['pcp_batch_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPcpCalendars()
    {
        return $this->hasMany(PcpCalendar::className(), ['pcp_batch_id' => 'id']);
    }
}
