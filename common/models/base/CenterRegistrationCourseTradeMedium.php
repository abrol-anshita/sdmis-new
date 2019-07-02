<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "center_registration_course_trade_medium".
 *
 * @property int $id
 * @property int $center_registration_id
 * @property int $course_code
 * @property int $medium_code
 * @property int $trade_id
 * @property int $modified_by
 * @property int $modified_on
 *
 * @property CenterRegistration $centerRegistration
 * @property Course $courseCode
 * @property Medium $mediumCode
 * @property VocationalTrade $trade
 */
class CenterRegistrationCourseTradeMedium extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'center_registration_course_trade_medium';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['center_registration_id'], 'required'],
            [['center_registration_id', 'course_code', 'medium_code', 'trade_id', 'modified_by', 'modified_on'], 'integer'],
            [['center_registration_id'], 'exist', 'skipOnError' => true, 'targetClass' => CenterRegistration::className(), 'targetAttribute' => ['center_registration_id' => 'id']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::className(), 'targetAttribute' => ['medium_code' => 'code']],
            [['trade_id'], 'exist', 'skipOnError' => true, 'targetClass' => VocationalTrade::className(), 'targetAttribute' => ['trade_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'center_registration_id' => 'Center Registration ID',
            'course_code' => 'Course Code',
            'medium_code' => 'Medium Code',
            'trade_id' => 'Trade ID',
            'modified_by' => 'Modified By',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistration()
    {
        return $this->hasOne(CenterRegistration::className(), ['id' => 'center_registration_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMediumCode()
    {
        return $this->hasOne(Medium::className(), ['code' => 'medium_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTrade()
    {
        return $this->hasOne(VocationalTrade::className(), ['id' => 'trade_id']);
    }
}
