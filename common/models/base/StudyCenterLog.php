<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_log".
 *
 * @property int $id
 * @property int $study_center_id
 * @property string $comments
 * @property int $status
 * @property int $created_by
 * @property int $created_on
 *
 * @property User $createdBy
 * @property StudyCenter $studyCenter
 */
class StudyCenterLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_id', 'created_by'], 'required'],
            [['study_center_id', 'status', 'created_by', 'created_on'], 'integer'],
            [['comments'], 'string', 'max' => 1000],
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
            'comments' => 'Comments',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }
}
