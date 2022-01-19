<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject_expert_application".
 *
 * @property int $id
 * @property int $subject_expert_id
 * @property int|null $type
 * @property int|null $modified_on
 * @property int|null $created_on
 *
 * @property SubjectExpert $subjectExpert
 */
class SubjectExpertApplication extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subject_expert_application';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subject_expert_id'], 'required'],
            [['subject_expert_id', 'type', 'modified_on', 'created_on'], 'integer'],
            [['subject_expert_id'], 'exist', 'skipOnError' => true, 'targetClass' => SubjectExpert::className(), 'targetAttribute' => ['subject_expert_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'subject_expert_id' => 'Subject Expert ID',
            'type' => 'Type',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[SubjectExpert]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpert()
    {
        return $this->hasOne(SubjectExpert::className(), ['id' => 'subject_expert_id']);
    }
}
