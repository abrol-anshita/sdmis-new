<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_stats".
 *
 * @property int $id
 * @property string $guid
 * @property int $media_id
 * @property int $exam_type 1 for ondemand, 2 for public exam
 * @property string $file_name
 * @property int $total
 * @property int $success
 * @property int $processed
 * @property int $failed
 * @property int $modified_on
 * @property int $created_on
 *
 * @property ResultBasket[] $resultBaskets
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
            [['media_id', 'exam_type', 'total', 'success', 'processed', 'failed', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['file_name'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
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
            'media_id' => Yii::t('app', 'Media ID'),
            'exam_type' => Yii::t('app', 'Exam Type'),
            'file_name' => Yii::t('app', 'File Name'),
            'total' => Yii::t('app', 'Total'),
            'success' => Yii::t('app', 'Success'),
            'processed' => Yii::t('app', 'Processed'),
            'failed' => Yii::t('app', 'Failed'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResultBaskets()
    {
        return $this->hasMany(ResultBasket::className(), ['RESULT_STATS_ID' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }
}
