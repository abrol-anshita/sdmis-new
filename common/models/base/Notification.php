<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "notification".
 *
 * @property int $id
 * @property int $student_id
 * @property int $user_id
 * @property int $student_document_id
 * @property string $type
 * @property string $message
 * @property int $user_created_by
 * @property int $student_created_by
 * @property int $created_on
 *
 * @property Student $studentCreatedBy
 * @property StudentDocument $studentDocument
 * @property Student $student
 * @property User $userCreatedBy
 * @property User $user
 */
class Notification extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'notification';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'user_id', 'student_document_id', 'user_created_by', 'student_created_by', 'created_on'], 'integer'],
            [['message'], 'string'],
            [['type'], 'string', 'max' => 100],
            [['student_created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_created_by' => 'id']],
            [['student_document_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentDocument::className(), 'targetAttribute' => ['student_document_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
            [['user_created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_created_by' => 'id']],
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
            'student_id' => Yii::t('app', 'Student ID'),
            'user_id' => Yii::t('app', 'User ID'),
            'student_document_id' => Yii::t('app', 'Student Document ID'),
            'type' => Yii::t('app', 'Type'),
            'message' => Yii::t('app', 'Message'),
            'user_created_by' => Yii::t('app', 'User Created By'),
            'student_created_by' => Yii::t('app', 'Student Created By'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentCreatedBy()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocument()
    {
        return $this->hasOne(StudentDocument::className(), ['id' => 'student_document_id']);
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
    public function getUserCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'user_created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
