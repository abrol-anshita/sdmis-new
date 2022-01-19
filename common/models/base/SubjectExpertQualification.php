<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "subject_expert_qualification".
 *
 * @property int $id
 * @property int $subject_expert_id
 * @property int $qualification_degree_id
 * @property int $board_university_id
 * @property int|null $division
 * @property string|null $subject
 * @property string|null $remarks
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property MstUniversity $boardUniversity
 * @property MstQualification $qualificationDegree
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
            [['subject_expert_id', 'qualification_degree_id', 'board_university_id'], 'required'],
            [['subject_expert_id', 'qualification_degree_id', 'board_university_id', 'division', 'created_on', 'modified_on'], 'integer'],
            [['subject', 'remarks'], 'string', 'max' => 255],
            [['qualification_degree_id'], 'exist', 'skipOnError' => true, 'targetClass' => MstQualification::className(), 'targetAttribute' => ['qualification_degree_id' => 'id']],
            [['subject_expert_id'], 'exist', 'skipOnError' => true, 'targetClass' => SubjectExpert::className(), 'targetAttribute' => ['subject_expert_id' => 'id']],
            [['board_university_id'], 'exist', 'skipOnError' => true, 'targetClass' => MstUniversity::className(), 'targetAttribute' => ['board_university_id' => 'id']],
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
            'qualification_degree_id' => 'Qualification Degree ID',
            'board_university_id' => 'Board University ID',
            'division' => 'Division',
            'subject' => 'Subject',
            'remarks' => 'Remarks',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[BoardUniversity]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoardUniversity()
    {
        return $this->hasOne(MstUniversity::className(), ['id' => 'board_university_id']);
    }

    /**
     * Gets query for [[QualificationDegree]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getQualificationDegree()
    {
        return $this->hasOne(MstQualification::className(), ['id' => 'qualification_degree_id']);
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
