<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_study_center".
 *
 * @property int $id
 * @property string $guid
 * @property int $student_id
 * @property int $study_center_id
 * @property int $perference
 * @property int $modified_on
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_by
 *
 * @property StudyCenter $studyCenter
 * @property Student $student
 */
class StudentStudyCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_study_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'study_center_id', 'perference', 'modified_on', 'created_on', 'created_by', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'student_id' => Yii::t('app', 'Student ID'),
            'study_center_id' => Yii::t('app', 'Study Center ID'),
            'perference' => Yii::t('app', 'Perference'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
