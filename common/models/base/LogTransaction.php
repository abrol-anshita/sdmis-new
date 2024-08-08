<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_transaction".
 *
 * @property int $id
 * @property int|null $type
 * @property string|null $gateway_id
 * @property int $transaction_id
 * @property float|null $response_amount
 * @property string|null $status
 * @property string|null $request
 * @property string|null $response
 * @property int|null $created_on
 */
class LogTransaction extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'transaction_id', 'created_on'], 'integer'],
            [['transaction_id'], 'required'],
            [['response_amount'], 'number'],
            [['request', 'response'], 'string'],
            [['gateway_id'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 50],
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
            'gateway_id' => 'Gateway ID',
            'transaction_id' => 'Transaction ID',
            'response_amount' => 'Response Amount',
            'status' => 'Status',
            'request' => 'Request',
            'response' => 'Response',
            'created_on' => 'Created On',
        ];
    }
}
