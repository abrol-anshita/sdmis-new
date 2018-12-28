<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_stats".
 *
 * @property int $id
 * @property int $media_id
 * @property string $file_name
 * @property int $total_record
 * @property int $success_record
 * @property int $failed_record
 * @property int $modified_on
 * @property int $created_on
 *
 * @property Media $media
 */
class ResultStats extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'result_stats';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['media_id', 'total_record', 'success_record', 'failed_record', 'modified_on', 'created_on'], 'integer'],
            [['file_name'], 'string', 'max' => 255],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'media_id' => 'Media ID',
            'file_name' => 'File Name',
            'total_record' => 'Total Record',
            'success_record' => 'Success Record',
            'failed_record' => 'Failed Record',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }
}
