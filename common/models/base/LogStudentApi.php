<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_student_api".
 *
 * @property int $id
 * @property int|null $student_id
 * @property string $type
 * @property string $source
 * @property string|null $request
 * @property resource|null $response
 * @property int|null $created_by
 * @property int|null $created_on
 *
 * @property User $createdBy
 * @property Student $student
 */
class LogStudentApi extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_student_api';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'created_by', 'created_on'], 'integer'],
            [['type', 'source'], 'required'],
            [['response'], 'string'],
            [['type', 'source'], 'string', 'max' => 32],
            [['request'], 'string', 'max' => 512],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::class, 'targetAttribute' => ['student_id' => 'id']],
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
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::class, ['id' => 'student_id']);
    }
}
