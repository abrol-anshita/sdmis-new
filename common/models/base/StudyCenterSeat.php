<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_seat".
 *
 * @property int $study_center_id
 * @property int $stream_code
 * @property int $block_code
 * @property int $seats_available
 * @property int $seats_consumed
 * @property int $preference1
 * @property int $preference2
 * @property int $preference3
 * @property int $academic_year_code
 * @property string $study_center_seatcol
 *
 * @property AcademicYear $academicYearCode
 * @property StudyCenter $studyCenter
 * @property Block $blockCode
 * @property Stream $streamCode
 */
class StudyCenterSeat extends \yii\db\ActiveRecord
{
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
            [['study_center_id', 'stream_code', 'block_code', 'academic_year_code', 'study_center_seatcol'], 'required'],
            [['study_center_id', 'stream_code', 'block_code', 'seats_available', 'seats_consumed', 'preference1', 'preference2', 'preference3', 'academic_year_code'], 'integer'],
            [['study_center_seatcol'], 'string', 'max' => 45],
            [['study_center_id', 'stream_code', 'block_code', 'academic_year_code'], 'unique', 'targetAttribute' => ['study_center_id', 'stream_code', 'block_code', 'academic_year_code']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_center_id' => 'id']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'study_center_id' => Yii::t('app', 'Study Center ID'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'seats_available' => Yii::t('app', 'Seats Available'),
            'seats_consumed' => Yii::t('app', 'Seats Consumed'),
            'preference1' => Yii::t('app', 'Preference1'),
            'preference2' => Yii::t('app', 'Preference2'),
            'preference3' => Yii::t('app', 'Preference3'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'study_center_seatcol' => Yii::t('app', 'Study Center Seatcol'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }
}
