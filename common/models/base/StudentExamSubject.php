<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_exam_subject".
 *
 * @property int $id
 * @property int $student_id
 * @property int|null $academic_year_code
 * @property int|null $block_code
 * @property int $subject_code
 * @property string|null $exam_date
 * @property int|null $is_appear
 * @property int|null $created_on
 * @property int|null $modified_on
 */
class StudentExamSubject extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_exam_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'subject_code'], 'required'],
            [['student_id', 'academic_year_code', 'block_code', 'subject_code', 'is_appear', 'created_on', 'modified_on'], 'integer'],
            [['exam_date'], 'safe'],
            [['student_id', 'subject_code'], 'unique', 'targetAttribute' => ['student_id', 'subject_code']],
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
            'academic_year_code' => 'Academic Year Code',
            'block_code' => 'Block Code',
            'subject_code' => 'Subject Code',
            'exam_date' => 'Exam Date',
            'is_appear' => 'Is Appear',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }
}
