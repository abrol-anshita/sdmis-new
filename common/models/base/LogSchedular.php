<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_schedular".
 *
 * @property int $id
 * @property int|null $type
 * @property int|null $transaction_id
 * @property int|null $bulk_transaction_id
 * @property int|null $created_on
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
            [['type', 'transaction_id', 'bulk_transaction_id', 'created_on'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'type' => 'Type',
            'transaction_id' => 'Transaction ID',
            'bulk_transaction_id' => 'Bulk Transaction ID',
            'created_on' => 'Created On',
        ];
    }
}
