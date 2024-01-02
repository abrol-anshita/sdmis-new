<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center_datesheet".
 *
 * @property int $id
 * @property string|null $guid
 * @property int $study_center_id
 * @property int $academic_year_code
 * @property int $stream_code
 * @property int $block_code
 * @property int $media_id
 * @property int|null $is_active
 * @property int $created_by
 * @property int|null $created_on
 * @property int|null $modified_by
 * @property int|null $modified_on
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property User $createdBy
 * @property Media $media
 * @property User $modifiedBy
 * @property Stream $streamCode
 * @property StudyCenter $studyCenter
 */
class StudyCenterDatesheet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center_datesheet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_center_id', 'academic_year_code', 'stream_code', 'block_code', 'media_id'], 'required'],
            [['study_center_id', 'academic_year_code', 'stream_code', 'block_code', 'media_id', 'is_active', 'created_by', 'created_on', 'modified_by', 'modified_on'], 'integer'],
            [['guid'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::class, 'targetAttribute' => ['academic_year_code' => 'code']],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::class, 'targetAttribute' => ['study_center_id' => 'id']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::class, 'targetAttribute' => ['block_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::class, 'targetAttribute' => ['media_id' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['modified_by' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::class, 'targetAttribute' => ['stream_code' => 'code']],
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
            'study_center_id' => 'Study Center ID',
            'academic_year_code' => 'Academic Year Code',
            'stream_code' => 'Stream Code',
            'block_code' => 'Block Code',
            'media_id' => 'Media ID',
            'is_active' => 'Is Active',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
            'modified_by' => 'Modified By',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[AcademicYearCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::class, ['code' => 'academic_year_code']);
    }

    /**
     * Gets query for [[BlockCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::class, ['code' => 'block_code']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::class, ['id' => 'media_id']);
    }

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::class, ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[StreamCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::class, ['code' => 'stream_code']);
    }

    /**
     * Gets query for [[StudyCenter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::class, ['id' => 'study_center_id']);
    }
}
