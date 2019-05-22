<?php

namespace result\models\base;

use Yii;

/**
 * This is the model class for table "result_media".
 *
 * @property int $id
 * @property string $filename
 * @property string $filepath
 * @property int $filesize
 * @property string $filetype
 * @property int $width
 * @property int $height
 * @property string $cdn_path
 * @property string $uploaded_date
 * @property int $created_on
 *
 * @property ResultArchieve[] $resultArchieves
 */
class ResultMedia extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_media';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['filename'], 'required'],
            [['filesize', 'width', 'height', 'created_on'], 'integer'],
            [['uploaded_date'], 'safe'],
            [['filename', 'filepath', 'filetype', 'cdn_path'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'filename' => Yii::t('app', 'Filename'),
            'filepath' => Yii::t('app', 'Filepath'),
            'filesize' => Yii::t('app', 'Filesize'),
            'filetype' => Yii::t('app', 'Filetype'),
            'width' => Yii::t('app', 'Width'),
            'height' => Yii::t('app', 'Height'),
            'cdn_path' => Yii::t('app', 'Cdn Path'),
            'uploaded_date' => Yii::t('app', 'Uploaded Date'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResultArchieves()
    {
        return $this->hasMany(ResultArchieve::className(), ['result_media_id' => 'id']);
    }
}
