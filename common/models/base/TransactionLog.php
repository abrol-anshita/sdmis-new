<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "transaction_log".
 *
 * @property int $id
 * @property int $transaction_id
 * @property string $request_type
 * @property string $log
 * @property int $created_on
 *
 * @property Transaction $transaction
 */
class TransactionLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'required'],
            [['id', 'transaction_id', 'created_on'], 'integer'],
            [['request_type', 'log'], 'string'],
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
            'request_type' => Yii::t('app', 'Request Type'),
            'log' => Yii::t('app', 'Log'),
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
