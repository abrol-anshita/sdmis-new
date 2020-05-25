<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "ondemand_award_media".
 *
 * @property int $id
 * @property string $guid
 * @property int $academic_year_code
 * @property int $block_code
 * @property string $filename
 * @property int $media_id
 * @property int $total_rows
 * @property int $success_rows
 * @property int $processed_rows
 * @property int $failed_rows
 * @property int $is_processed
 * @property int $beanstalk_job_id
 * @property int $created_on
 * @property int $modified_on
 * @property int $created_by
 * @property int $modified_by
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property User $createdBy
 * @property Media $media
 * @property User $modifiedBy
 */
class OndemandAwardMedia extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ondemand_award_media';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['academic_year_code', 'block_code', 'filename'], 'required'],
            [['academic_year_code', 'block_code', 'media_id', 'total_rows', 'success_rows', 'processed_rows', 'failed_rows', 'is_processed', 'beanstalk_job_id', 'created_on', 'modified_on', 'created_by', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['filename'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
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
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'filename' => Yii::t('app', 'Filename'),
            'media_id' => Yii::t('app', 'Media ID'),
            'total_rows' => Yii::t('app', 'Total Rows'),
            'success_rows' => Yii::t('app', 'Success Rows'),
            'processed_rows' => Yii::t('app', 'Processed Rows'),
            'failed_rows' => Yii::t('app', 'Failed Rows'),
            'is_processed' => Yii::t('app', 'Is Processed'),
            'beanstalk_job_id' => Yii::t('app', 'Beanstalk Job ID'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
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
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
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
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }
}
