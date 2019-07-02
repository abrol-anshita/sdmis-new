<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "other_fee_detail".
 *
 * @property int $other_fees_id
 * @property string $component_type
 * @property string $component_amount
 * @property double $unit_rate
 * @property int $no_of_unit
 * @property int $created_on
 * @property int $modified_on
 *
 * @property OtherFee $otherFees
 */
class OtherFeeDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'other_fee_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['other_fees_id'], 'required'],
            [['other_fees_id', 'no_of_unit', 'created_on', 'modified_on'], 'integer'],
            [['component_amount', 'unit_rate'], 'number'],
            [['component_type'], 'string', 'max' => 255],
            [['other_fees_id'], 'exist', 'skipOnError' => true, 'targetClass' => OtherFee::className(), 'targetAttribute' => ['other_fees_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'other_fees_id' => 'Other Fees ID',
            'component_type' => 'Component Type',
            'component_amount' => 'Component Amount',
            'unit_rate' => 'Unit Rate',
            'no_of_unit' => 'No Of Unit',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOtherFees()
    {
        return $this->hasOne(OtherFee::className(), ['id' => 'other_fees_id']);
    }
}
