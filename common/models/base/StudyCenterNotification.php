<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_notification".
 *
 * @property int $id
 * @property int $study_center_id
 * @property int $type
 * @property string|null $message
 * @property int|null $created_by
 * @property int|null $created_on
 *
 * @property User $createdBy
 * @property StudyCenter $studyCenter
 */
class StudyCenterNotification extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center_notification';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_id'], 'required'],
            [['study_center_id', 'type', 'created_by', 'created_on'], 'integer'],
            [['message'], 'string'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'study_center_id' => 'Study Center ID',
            'type' => 'Type',
            'message' => 'Message',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[StudyCenter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }
}
