<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_seat".
 *
 * @property int $study_center_id
 * @property string $stream_code
 * @property string $block_code
 * @property string $seats_available
 * @property string $seats_consumed
 * @property string $academic_year_code
 *
 * @property StudyCenter $studyCenterCode
 */
class StudyCenterSeat extends \yii\db\ActiveRecord
{
    public static function primaryKey()
    {
        return ['study_center_id', 'stream_code', 'block_code'];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center_seat';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_id'], 'integer'],
            [['stream_code', 'block_code'], 'string', 'max' => 6],
            [['seats_available', 'seats_consumed', 'preference1', 'preference2', 'preference3'], 'number'],
            [['academic_year_code'], 'string', 'max' => 4],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'study_center_id' => Yii::t('app', 'Study Center Code'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'seats_available' => Yii::t('app', 'Seats Available'),
            'seats_consumed' => Yii::t('app', 'Seats Consumed'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCode()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }
}
