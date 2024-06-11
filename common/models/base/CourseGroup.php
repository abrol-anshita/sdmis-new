<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "course_group".
 *
 * @property int $id
 * @property string $guid
 * @property int|null $course_code
 * @property int|null $parent_id
 * @property string $name
 * @property int|null $min_limit
 * @property int|null $max_limit
 * @property int $special_category_id
 * @property int|null $is_trade
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $created_on
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $modified_by
 *
 * @property Course $courseCode
 * @property CourseExamGroupSubject[] $courseExamGroupSubjects
 * @property CourseExamGroup[] $courseExamGroups
 * @property CourseGroupSubject[] $courseGroupSubjects
 * @property CourseGroup[] $courseGroups
 * @property ExistingStudentSubject[] $existingStudentSubjects
 * @property User $modifiedBy
 * @property CourseGroup $parent
 * @property StudentSubject[] $studentSubjects
 * @property Subject[] $subjectCodes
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
            [['course_code', 'parent_id', 'min_limit', 'max_limit', 'special_category_id', 'is_trade', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::class, 'targetAttribute' => ['course_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['modified_by' => 'id']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::class, 'targetAttribute' => ['parent_id' => 'id']],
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
            'course_code' => 'Course Code',
            'parent_id' => 'Parent ID',
            'name' => 'Name',
            'min_limit' => 'Min Limit',
            'max_limit' => 'Max Limit',
            'special_category_id' => 'Special Category ID',
            'is_trade' => 'Is Trade',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * Gets query for [[CourseCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::class, ['code' => 'course_code']);
    }

    /**
     * Gets query for [[CourseExamGroupSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseExamGroupSubjects()
    {
        return $this->hasMany(CourseExamGroupSubject::class, ['course_group_id' => 'id']);
    }

    /**
     * Gets query for [[CourseExamGroups]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseExamGroups()
    {
        return $this->hasMany(CourseExamGroup::class, ['parent_id' => 'id']);
    }

    /**
     * Gets query for [[CourseGroupSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroupSubjects()
    {
        return $this->hasMany(CourseGroupSubject::class, ['course_group_id' => 'id']);
    }

    /**
     * Gets query for [[CourseGroups]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroups()
    {
        return $this->hasMany(CourseGroup::class, ['parent_id' => 'id']);
    }

    /**
     * Gets query for [[ExistingStudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudentSubjects()
    {
        return $this->hasMany(ExistingStudentSubject::class, ['course_group_id' => 'id']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::class, ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(CourseGroup::class, ['id' => 'parent_id']);
    }

    /**
     * Gets query for [[StudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjects()
    {
        return $this->hasMany(StudentSubject::class, ['course_group_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectCodes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::class, ['code' => 'subject_code'])->viaTable('course_exam_group_subject', ['course_group_id' => 'id']);
    }
}
