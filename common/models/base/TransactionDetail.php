<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "transaction_detail".
 *
 * @property int $id
 * @property int $transaction_id
 * @property string $request_data
 * @property string $response_data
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
            [['id', 'transaction_id', 'created_on'], 'integer'],
            [['request_data', 'response_data'], 'string'],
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
            'request_data' => Yii::t('app', 'Request Data'),
            'response_data' => Yii::t('app', 'Response Data'),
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
