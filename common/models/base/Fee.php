<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "fee".
 *
 * @property int $id
 * @property string $guid
 * @property int|null $admission_type
 * @property int $academic_year_code
 * @property int $stream_code
 * @property int|null $block_code
 * @property int $category_id
 * @property int $course_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $created_on
 * @property int $created_by
 * @property int|null $modified_on
 * @property int|null $modified_by
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Course $courseCode
 * @property User $createdBy
 * @property FeeDetail[] $feeDetails
 * @property User $modifiedBy
 * @property Stream $streamCode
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
            [['admission_type', 'academic_year_code', 'stream_code', 'block_code', 'category_id', 'course_code', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['guid'], 'unique'],
            [['academic_year_code', 'stream_code', 'course_code', 'admission_type', 'category_id'], 'unique', 'targetAttribute' => ['academic_year_code', 'stream_code', 'course_code', 'admission_type', 'category_id']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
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
            'id' => 'ID',
            'guid' => 'Guid',
            'admission_type' => 'Admission Type',
            'academic_year_code' => 'Academic Year Code',
            'stream_code' => 'Stream Code',
            'block_code' => 'Block Code',
            'category_id' => 'Category ID',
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
     * Gets query for [[AcademicYearCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * Gets query for [[BlockCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
    }

    /**
     * Gets query for [[CourseCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * Gets query for [[FeeDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeeDetails()
    {
        return $this->hasMany(FeeDetail::className(), ['fee_id' => 'id']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[StreamCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }
}
