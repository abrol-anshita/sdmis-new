<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "existing_student_subject".
 *
 * @property int $id
 * @property int $existing_student_id
 * @property int $subject_code
 * @property int $course_group_id
 * @property int $tma_marks
 * @property int $tma_revised_marks
 * @property int $tma_status
 * @property int $created_on
 * @property int $modified_on
 * @property int $created_by
 * @property int $modified_by
 *
 * @property CourseGroup $courseGroup
 * @property ExistingStudent $existingStudent
 * @property Subject $subjectCode
 */
class ExistingStudentSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'existing_student_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['existing_student_id', 'subject_code', 'course_group_id'], 'required'],
            [['existing_student_id', 'subject_code', 'course_group_id', 'tma_marks', 'tma_revised_marks', 'tma_status', 'created_on', 'modified_on', 'created_by', 'modified_by'], 'integer'],
            [['existing_student_id', 'subject_code'], 'unique', 'targetAttribute' => ['existing_student_id', 'subject_code']],
            [['course_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => CourseGroup::className(), 'targetAttribute' => ['course_group_id' => 'id']],
            [['existing_student_id'], 'exist', 'skipOnError' => true, 'targetClass' => ExistingStudent::className(), 'targetAttribute' => ['existing_student_id' => 'id']],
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
            'existing_student_id' => Yii::t('app', 'Existing Student ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'course_group_id' => Yii::t('app', 'Course Group ID'),
            'tma_marks' => Yii::t('app', 'Tma Marks'),
            'tma_revised_marks' => Yii::t('app', 'Tma Revised Marks'),
            'tma_status' => Yii::t('app', 'Tma Status'),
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
        return $this->hasOne(CourseGroup::className(), ['id' => 'course_group_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExistingStudent()
    {
        return $this->hasOne(ExistingStudent::className(), ['id' => 'existing_student_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
