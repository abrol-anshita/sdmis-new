<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_schedular".
 *
 * @property int $id
 * @property int|null $transaction_id
 * @property int|null $bulk_transaction_id
 * @property int|null $created_on
 *
 * @property BulkTransaction $bulkTransaction
 * @property Transaction $transaction
 */
class LogSchedular extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_schedular';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['transaction_id', 'bulk_transaction_id', 'created_on'], 'integer'],
            [['transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => Transaction::class, 'targetAttribute' => ['transaction_id' => 'id']],
            [['bulk_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => BulkTransaction::class, 'targetAttribute' => ['bulk_transaction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'transaction_id' => 'Transaction ID',
            'bulk_transaction_id' => 'Bulk Transaction ID',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[BulkTransaction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransaction()
    {
        return $this->hasOne(BulkTransaction::class, ['id' => 'bulk_transaction_id']);
    }

    /**
     * Gets query for [[Transaction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransaction()
    {
        return $this->hasOne(Transaction::class, ['id' => 'transaction_id']);
    }
}
