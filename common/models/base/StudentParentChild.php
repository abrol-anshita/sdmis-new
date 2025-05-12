<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_parent_child".
 *
 * @property int $id
 * @property int $student_id
 * @property int|null $type
 * @property int|null $parent_id
 * @property int|null $child_id
 * @property int|null $created_on
 *
 * @property Student $child
 * @property Student $parent
 * @property Student $student
 */
class StudentParentChild extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_parent_child';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id'], 'required'],
            [['student_id', 'type', 'parent_id', 'child_id', 'created_on'], 'integer'],
            [['student_id', 'parent_id'], 'unique', 'targetAttribute' => ['student_id', 'parent_id']],
            [['student_id', 'child_id'], 'unique', 'targetAttribute' => ['student_id', 'child_id']],
            [['child_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::class, 'targetAttribute' => ['child_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::class, 'targetAttribute' => ['student_id' => 'id']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::class, 'targetAttribute' => ['parent_id' => 'id']],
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
            'parent_id' => 'Parent ID',
            'child_id' => 'Child ID',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[Child]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChild()
    {
        return $this->hasOne(Student::class, ['id' => 'child_id']);
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(Student::class, ['id' => 'parent_id']);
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
