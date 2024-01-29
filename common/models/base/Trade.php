<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "trade".
 *
 * @property int $id
 * @property string $guid
 * @property string $name
 * @property int $course_code
 * @property int $created_by
 * @property int $created_on
 * @property int|null $trade_group
 *
 * @property Course $courseCode
 * @property CourseGroupSubject[] $courseGroupSubjects
 * @property User $createdBy
 * @property Student[] $students
 * @property Subject[] $subjects
 */
class Trade extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'trade';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'name', 'course_code', 'created_by', 'created_on'], 'required'],
            [['course_code', 'created_by', 'created_on', 'trade_group'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['name'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['name'], 'unique'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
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
            'name' => 'Name',
            'course_code' => 'Course Code',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'trade_group' => 'Trade Group',
        ];
    }

    /**
     * Gets query for [[CourseCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
    }

    /**
     * Gets query for [[CourseGroupSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroupSubjects()
    {
        return $this->hasMany(CourseGroupSubject::className(), ['trade_id' => 'id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Students]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['trade_id' => 'id']);
    }

    /**
     * Gets query for [[Subjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjects()
    {
        return $this->hasMany(Subject::className(), ['trade_id' => 'id']);
    }
}
