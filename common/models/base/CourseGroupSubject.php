<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "course_group_subject".
 *
 * @property int $id
 * @property int $course_group_id
 * @property int $subject_code
 * @property int $created_on
 * @property int $modified_on
 *
 * @property Subject $subjectCode
 * @property CourseGroup $courseGroup
 */
class CourseGroupSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'course_group_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['course_group_id', 'subject_code'], 'required'],
            [['course_group_id', 'subject_code', 'created_on', 'modified_on'], 'integer'],
            [['course_group_id', 'subject_code'], 'unique', 'targetAttribute' => ['course_group_id', 'subject_code']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::className(), 'targetAttribute' => ['course_group_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'course_group_id' => Yii::t('app', 'Course Group ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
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
    public function getCourseGroup()
    {
        return $this->hasOne(CourseGroup::className(), ['id' => 'course_group_id']);
    }
}
