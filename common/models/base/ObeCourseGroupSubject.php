<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "obe_course_group_subject".
 *
 * @property int $id
 * @property int $course_group_id
 * @property string $subject_code
 * @property int $created_on
 * @property int $modified_on
 *
 * @property ObeCourseGroup $courseGroup
 * @property ObeSubject $subjectCode
 * @property ObeStudentSubject[] $obeStudentSubjects
 */
class ObeCourseGroupSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'obe_course_group_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['course_group_id', 'subject_code'], 'required'],
            [['course_group_id', 'created_on', 'modified_on'], 'integer'],
            [['subject_code'], 'string', 'max' => 4],
            [['course_group_id', 'subject_code'], 'unique', 'targetAttribute' => ['course_group_id', 'subject_code']],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => ObeCourseGroup::className(), 'targetAttribute' => ['course_group_id' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => ObeSubject::className(), 'targetAttribute' => ['subject_code' => 'code']],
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
    public function getCourseGroup()
    {
        return $this->hasOne(ObeCourseGroup::className(), ['id' => 'course_group_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(ObeSubject::className(), ['code' => 'subject_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getObeStudentSubjects()
    {
        return $this->hasMany(ObeStudentSubject::className(), ['course_group_id' => 'course_group_id', 'subject_code' => 'subject_code']);
    }
}
