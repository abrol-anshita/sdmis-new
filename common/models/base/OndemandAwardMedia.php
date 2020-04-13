<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "ondemand_award_media".
 *
 * @property int $id
 * @property string|null $guid
 * @property string $filename
 * @property string|null $filepath
 * @property int|null $filesize
 * @property string|null $filetype
 * @property string|null $cdn_path
 * @property int|null $media_id
 * @property int|null $total_rows
 * @property int|null $success_rows
 * @property int|null $processed_rows
 * @property int|null $failed_rows
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property int|null $created_by
 * @property int|null $modified_by
 *
 * @property Student $createdBy
 * @property Media $media
 * @property Student $modifiedBy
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
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['modified_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'filename' => 'Filename',
            'filepath' => 'Filepath',
            'filesize' => 'Filesize',
            'filetype' => 'Filetype',
            'cdn_path' => 'Cdn Path',
            'media_id' => 'Media ID',
            'total_rows' => 'Total Rows',
            'success_rows' => 'Success Rows',
            'processed_rows' => 'Processed Rows',
            'failed_rows' => 'Failed Rows',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Student::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(Student::className(), ['id' => 'modified_by']);
    }
}
