<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "transaction_detail".
 *
 * @property int $id
 * @property int $transaction_id
 * @property string $type
 * @property string $unit_amount
 * @property int $no_of_unit
 * @property string $total_amount
 * @property string $description
 * @property int $created_on
 *
 * @property Transaction $transaction
 */
class TransactionDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'transaction_id'], 'required'],
            [['id', 'transaction_id', 'no_of_unit', 'created_on'], 'integer'],
            [['unit_amount', 'total_amount'], 'number'],
            [['description'], 'string'],
            [['type'], 'string', 'max' => 100],
            [['id'], 'unique'],
            [['transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => Transaction::className(), 'targetAttribute' => ['transaction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'transaction_id' => Yii::t('app', 'Transaction ID'),
            'type' => Yii::t('app', 'Type'),
            'unit_amount' => Yii::t('app', 'Unit Amount'),
            'no_of_unit' => Yii::t('app', 'No Of Unit'),
            'total_amount' => Yii::t('app', 'Total Amount'),
            'description' => Yii::t('app', 'Description'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransaction()
    {
        return $this->hasOne(Transaction::className(), ['id' => 'transaction_id']);
    }
}
