<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_student_result_correction".
 *
 * @property int $student_result_correction_id
 * @property int|null $student_result_correctiion_document_id
 * @property string|null $application_type
 * @property int $application_status
 * @property string|null $comments
 * @property string|null $old_value
 * @property string|null $new_value
 * @property int|null $user_by
 * @property string|null $device_type
 * @property string|null $ip_address
 * @property string|null $useragent
 * @property int|null $created_on
 *
 * @property StudentResultCorrectionDocument $studentResultCorrectiionDocument
 * @property StudentResultCorrection $studentResultCorrection
 * @property User $userBy
 */
class LogStudentResultCorrection extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_student_result_correction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_result_correction_id', 'application_status'], 'required'],
            [['student_result_correction_id', 'student_result_correctiion_document_id', 'application_status', 'user_by', 'created_on'], 'integer'],
            [['application_type', 'device_type'], 'string', 'max' => 20],
            [['comments', 'old_value', 'new_value'], 'string', 'max' => 500],
            [['ip_address'], 'string', 'max' => 15],
            [['useragent'], 'string', 'max' => 255],
            [['student_result_correctiion_document_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentResultCorrectionDocument::className(), 'targetAttribute' => ['student_result_correctiion_document_id' => 'id']],
            [['student_result_correction_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentResultCorrection::className(), 'targetAttribute' => ['student_result_correction_id' => 'id']],
            [['user_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'student_result_correction_id' => 'Student Result Correction ID',
            'student_result_correctiion_document_id' => 'Student Result Correctiion Document ID',
            'application_type' => 'Application Type',
            'application_status' => 'Application Status',
            'comments' => 'Comments',
            'old_value' => 'Old Value',
            'new_value' => 'New Value',
            'user_by' => 'User By',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'useragent' => 'Useragent',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[StudentResultCorrectiionDocument]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrectiionDocument()
    {
        return $this->hasOne(StudentResultCorrectionDocument::className(), ['id' => 'student_result_correctiion_document_id']);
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

    /**
     * Gets query for [[UserBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserBy()
    {
        return $this->hasOne(User::className(), ['id' => 'user_by']);
    }
}
