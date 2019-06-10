<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "media_process".
 *
 * @property int $id
 * @property int $academic_year_code
 * @property int $stream_code
 * @property int $block_code
 * @property string $enrollment_no
 * @property int $is_special_category
 * @property string $type
 * @property string $media_path
 * @property int $form_step
 * @property int $is_processed
 * @property int $created_on
 * @property int $modified_on
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Student $enrollmentNo
 * @property Media $mediaPath
 */
class MediaProcess extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'media_process';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['academic_year_code', 'stream_code', 'block_code', 'enrollment_no'], 'required'],
            [['academic_year_code', 'stream_code', 'block_code', 'is_special_category', 'form_step', 'is_processed', 'created_on', 'modified_on'], 'integer'],
            [['enrollment_no'], 'string', 'max' => 12],
            [['type'], 'string', 'max' => 10],
            [['media_path'], 'string', 'max' => 765],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code', 'stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code', 'stream_code' => 'stream_code']],
            [['enrollment_no'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['enrollment_no' => 'enrollment_no']],
            [['media_path'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_path' => 'cdn_path']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'enrollment_no' => Yii::t('app', 'Enrollment No'),
            'is_special_category' => Yii::t('app', 'Is Special Category'),
            'type' => Yii::t('app', 'Type'),
            'media_path' => Yii::t('app', 'Media Path'),
            'form_step' => Yii::t('app', 'Form Step'),
            'is_processed' => Yii::t('app', 'Is Processed'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code', 'stream_code' => 'stream_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEnrollmentNo()
    {
        return $this->hasOne(Student::className(), ['enrollment_no' => 'enrollment_no']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMediaPath()
    {
        return $this->hasOne(Media::className(), ['cdn_path' => 'media_path']);
    }
}
