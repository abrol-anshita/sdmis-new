<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "fee_detail".
 *
 * @property int $id
 * @property int $fee_id
 * @property string|null $fee_type_id
 * @property int|null $fee_type
 * @property float $amount
 * @property int|null $no_of_days
 * @property string|null $with_effect_date
 * @property int|null $display_order
 * @property int $is_active
 * @property int|null $is_deleted
 * @property int|null $created_on
 * @property int $created_by
 * @property int|null $modified_on
 * @property int|null $modified_by
 *
 * @property User $createdBy
 * @property Fee $fee
 * @property User $modifiedBy
 */
class FeeDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'fee_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fee_id', 'amount', 'created_by'], 'required'],
            [['fee_id', 'fee_type', 'no_of_days', 'display_order', 'is_active', 'is_deleted', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['fee_type_id'], 'string'],
            [['amount'], 'number'],
            [['with_effect_date'], 'safe'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['fee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Fee::className(), 'targetAttribute' => ['fee_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fee_id' => 'Fee ID',
            'fee_type_id' => 'Fee Type ID',
            'fee_type' => 'Fee Type',
            'amount' => 'Amount',
            'no_of_days' => 'No Of Days',
            'with_effect_date' => 'With Effect Date',
            'display_order' => 'Display Order',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'modified_by' => 'Modified By',
        ];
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
     * Gets query for [[Fee]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFee()
    {
        return $this->hasOne(Fee::className(), ['id' => 'fee_id']);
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
}
