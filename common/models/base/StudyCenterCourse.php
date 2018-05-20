<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_course".
 *
 * @property int $course_code
 * @property int $study_center_id
 *
 * @property StudyCenter $studyCenter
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
            [['course_code', 'study_center_id'], 'integer'],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'course_code' => Yii::t('app', 'Course Code'),
            'study_center_id' => Yii::t('app', 'Study Center ID'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }
}
