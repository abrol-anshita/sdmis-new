<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "course_group_subject".
 *
 * @property int $id
 * @property int $course_group_id
 * @property int $course_id
 * @property int $subject_id
 * @property int $created_on
 * @property int $modified_on
 *
 * @property CourseGroup $courseGroup
 * @property Course $course
 * @property Subject $subject
 */
class CourseGroupSubject extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'course_group_subject';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['course_group_id', 'course_id', 'subject_id'], 'required'],
            [['course_group_id', 'course_id', 'subject_id', 'created_on', 'modified_on'], 'integer'],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::className(), 'targetAttribute' => ['course_group_id' => 'id']],
            [['course_id'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_id' => 'code']],
            [['subject_id'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_id' => 'code']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'course_group_id' => Yii::t('app', 'Course Group'),
            'course_id' => Yii::t('app', 'Course'),
            'subject_id' => Yii::t('app', 'Subject'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroup()
    {
        return $this->hasOne(CourseGroup::className(), ['id' => 'course_group_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourse()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubject()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_id']);
    }
}
