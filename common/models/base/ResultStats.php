<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "result_stats".
 *
 * @property int $id
 * @property string|null $guid
 * @property int|null $result_type
 * @property int|null $exam_year
 * @property string|null $exam_block
 * @property int|null $media_id
 * @property string|null $file_name
 * @property int|null $total
 * @property int|null $success
 * @property int|null $processed
 * @property int|null $failed
 * @property int|null $modified_on
 * @property int|null $created_on
 * @property string|null $result_date
 *
 * @property ResultMedia $media
 * @property ResultBasketOld[] $resultBasketOlds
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
            [['result_type', 'exam_year', 'media_id', 'total', 'success', 'processed', 'failed', 'modified_on', 'created_on'], 'integer'],
            [['result_date'], 'safe'],
            [['guid'], 'string', 'max' => 36],
            [['exam_block'], 'string', 'max' => 16],
            [['file_name'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => ResultMedia::class, 'targetAttribute' => ['media_id' => 'id']],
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
            'result_type' => 'Result Type',
            'exam_year' => 'Exam Year',
            'exam_block' => 'Exam Block',
            'media_id' => 'Media ID',
            'file_name' => 'File Name',
            'total' => 'Total',
            'success' => 'Success',
            'processed' => 'Processed',
            'failed' => 'Failed',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
            'result_date' => 'Result Date',
        ];
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(ResultMedia::class, ['id' => 'media_id']);
    }

    /**
     * Gets query for [[ResultBasketOlds]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultBasketOlds()
    {
        return $this->hasMany(ResultBasketOld::class, ['result_stats_id' => 'id']);
    }
}
