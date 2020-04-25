<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "fee".
 *
 * @property int $id
 * @property string $guid
 * @property int $admission_type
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
 * @property AcademicYear $academicYearCode
 * @property Course $courseCode
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Stream $streamCode
 * @property FeeDetail[] $feeDetails
 */
class Fee extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'fee';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'academic_year_code', 'stream_code', 'course_code', 'created_by'], 'required'],
            [['admission_type', 'academic_year_code', 'stream_code', 'course_code', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['guid'], 'unique'],
            [['academic_year_code', 'stream_code', 'course_code', 'admission_type'], 'unique', 'targetAttribute' => ['academic_year_code', 'stream_code', 'course_code', 'admission_type']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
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
            'admission_type' => Yii::t('app', 'Admission Type'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'course_code' => Yii::t('app', 'Course Code'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'modified_by' => Yii::t('app', 'Modified By'),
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
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFeeDetails()
    {
        return $this->hasMany(FeeDetail::className(), ['fee_id' => 'id']);
    }
}
