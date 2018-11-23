<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "message_log".
 *
 * @property int $id
 * @property string $type
 * @property string $subject
 * @property string $message
 * @property int $created_by
 * @property int $created_on
 *
 * @property User $createdBy
 * @property StudentConnection[] $studentConnections
 */
class MessageLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'message_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type'], 'string'],
            [['created_by', 'created_on'], 'integer'],
            [['subject'], 'string', 'max' => 100],
            [['message'], 'string', 'max' => 255],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'type' => 'Type',
            'subject' => 'Subject',
            'message' => 'Message',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentConnections()
    {
        return $this->hasMany(StudentConnection::className(), ['message_log_id' => 'id']);
    }
}
