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
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Stream $streamCode
 */
class BlockDate extends \yii\db\ActiveRecord
{
    public static function primaryKey()
    {
        return ['stream_code', 'block_code', 'academic_year_code'];
    }
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'block_date';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['stream_code', 'block_code', 'academic_year_code', 'start_date', 'end_date'], 'required'],
            [['block_code', 'academic_year_code', 'created_on', 'created_by', 'modified_on', 'modified_by', 'is_active', 'is_deleted'], 'integer'],
            [['stream_code'], 'string', 'max' => 10],
            [['start_date', 'end_date', 'extension_date', 'last_confirm_date'], 'string', 'max' => 20],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::className(), 'targetAttribute' => ['stream_code' => 'code']],
            ['start_date','validateDates'],
            ['extension_date','validateExtensionDate'],
            [['stream_code', 'block_code', 'academic_year_code'], 'unique', 'targetAttribute' => ['stream_code', 'block_code', 'academic_year_code'], 'comboNotUnique' => 'The combination of Stream Code, Block Code and Academic Year Code has already been taken.'],
        ];
    }
    
    public function validateDates(){
        $startDate = new \DateTime($this->start_date);
        $endDate = new \DateTime($this->end_date);
        if($startDate > $endDate){
            $this->addError('start_date','Please give correct Start and End dates');
            $this->addError('end_date','Please give correct Start and End dates');
        }
    }
    public function validateExtensionDate(){
        $extensionDate = new \DateTime($this->extension_date);
        $endDate = new \DateTime($this->end_date);
        if($endDate > $extensionDate){
            $this->addError('extension_date','Please give correct End and Extension dates');
        }
    }
    /**
     * @inheritdoc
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
            'last_confirm_date' => 'Last Confirmation Date',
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
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }
}
