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
 * @property string $last_confirm_date
 * @property string $exam_fee_start_date
 * @property string $exam_fee_end_date
 * @property string $exam_fee_extended_date
 * @property string $exam_data_download_date
 * @property int $exam_year
 * @property int $exam_month
 * @property int $exam_valid_upto_year
 * @property int $exam_valid_upto_month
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
            [['stream_code', 'block_code', 'academic_year_code', 'start_date', 'end_date', 'extension_date', 'exam_year', 'exam_month', 'exam_valid_upto_year', 'exam_valid_upto_month', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'required'],
            [['stream_code', 'block_code', 'academic_year_code', 'exam_year', 'exam_month', 'exam_valid_upto_year', 'exam_valid_upto_month', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['start_date', 'end_date', 'extension_date', 'last_confirm_date', 'exam_fee_start_date', 'exam_fee_end_date', 'exam_fee_extended_date', 'exam_data_download_date'], 'safe'],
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
            'stream_code' => Yii::t('app', 'Stream Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'academic_year_code' => Yii::t('app', 'Academic Year Code'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'extension_date' => Yii::t('app', 'Extension Date'),
            'last_confirm_date' => Yii::t('app', 'Last Confirm Date'),
            'exam_fee_start_date' => Yii::t('app', 'Exam Fee Start Date'),
            'exam_fee_end_date' => Yii::t('app', 'Exam Fee End Date'),
            'exam_fee_extended_date' => Yii::t('app', 'Exam Fee Extended Date'),
            'exam_data_download_date' => Yii::t('app', 'Exam Data Download Date'),
            'exam_year' => Yii::t('app', 'Exam Year'),
            'exam_month' => Yii::t('app', 'Exam Month'),
            'exam_valid_upto_year' => Yii::t('app', 'Exam Valid Upto Year'),
            'exam_valid_upto_month' => Yii::t('app', 'Exam Valid Upto Month'),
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
