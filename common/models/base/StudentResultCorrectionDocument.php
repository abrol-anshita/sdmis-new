<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_result_correction_document".
 *
 * @property int $id
 * @property int $student_result_correction_id
 * @property int $media_id
 * @property int|null $is_approved
 * @property int|null $type
 * @property int|null $modified_by
 * @property int|null $modified_date
 *
 * @property LogStudentResultCorrection[] $logStudentResultCorrections
 * @property Media $media
 * @property StudentResultCorrection $studentResultCorrection
 */
class StudentResultCorrectionDocument extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_result_correction_document';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_result_correction_id', 'media_id'], 'required'],
            [['student_result_correction_id', 'media_id', 'is_approved', 'type', 'modified_by', 'modified_date'], 'integer'],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
            [['student_result_correction_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentResultCorrection::className(), 'targetAttribute' => ['student_result_correction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'student_result_correction_id' => 'Student Result Correction ID',
            'media_id' => 'Media ID',
            'is_approved' => 'Is Approved',
            'type' => 'Type',
            'modified_by' => 'Modified By',
            'modified_date' => 'Modified Date',
        ];
    }

    /**
     * Gets query for [[LogStudentResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogStudentResultCorrections()
    {
        return $this->hasMany(LogStudentResultCorrection::className(), ['student_result_correctiion_document_id' => 'id']);
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }

    /**
     * Gets query for [[StudentResultCorrection]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrection()
    {
        return $this->hasOne(StudentResultCorrection::className(), ['id' => 'student_result_correction_id']);
    }
}
