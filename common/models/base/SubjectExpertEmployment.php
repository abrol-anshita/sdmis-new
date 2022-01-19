<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject_expert_employment".
 *
 * @property int $id
 * @property int $subject_expert_id
 * @property string $office_name
 * @property string $designation
 * @property string $start_date
 * @property string $end_date
 * @property string|null $job_profile
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property SubjectExpert $subjectExpert
 */
class SubjectExpertEmployment extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subject_expert_employment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subject_expert_id', 'office_name', 'designation', 'start_date', 'end_date'], 'required'],
            [['subject_expert_id', 'created_on', 'modified_on'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['job_profile'], 'string'],
            [['office_name', 'designation'], 'string', 'max' => 255],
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
            'office_name' => 'Office Name',
            'designation' => 'Designation',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'job_profile' => 'Job Profile',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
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
