<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_book_track".
 *
 * @property int $student_id
 * @property string $reference_no
 * @property string $trackingno
 *
 * @property Student $student
 */
class StudentBookTrack extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_book_track';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id'], 'integer'],
            [['reference_no'], 'string', 'max' => 11],
            [['trackingno'], 'string', 'max' => 13],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'student_id' => Yii::t('app', 'Student ID'),
            'reference_no' => Yii::t('app', 'Reference No'),
            'trackingno' => Yii::t('app', 'Trackingno'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
