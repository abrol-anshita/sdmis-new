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
 * @property string|null $last_verification_date
 * @property string|null $ondemand_start_date
 * @property string|null $ondemand_end_date
 * @property string|null $ondemand_practical_start_date
 * @property string|null $ondemand_practical_end_date
 * @property string $exam_fee_start_date
 * @property string $exam_fee_end_date
 * @property string $exam_fee_extended_date
 * @property string $exam_data_download_date
 * @property string|null $fa_fee_start_date
 * @property string|null $fa_fee_end_date
 * @property string|null $fa_fee_extended_date
 * @property string|null $last_document_upload_date
 * @property string|null $tma_fee_start_date
 * @property string|null $tma_fee_end_date
 * @property string|null $tma_fee_extended_date
 * @property int $exam_year
 * @property int $exam_month
 * @property string $exam_valid_from
 * @property string $exam_valid_upto
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $created_on
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $modified_by
 * @property string|null $tma_start_date_ai
 * @property string|null $tma_end_date_ai
 * @property string|null $tma_start_date_rc
 * @property string|null $tma_end_date_rc
 * @property string|null $tma_receiving_start_date
 * @property string|null $tma_receiving_end_date
 * @property string|null $tma_receiving_start_date_rc
 * @property string|null $tma_receiving_end_date_rc
 * @property string|null $datesheet_upload_start_date
 * @property string|null $datesheet_upload_end_date
 * @property int $is_pcp_active
 *
 * @property AcademicYear $academicYearCode
 * @property User $createdBy
 * @property User $modifiedBy
 * @property Block $streamCode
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
            [['last_verification_date', 'ondemand_start_date', 'ondemand_end_date', 'ondemand_practical_start_date', 'ondemand_practical_end_date', 'fa_fee_start_date', 'fa_fee_end_date', 'fa_fee_extended_date', 'last_document_upload_date', 'tma_fee_start_date', 'tma_fee_end_date', 'tma_fee_extended_date', 'created_on', 'created_by', 'modified_on', 'modified_by', 'tma_start_date_ai', 'tma_end_date_ai', 'tma_start_date_rc', 'tma_end_date_rc', 'tma_receiving_start_date', 'tma_receiving_end_date', 'tma_receiving_start_date_rc', 'tma_receiving_end_date_rc', 'datesheet_upload_start_date', 'datesheet_upload_end_date'], 'default', 'value' => null],
            [['is_active'], 'default', 'value' => 1],
            [['is_pcp_active'], 'default', 'value' => 0],
            [['stream_code', 'block_code', 'academic_year_code', 'start_date', 'end_date', 'extension_date', 'last_confirm_date', 'last_payment_date', 'exam_fee_start_date', 'exam_fee_end_date', 'exam_fee_extended_date', 'exam_data_download_date', 'exam_year', 'exam_month', 'exam_valid_from', 'exam_valid_upto'], 'required'],
            [['stream_code', 'block_code', 'academic_year_code', 'exam_year', 'exam_month', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by', 'is_pcp_active'], 'integer'],
            [['start_date', 'end_date', 'extension_date', 'last_confirm_date', 'last_payment_date', 'last_verification_date', 'ondemand_start_date', 'ondemand_end_date', 'ondemand_practical_start_date', 'ondemand_practical_end_date', 'exam_fee_start_date', 'exam_fee_end_date', 'exam_fee_extended_date', 'exam_data_download_date', 'fa_fee_start_date', 'fa_fee_end_date', 'fa_fee_extended_date', 'last_document_upload_date', 'tma_fee_start_date', 'tma_fee_end_date', 'tma_fee_extended_date', 'exam_valid_from', 'exam_valid_upto', 'tma_start_date_ai', 'tma_end_date_ai', 'tma_start_date_rc', 'tma_end_date_rc', 'tma_receiving_start_date', 'tma_receiving_end_date', 'tma_receiving_start_date_rc', 'tma_receiving_end_date_rc', 'datesheet_upload_start_date', 'datesheet_upload_end_date'], 'safe'],
            [['block_code', 'academic_year_code'], 'unique', 'targetAttribute' => ['block_code', 'academic_year_code']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::class, 'targetAttribute' => ['academic_year_code' => 'code']],
            [['stream_code', 'block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::class, 'targetAttribute' => ['stream_code' => 'stream_code', 'block_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['modified_by' => 'id']],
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
            'last_confirm_date' => 'Last Confirm Date',
            'last_payment_date' => 'Last Payment Date',
            'last_verification_date' => 'Last Verification Date',
            'ondemand_start_date' => 'Ondemand Start Date',
            'ondemand_end_date' => 'Ondemand End Date',
            'ondemand_practical_start_date' => 'Ondemand Practical Start Date',
            'ondemand_practical_end_date' => 'Ondemand Practical End Date',
            'exam_fee_start_date' => 'Exam Fee Start Date',
            'exam_fee_end_date' => 'Exam Fee End Date',
            'exam_fee_extended_date' => 'Exam Fee Extended Date',
            'exam_data_download_date' => 'Exam Data Download Date',
            'fa_fee_start_date' => 'Fa Fee Start Date',
            'fa_fee_end_date' => 'Fa Fee End Date',
            'fa_fee_extended_date' => 'Fa Fee Extended Date',
            'last_document_upload_date' => 'Last Document Upload Date',
            'tma_fee_start_date' => 'Tma Fee Start Date',
            'tma_fee_end_date' => 'Tma Fee End Date',
            'tma_fee_extended_date' => 'Tma Fee Extended Date',
            'exam_year' => 'Exam Year',
            'exam_month' => 'Exam Month',
            'exam_valid_from' => 'Exam Valid From',
            'exam_valid_upto' => 'Exam Valid Upto',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
            'tma_start_date_ai' => 'Tma Start Date Ai',
            'tma_end_date_ai' => 'Tma End Date Ai',
            'tma_start_date_rc' => 'Tma Start Date Rc',
            'tma_end_date_rc' => 'Tma End Date Rc',
            'tma_receiving_start_date' => 'Tma Receiving Start Date',
            'tma_receiving_end_date' => 'Tma Receiving End Date',
            'tma_receiving_start_date_rc' => 'Tma Receiving Start Date Rc',
            'tma_receiving_end_date_rc' => 'Tma Receiving End Date Rc',
            'datesheet_upload_start_date' => 'Datesheet Upload Start Date',
            'datesheet_upload_end_date' => 'Datesheet Upload End Date',
            'is_pcp_active' => 'Is Pcp Active',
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
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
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
        return $this->hasOne(Block::class, ['stream_code' => 'stream_code', 'code' => 'block_code']);
    }

}
