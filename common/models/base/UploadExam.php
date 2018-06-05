<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "upload_exam".
 *
 * @property int $id
 * @property string $guid
 * @property int $course_code
 * @property int $subject_code
 * @property string $filename
 * @property string $date
 * @property resource $file_content
 * @property int $is_verified
 * @property int $created_by
 * @property int $created_on
 */
class UploadExam extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'upload_exam';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['course_code', 'subject_code', 'is_verified', 'created_by', 'created_on'], 'integer'],
            [['date'], 'safe'],
            [['file_content'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['filename'], 'string', 'max' => 255],
            [['guid'], 'unique'],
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
            'course_code' => Yii::t('app', 'Course Code'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'filename' => Yii::t('app', 'Filename'),
            'date' => Yii::t('app', 'Date'),
            'file_content' => Yii::t('app', 'File Content'),
            'is_verified' => Yii::t('app', 'Is Verified'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }
}
