<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "bleap_student_log".
 *
 * @property int $id
 * @property int $student_id
 * @property string $type
 * @property string $source
 * @property string|null $request
 * @property string|null $response
 * @property int|null $created_by
 * @property int|null $created_on
 *
 * @property User $createdBy
 * @property Student $student
 */
class BleapStudentLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bleap_student_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'type', 'source'], 'required'],
            [['student_id', 'created_by', 'created_on'], 'integer'],
            [['type'], 'string'],
            [['source'], 'string', 'max' => 32],
            [['request', 'response'], 'string', 'max' => 700],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'student_id' => 'Student ID',
            'type' => 'Type',
            'source' => 'Source',
            'request' => 'Request',
            'response' => 'Response',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
