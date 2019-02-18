<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "block_date".
 *
 * @property int $stream_code
 * @property int $block_code
 * @property int $academic_year_code
 * @property string $start_date
 * @property string $end_date
 * @property string $extension_date
 * @property string $exam_start_date
 * @property string $exam_end_date
 * @property string $exam_extended_date
 * @property string $exam_data_download_date
 * @property string $last_confirm_date
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Stream $streamCode
 */
class BlockDate extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'block_date';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['stream_code', 'block_code', 'academic_year_code', 'created_by', 'modified_by'], 'required'],
            [['stream_code', 'block_code', 'academic_year_code', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['exam_data_download_date'], 'safe'],
            [['start_date', 'end_date', 'extension_date', 'exam_start_date', 'exam_end_date', 'exam_extended_date', 'last_confirm_date'], 'string', 'max' => 20],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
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
            'stream_code' => 'Stream Code',
            'block_code' => 'Block Code',
            'academic_year_code' => 'Academic Year Code',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'extension_date' => 'Extension Date',
            'exam_start_date' => 'Exam Start Date',
            'exam_end_date' => 'Exam End Date',
            'exam_extended_date' => 'Exam Extended Date',
            'exam_data_download_date' => 'Exam Data Download Date',
            'last_confirm_date' => 'Last Confirm Date',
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
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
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
}
