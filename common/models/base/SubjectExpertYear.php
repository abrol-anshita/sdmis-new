<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject_expert_year".
 *
 * @property int $id
 * @property string $guid
 * @property int $subject_expert_id
 * @property int $subject_expert_year
 * @property int $subject_expert_block
 * @property int|null $application_status
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $created_on
 *
 * @property User $createdBy
 * @property SubjectExpert $subjectExpert
 * @property Block $subjectExpertBlock
 * @property AcademicYear $subjectExpertYear
 */
class SubjectExpertYear extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subject_expert_year';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'subject_expert_id', 'subject_expert_year', 'subject_expert_block'], 'required'],
            [['subject_expert_id', 'subject_expert_year', 'subject_expert_block', 'application_status', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['guid'], 'unique'],
            [['subject_expert_block'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['subject_expert_block' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['subject_expert_id'], 'exist', 'skipOnError' => true, 'targetClass' => SubjectExpert::className(), 'targetAttribute' => ['subject_expert_id' => 'id']],
            [['subject_expert_year'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['subject_expert_year' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'subject_expert_id' => 'Subject Expert ID',
            'subject_expert_year' => 'Subject Expert Year',
            'subject_expert_block' => 'Subject Expert Block',
            'application_status' => 'Application Status',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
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
     * Gets query for [[SubjectExpert]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpert()
    {
        return $this->hasOne(SubjectExpert::className(), ['id' => 'subject_expert_id']);
    }

    /**
     * Gets query for [[SubjectExpertBlock]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertBlock()
    {
        return $this->hasOne(Block::className(), ['code' => 'subject_expert_block']);
    }

    /**
     * Gets query for [[SubjectExpertYear]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExpertYear()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'subject_expert_year']);
    }
}
