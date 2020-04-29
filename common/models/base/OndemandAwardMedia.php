<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "ondemand_award_media".
 *
 * @property int $id
 * @property string $guid
 * @property string $filename
 * @property string $filepath
 * @property int $filesize
 * @property string $filetype
 * @property string $cdn_path
 * @property int $media_id
 * @property int $total_rows
 * @property int $success_rows
 * @property int $processed_rows
 * @property int $failed_rows
 * @property int $created_on
 * @property int $modified_on
 * @property int $created_by
 * @property int $modified_by
 *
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
            [['filename'], 'required'],
            [['filesize', 'media_id', 'total_rows', 'success_rows', 'processed_rows', 'failed_rows', 'created_on', 'modified_on', 'created_by', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['filename', 'filepath', 'filetype', 'cdn_path'], 'string', 'max' => 255],
            [['guid'], 'unique'],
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
            'filename' => Yii::t('app', 'Filename'),
            'filepath' => Yii::t('app', 'Filepath'),
            'filesize' => Yii::t('app', 'Filesize'),
            'filetype' => Yii::t('app', 'Filetype'),
            'cdn_path' => Yii::t('app', 'Cdn Path'),
            'media_id' => Yii::t('app', 'Media ID'),
            'total_rows' => Yii::t('app', 'Total Rows'),
            'success_rows' => Yii::t('app', 'Success Rows'),
            'processed_rows' => Yii::t('app', 'Processed Rows'),
            'failed_rows' => Yii::t('app', 'Failed Rows'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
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
