<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_study_center".
 *
 * @property int $id
 * @property string $guid
 * @property int $student_id
 * @property int $study_center_code
 * @property int $perference
 * @property int $modified_on
 * @property int $created_on
 */
class StudentStudyCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_study_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'study_center_code', 'perference', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 40],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'student_id' => Yii::t('app', 'Student ID'),
            'study_center_code' => Yii::t('app', 'Study Center Code'),
            'perference' => Yii::t('app', 'Perference'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }
}
