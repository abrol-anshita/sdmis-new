<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_medium".
 *
 * @property int $study_medium_code
 * @property int $study_center_id
 *
 * @property StudyCenter $studyCenter
 * @property StudyMedium $studyMediumCode
 */
class StudyCenterMedium extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center_medium';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_medium_code', 'study_center_id'], 'integer'],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
            [['study_medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => StudyMedium::className(), 'targetAttribute' => ['study_medium_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'study_medium_code' => Yii::t('app', 'Study Medium Code'),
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

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyMediumCode()
    {
        return $this->hasOne(StudyMedium::className(), ['code' => 'study_medium_code']);
    }
}
