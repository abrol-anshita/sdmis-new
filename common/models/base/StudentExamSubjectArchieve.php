<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_exam_subject_archieve".
 *
 * @property int $id
 * @property int $student_id
 * @property int $academic_year_code
 * @property int $block_code
 * @property int $subject_code
 * @property int $created_on
 * @property int $modified_on
 */
class StudentExamSubjectArchieve extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_exam_subject_archieve';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'student_id', 'academic_year_code', 'block_code', 'subject_code', 'created_on', 'modified_on'], 'integer'],
            [['student_id', 'subject_code'], 'required'],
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
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }
}
