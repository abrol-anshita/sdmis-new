<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "fee_detail".
 *
 * @property int $id
 * @property int $fee_id
 * @property string $fee_type_id
 * @property double $amount
 * @property int $is_active
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property Fees $fee
 */
class FeeDetail extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'fee_detail';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['fee_id', 'fee_type_id', 'amount'], 'required'],
            [['fee_id', 'created_on', 'created_by', 'modified_on', 'modified_by', 'display_order'], 'integer'],
            [['is_active', 'is_deleted'], 'integer'],
            [['amount', 'no_of_days'], 'number'],
            [['fee_type_id'], 'string'],
            [['fee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Fee::className(), 'targetAttribute' => ['fee_id' => 'id']],
            
            ['no_of_days', 'required', 'when' => function ($model) {
                return $model->fee_type_id == 'late_fee';
            }, 'whenClient' => "function (attribute, value) {
                return $('#feedetail-fee_type_id').val() == 'late_fee';
                }"
            ],
            
            ['amount', 'validateAmount', 'when' => function ($model) {
                return $model->fee_type_id == 'late_fee';
            }, 'whenClient' => "function (attribute, value) {
                return $('#feedetail-fee_type_id').val() == 'late_fee';
                }"
            ],
            
            [['fee_type_id', 'fee_id'], 'unique', 
                'targetAttribute' => ['fee_type_id', 'fee_id'], 
                'comboNotUnique' => 'You have already entered this fee type',
                'when' => function($model){
                    return $model->fee_type_id !== 'late_fee';
                }, 'whenClient' => "function (attribute, value) {
                    return $('#feedetail-fee_type_id').val() != 'late_fee';
                }"
            ],
        ];
    }
    
    public function validateAmount(){
        $feeDetails = self::find()
                ->where('fee_id =:feeId',[':feeId' => $this->fee_id])
                ->andWhere('fee_type_id =:feeTypeId',[':feeTypeId' => $this->fee_type_id])
                ->all();
        foreach ($feeDetails as $key => $value) {
            if($this->no_of_days >= $value->no_of_days){
                if($this->amount <=  $value->amount){
                    $this->addError('amount','Please enter correct amount');
                }
            }
            if($this->no_of_days <= $value->no_of_days){
                if($this->amount >=  $value->amount){
                    $this->addError('amount','Please enter correct amount');
                }
            }
        }
        
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fee_id' => 'Fee',
            'fee_type_id' => 'Fee Type',
            'amount' => 'Amount',
            'is_active' => 'Is Active',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
            'no_of_days' => 'No. of Days'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFee()
    {
        return $this->hasOne(Fee::className(), ['id' => 'fee_id']);
    }
}
