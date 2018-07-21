<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_medium".
 *
 * @property int $study_center_id
 * @property int $study_medium_code
 *
 * @property Medium $studyMediumCode
 * @property StudyCenter $studyCenterCode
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
            [['study_center_id', 'study_medium_code'], 'integer'],
            [['study_medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::className(), 'targetAttribute' => ['study_medium_code' => 'code']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'study_center_id' => Yii::t('app', 'Study Center Code'),
            'study_medium_code' => Yii::t('app', 'Study Medium Code'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyMediumCode()
    {
        return $this->hasOne(Medium::className(), ['code' => 'study_medium_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCode()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }
}
