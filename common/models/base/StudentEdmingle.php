<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_edmingle".
 *
 * @property int $id
 * @property int $student_id
 * @property int $edmingle_id
 * @property int|null $package_id
 * @property int|null $created_by
 * @property int|null $created_on
 *
 * @property Student $student
 */
class StudentEdmingle extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_edmingle';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'edmingle_id'], 'required'],
            [['student_id', 'edmingle_id', 'package_id', 'created_by', 'created_on'], 'integer'],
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
            'edmingle_id' => 'Edmingle ID',
            'package_id' => 'Package ID',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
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
