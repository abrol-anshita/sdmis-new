<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "existing_student_subject_tma_log".
 *
 * @property int $existing_student_id
 * @property int $subject_code
 * @property int $tma_marks
 * @property int $status
 * @property int $role_id
 * @property int $created_on
 * @property int $created_by
 *
 * @property User $createdBy
 * @property ExistingStudent $existingStudent
 * @property Role $role
 * @property Subject $subjectCode
 */
class ExistingStudentSubjectTmaLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'existing_student_subject_tma_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['existing_student_id', 'subject_code', 'tma_marks', 'status', 'role_id', 'created_by'], 'required'],
            [['existing_student_id', 'subject_code', 'tma_marks', 'status', 'role_id', 'created_on', 'created_by'], 'integer'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['existing_student_id'], 'exist', 'skipOnError' => true, 'targetClass' => ExistingStudent::className(), 'targetAttribute' => ['existing_student_id' => 'id']],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Role::className(), 'targetAttribute' => ['role_id' => 'id']],
            [['subject_code'], 'exist', 'skipOnError' => true, 'targetClass' => Subject::className(), 'targetAttribute' => ['subject_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'existing_student_id' => Yii::t('app', 'Existing Student ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'tma_marks' => Yii::t('app', 'Tma Marks'),
            'status' => Yii::t('app', 'Status'),
            'role_id' => Yii::t('app', 'Role ID'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by' => Yii::t('app', 'Created By'),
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
    public function getExistingStudent()
    {
        return $this->hasOne(ExistingStudent::className(), ['id' => 'existing_student_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Role::className(), ['id' => 'role_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCode()
    {
        return $this->hasOne(Subject::className(), ['code' => 'subject_code']);
    }
}
