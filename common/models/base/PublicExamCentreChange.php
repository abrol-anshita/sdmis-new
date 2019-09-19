<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "public_exam_centre_change".
 *
 * @property int $id
 * @property string $guid
 * @property int $exam_year
 * @property int $exam_block_code
 * @property int $regional_center_code
 * @property int $exam_centre_id
 * @property string $exam_sub_centre_code
 * @property int $course_code
 * @property int $medium_code
 * @property int $subject_code
 * @property int $updated_no_of_students
 * @property int $requested_no_student
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property Block $examBlockCode
 * @property Course $courseCode
 * @property User $createdBy
 * @property AcademicYear $examYear
 * @property Medium $mediumCode
 * @property User $modifiedBy
 * @property Regional $regionalCenterCode
 * @property Subject $subjectCode
 */
class PublicExamCentreChange extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'public_exam_centre_change';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'exam_year', 'exam_block_code'], 'required'],
            [['exam_year', 'exam_block_code', 'regional_center_code', 'exam_centre_id', 'course_code', 'medium_code', 'subject_code', 'updated_no_of_students', 'requested_no_student', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['exam_sub_centre_code'], 'string', 'max' => 6],
            [['guid'], 'unique'],
            [['exam_year', 'exam_block_code', 'exam_sub_centre_code', 'course_code', 'medium_code', 'subject_code'], 'unique', 'targetAttribute' => ['exam_year', 'exam_block_code', 'exam_sub_centre_code', 'course_code', 'medium_code', 'subject_code']],
            [['exam_block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['exam_block_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['exam_year'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['exam_year' => 'code']],
            [['medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::className(), 'targetAttribute' => ['medium_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['regional_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_center_code' => 'code']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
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
            'exam_year' => Yii::t('app', 'Exam Year'),
            'exam_block_code' => Yii::t('app', 'Exam Block Code'),
            'regional_center_code' => Yii::t('app', 'Regional Center Code'),
            'exam_centre_id' => Yii::t('app', 'Exam Centre ID'),
            'exam_sub_centre_code' => Yii::t('app', 'Exam Sub Centre Code'),
            'course_code' => Yii::t('app', 'Course Code'),
            'medium_code' => Yii::t('app', 'Medium Code'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'updated_no_of_students' => Yii::t('app', 'Updated No Of Students'),
            'requested_no_student' => Yii::t('app', 'Requested No Student'),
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
    public function getExamBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'exam_block_code']);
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
    public function getExamYear()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'exam_year']);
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
    public function getRegionalCenterCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
