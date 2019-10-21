<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "course_group".
 *
 * @property int $id
 * @property string $guid
 * @property int $course_code
 * @property int $parent_id
 * @property string $name
 * @property int $max_limit
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property CourseExamGroup[] $courseExamGroups
 * @property CourseExamGroupSubject[] $courseExamGroupSubjects
 * @property Subject[] $subjectCodes
 * @property Course $courseCode
 * @property User $modifiedBy
 * @property CourseGroup $parent
 * @property CourseGroup[] $courseGroups
 * @property CourseGroupSubject[] $courseGroupSubjects
 * @property Subject[] $subjectCodes0
 * @property StudentSubject[] $studentSubjects
 */
class CourseGroup extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'course_group';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'name'], 'required'],
            [['course_code', 'parent_id', 'max_limit', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::className(), 'targetAttribute' => ['parent_id' => 'id']],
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
            'course_code' => Yii::t('app', 'Course Code'),
            'parent_id' => Yii::t('app', 'Parent ID'),
            'name' => Yii::t('app', 'Name'),
            'max_limit' => Yii::t('app', 'Max Limit'),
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
    public function getCourseExamGroups()
    {
        return $this->hasMany(CourseExamGroup::className(), ['parent_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseExamGroupSubjects()
    {
        return $this->hasMany(CourseExamGroupSubject::className(), ['course_group_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('course_exam_group_subject', ['course_group_id' => 'id']);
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
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(CourseGroup::className(), ['id' => 'parent_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups()
    {
        return $this->hasMany(CourseGroup::className(), ['parent_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroupSubjects()
    {
        return $this->hasMany(CourseGroupSubject::className(), ['course_group_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes0()
    {
        return $this->hasMany(Subject::className(), ['code' => 'subject_code'])->viaTable('course_group_subject', ['course_group_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjects()
    {
        return $this->hasMany(StudentSubject::className(), ['course_group_id' => 'id']);
    }
}
