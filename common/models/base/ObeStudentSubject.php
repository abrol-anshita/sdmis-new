<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "obe_student_subject".
 *
 * @property int $id
 * @property int $student_id
 * @property string $subject_code
 * @property int $course_group_id
 * @property int $created_on
 * @property int $modified_on
 * @property int $created_by
 * @property int $modified_by
 *
 * @property ObeCourseGroupSubject $courseGroup
 * @property ObeStudent $student
 */
class ObeStudentSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'obe_student_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'subject_code', 'course_group_id'], 'required'],
            [['student_id', 'course_group_id', 'created_on', 'modified_on', 'created_by', 'modified_by'], 'integer'],
            [['subject_code'], 'string', 'max' => 4],
            [['student_id', 'subject_code'], 'unique', 'targetAttribute' => ['student_id', 'subject_code']],
            [['course_group_id', 'subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => ObeCourseGroupSubject::className(), 'targetAttribute' => ['course_group_id' => 'course_group_id', 'subject_code' => 'subject_code']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => ObeStudent::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'student_id' => Yii::t('app', 'Student ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'course_group_id' => Yii::t('app', 'Course Group ID'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseGroup()
    {
        return $this->hasOne(ObeCourseGroupSubject::className(), ['course_group_id' => 'course_group_id', 'subject_code' => 'subject_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(ObeStudent::className(), ['id' => 'student_id']);
    }
}
