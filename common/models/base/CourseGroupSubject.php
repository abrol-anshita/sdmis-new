<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "course_group_subject".
 *
 * @property int $id
 * @property int $course_group_id
 * @property int|null $trade_id
 * @property int $subject_code
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property CourseGroup $courseGroup
 * @property Subject $subjectCode
 * @property Trade $trade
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
            [['course_group_id', 'trade_id', 'subject_code', 'created_on', 'modified_on'], 'integer'],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::className(), 'targetAttribute' => ['course_group_id' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
            [['trade_id'], 'exist', 'skipOnError' => true, 'targetClass' => Trade::className(), 'targetAttribute' => ['trade_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'course_group_id' => 'Course Group ID',
            'trade_id' => 'Trade ID',
            'subject_code' => 'Subject Code',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[CourseGroup]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroup()
    {
        return $this->hasOne(CourseGroup::className(), ['id' => 'course_group_id']);
    }

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }

    /**
     * Gets query for [[Trade]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrade()
    {
        return $this->hasOne(Trade::className(), ['id' => 'trade_id']);
    }
}
