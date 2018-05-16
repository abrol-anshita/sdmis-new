<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "seats_available".
 *
 * @property string $study_center_code
 * @property string $stream_code
 * @property string $block_code
 * @property string $seats_available
 * @property string $seats_consumed
 * @property string $academic_year_code
 */
class SeatsAvailable extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'seats_available';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_code', 'stream_code', 'block_code'], 'string', 'max' => 6],
            [['seats_available', 'seats_consumed'], 'string', 'max' => 20],
            [['academic_year_code'], 'string', 'max' => 4],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'study_center_code' => Yii::t('app', 'Study Center Code'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'seats_available' => Yii::t('app', 'Seats Available'),
            'seats_consumed' => Yii::t('app', 'Seats Consumed'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
        ];
    }
}
