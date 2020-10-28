<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_stats".
 *
 * @property int $id
 * @property string $guid
 * @property int $result_type
 * @property int $media_id
 * @property string $file_name
 * @property int $total
 * @property int $success
 * @property int $processed
 * @property int $failed
 * @property int $modified_on
 * @property int $created_on
 *
 * @property ResultBasket[] $resultBaskets
 * @property ResultMedia $media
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
            [['result_type', 'media_id', 'total', 'success', 'processed', 'failed', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['file_name'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => ResultMedia::className(), 'targetAttribute' => ['media_id' => 'id']],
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
            'result_type' => Yii::t('app', 'Result Type'),
            'media_id' => Yii::t('app', 'Media ID'),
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
        return $this->hasMany(ResultBasket::className(), ['result_stats_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(ResultMedia::className(), ['id' => 'media_id']);
    }
}
