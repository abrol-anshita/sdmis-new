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
 * @property string $last_payment_date
 * @property string $last_verification_date
 * @property string $exam_fee_start_date
 * @property string $exam_fee_end_date
 * @property string $exam_fee_extended_date
 * @property string $exam_data_download_date
 * @property string $last_document_upload_date
 * @property string $tma_fee_start_date
 * @property string $tma_fee_end_date
 * @property string $tma_fee_extended_date
 * @property int $exam_year
 * @property int $exam_month
 * @property string $exam_valid_from
 * @property string $exam_valid_upto
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 * @property string $tma_start_date_ai
 * @property string $tma_end_date_ai
 * @property string $tma_start_date_rc
 * @property string $tma_end_date_rc
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property User $createdBy
 * @property User $modifiedBy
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
            [['stream_code', 'block_code', 'academic_year_code', 'start_date', 'end_date', 'extension_date', 'last_confirm_date', 'last_payment_date', 'exam_fee_start_date', 'exam_fee_end_date', 'exam_fee_extended_date', 'exam_data_download_date', 'exam_year', 'exam_month', 'exam_valid_from', 'exam_valid_upto'], 'required'],
            [['stream_code', 'block_code', 'academic_year_code', 'exam_year', 'exam_month', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['start_date', 'end_date', 'extension_date', 'last_confirm_date', 'last_payment_date', 'last_verification_date', 'exam_fee_start_date', 'exam_fee_end_date', 'exam_fee_extended_date', 'exam_data_download_date', 'last_document_upload_date', 'tma_fee_start_date', 'tma_fee_end_date', 'tma_fee_extended_date', 'exam_valid_from', 'exam_valid_upto', 'tma_start_date_ai', 'tma_end_date_ai', 'tma_start_date_rc', 'tma_end_date_rc'], 'safe'],
            [['block_code', 'academic_year_code'], 'unique', 'targetAttribute' => ['block_code', 'academic_year_code']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code', 'stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code', 'stream_code' => 'stream_code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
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
            'last_payment_date' => Yii::t('app', 'Last Payment Date'),
            'last_verification_date' => Yii::t('app', 'Last Verification Date'),
            'exam_fee_start_date' => Yii::t('app', 'Exam Fee Start Date'),
            'exam_fee_end_date' => Yii::t('app', 'Exam Fee End Date'),
            'exam_fee_extended_date' => Yii::t('app', 'Exam Fee Extended Date'),
            'exam_data_download_date' => Yii::t('app', 'Exam Data Download Date'),
            'last_document_upload_date' => Yii::t('app', 'Last Document Upload Date'),
            'tma_fee_start_date' => Yii::t('app', 'Tma Fee Start Date'),
            'tma_fee_end_date' => Yii::t('app', 'Tma Fee End Date'),
            'tma_fee_extended_date' => Yii::t('app', 'Tma Fee Extended Date'),
            'exam_year' => Yii::t('app', 'Exam Year'),
            'exam_month' => Yii::t('app', 'Exam Month'),
            'exam_valid_from' => Yii::t('app', 'Exam Valid From'),
            'exam_valid_upto' => Yii::t('app', 'Exam Valid Upto'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'tma_start_date_ai' => Yii::t('app', 'Tma Start Date Ai'),
            'tma_end_date_ai' => Yii::t('app', 'Tma End Date Ai'),
            'tma_start_date_rc' => Yii::t('app', 'Tma Start Date Rc'),
            'tma_end_date_rc' => Yii::t('app', 'Tma End Date Rc'),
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
        return $this->hasOne(Block::className(), ['code' => 'block_code', 'stream_code' => 'stream_code']);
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
}
