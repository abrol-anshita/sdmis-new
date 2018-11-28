<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_connection".
 *
 * @property int $id
 * @property int $student_id
 * @property int $message_log_id
 *
 * @property Student $student
 * @property MessageLog $messageLog
 */
class StudentConnection extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_connection';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'message_log_id'], 'integer'],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
            [['message_log_id'], 'exist', 'skipOnError' => true, 'targetClass' => MessageLog::className(), 'targetAttribute' => ['message_log_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'student_id' => Yii::t('app', 'Student ID'),
            'message_log_id' => Yii::t('app', 'Message Log ID'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMessageLog()
    {
        return $this->hasOne(MessageLog::className(), ['id' => 'message_log_id']);
    }
}
