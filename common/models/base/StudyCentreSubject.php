<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_centre_subject".
 *
 * @property int $id
 * @property string $guid
 * @property int $study_center_id
 * @property int $subject_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $created_on
 * @property int|null $created_by
 *
 * @property StudyCenter $studyCenter
 * @property Subject $subjectCode
 */
class StudyCentreSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_centre_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'study_center_id', 'subject_code'], 'required'],
            [['study_center_id', 'subject_code', 'is_active', 'is_deleted', 'created_on', 'created_by'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['guid'], 'unique'],
            [['study_center_id', 'subject_code'], 'unique', 'targetAttribute' => ['study_center_id', 'subject_code']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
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
            'study_center_id' => 'Study Center ID',
            'subject_code' => 'Subject Code',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
        ];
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

    /**
     * Gets query for [[SubjectCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
