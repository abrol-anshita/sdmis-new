<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "media".
 *
 * @property int $id
 * @property string $media_type
 * @property string $filename
 * @property string $filepath
 * @property int $filesize
 * @property string $filetype
 * @property int $width
 * @property int $height
 * @property string $caption
 * @property string $cdn_path
 * @property int $cdn_uploaded
 * @property int $modified_on
 * @property int $created_on
 */
class Media extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'media';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['filesize', 'width', 'height', 'cdn_uploaded', 'modified_on', 'created_on'], 'integer'],
            [['media_type'], 'string', 'max' => 30],
            [['filename', 'filepath', 'filetype', 'caption', 'cdn_path'], 'string', 'max' => 765],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'media_type' => Yii::t('app', 'Media Type'),
            'filename' => Yii::t('app', 'Filename'),
            'filepath' => Yii::t('app', 'Filepath'),
            'filesize' => Yii::t('app', 'Filesize'),
            'filetype' => Yii::t('app', 'Filetype'),
            'width' => Yii::t('app', 'Width'),
            'height' => Yii::t('app', 'Height'),
            'caption' => Yii::t('app', 'Caption'),
            'cdn_path' => Yii::t('app', 'Cdn Path'),
            'cdn_uploaded' => Yii::t('app', 'Cdn Uploaded'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }
}
