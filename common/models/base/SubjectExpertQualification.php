<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject_expert_qualification".
 *
 * @property int $id
 * @property int $subject_expert_id
 * @property int|null $division
 * @property string|null $subject
 * @property string|null $remarks
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property string|null $board_university
 * @property string|null $qualification_degree
 *
 * @property SubjectExpert $subjectExpert
 */
class SubjectExpertQualification extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subject_expert_qualification';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subject_expert_id'], 'required'],
            [['subject_expert_id', 'division', 'created_on', 'modified_on'], 'integer'],
            [['subject', 'remarks', 'board_university', 'qualification_degree'], 'string', 'max' => 255],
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
            'division' => 'Division',
            'subject' => 'Subject',
            'remarks' => 'Remarks',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'board_university' => 'Board University',
            'qualification_degree' => 'Qualification Degree',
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
