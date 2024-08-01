<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_profile".
 *
 * @property int $id
 * @property int $student_id
 * @property int $last_login
 * @property string|null $agniveer_batch_id
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property Student $student
 */
class StudentProfile extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_profile';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'last_login'], 'required'],
            [['student_id', 'last_login', 'created_on', 'modified_on'], 'integer'],
            [['agniveer_batch_id'], 'string', 'max' => 20],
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
            'last_login' => 'Last Login',
            'agniveer_batch_id' => 'Agniveer Batch ID',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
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
