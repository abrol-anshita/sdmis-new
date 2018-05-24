<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "fees".
 *
 * @property int $id
 * @property string $guid
 * @property int $academic_year_code
 * @property int $stream_code
 * @property int $course_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property FeeDetail[] $feeDetails
 * @property Course $courseCode
 * @property AcademicYear $sessionCode
 * @property Stream $streamCode
 */
class Fees extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'fees';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['guid', 'academic_year_code', 'stream_code', 'course_code'], 'required'],
            [['academic_year_code', 'course_code', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['stream_code', 'is_active', 'is_deleted'], 'integer'],
            [['guid'], 'unique'],
            [['academic_year_code', 'stream_code', 'course_code'], 'unique', 'targetAttribute' => ['academic_year_code', 'stream_code', 'course_code'], 'comboNotUnique' => 'The combination of Academic Year Code, Stream Code and Course Code has already been taken.'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'academic_year_code' => 'Academic Year Code',
            'stream_code' => 'Stream Code',
            'course_code' => 'Course Code',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFeeDetails()
    {
        return $this->hasMany(FeeDetail::className(), ['fee_id' => 'id']);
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
    public function getSessionCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }
}
