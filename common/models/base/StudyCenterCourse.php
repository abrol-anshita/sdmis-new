<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_course".
 *
 * @property int $study_center_code
 * @property int $course_code
 *
 * @property Course $courseCode
 * @property StudyCenter $studyCenterCode
 */
class StudyCenterCourse extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center_course';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_code', 'course_code'], 'integer'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['study_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'study_center_code' => Yii::t('app', 'Study Center Code'),
            'course_code' => Yii::t('app', 'Course Code'),
        ];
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
    public function getStudyCenterCode()
    {
        return $this->hasOne(StudyCenter::className(), ['code' => 'study_center_code']);
    }
}
