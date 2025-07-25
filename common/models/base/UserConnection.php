<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user_connection".
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $regional_code
 * @property int|null $exam_center_code
 * @property int|null $study_center_id
 * @property int|null $study_centre_type
 * @property int|null $project_id
 * @property string|null $public_exam_center_code
 * @property string|null $stream
 *
 * @property ExamCenter $examCenterCode
 * @property Regional $regionalCode
 * @property StudyCenter $studyCenter
 * @property User $user
 */
class UserConnection extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_connection';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'regional_code', 'exam_center_code', 'study_center_id', 'study_centre_type', 'project_id'], 'integer'],
            [['public_exam_center_code'], 'string', 'max' => 6],
            [['stream'], 'string', 'max' => 20],
            [['exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::class, 'targetAttribute' => ['exam_center_code' => 'code']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::class, 'targetAttribute' => ['regional_code' => 'code']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::class, 'targetAttribute' => ['study_center_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'regional_code' => 'Regional Code',
            'exam_center_code' => 'Exam Center Code',
            'study_center_id' => 'Study Center ID',
            'study_centre_type' => 'Study Centre Type',
            'project_id' => 'Project ID',
            'public_exam_center_code' => 'Public Exam Center Code',
            'stream' => 'Stream',
        ];
    }

    /**
     * Gets query for [[ExamCenterCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCode()
    {
        return $this->hasOne(ExamCenter::class, ['code' => 'exam_center_code']);
    }

    /**
     * Gets query for [[RegionalCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::class, ['code' => 'regional_code']);
    }

    /**
     * Gets query for [[StudyCenter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::class, ['id' => 'study_center_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
