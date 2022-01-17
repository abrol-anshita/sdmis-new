<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject_expert_subject".
 *
 * @property int $id
 * @property int $subject_expert_id
 * @property int|null $subject_code
 * @property int|null $medium_code
 * @property int $is_default
 * @property int $status
 * @property int|null $modified_on
 * @property int|null $created_on
 *
 * @property Medium $mediumCode
 * @property Subject $subjectCode
 * @property SubjectExpert $subjectExpert
 */
class SubjectExpertSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subject_expert_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subject_expert_id'], 'required'],
            [['subject_expert_id', 'subject_code', 'medium_code', 'is_default', 'status', 'modified_on', 'created_on'], 'integer'],
            [['medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::className(), 'targetAttribute' => ['medium_code' => 'code']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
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
            'subject_code' => 'Subject Code',
            'medium_code' => 'Medium Code',
            'is_default' => 'Is Default',
            'status' => 'Status',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[MediumCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMediumCode()
    {
        return $this->hasOne(Medium::className(), ['code' => 'medium_code']);
    }

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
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
