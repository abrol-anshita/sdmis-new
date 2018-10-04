<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "user_connection".
 *
 * @property int $id
 * @property int $user_id
 * @property int $regional_code
 * @property int $exam_center_code
 * @property int $study_center_id
 * @property int $public_exam_center_code
 *
 * @property PublicExamCenter $publicExamCenterCode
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
            [['user_id', 'regional_code', 'exam_center_code', 'study_center_id', 'public_exam_center_code'], 'integer'],
            [['public_exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => PublicExamCenter::className(), 'targetAttribute' => ['public_exam_center_code' => 'code']],
            [['exam_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::className(), 'targetAttribute' => ['exam_center_code' => 'code']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_code' => 'code']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'regional_code' => Yii::t('app', 'Regional Code'),
            'exam_center_code' => Yii::t('app', 'Exam Center Code'),
            'study_center_id' => Yii::t('app', 'Study Center ID'),
            'public_exam_center_code' => Yii::t('app', 'Public Exam Center Code'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicExamCenterCode()
    {
        return $this->hasOne(PublicExamCenter::className(), ['code' => 'public_exam_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCode()
    {
        return $this->hasOne(ExamCenter::className(), ['code' => 'exam_center_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
