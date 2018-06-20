<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "transaction".
 *
 * @property int $id
 * @property string $transaction_id
 * @property int $registration_id
 * @property int $stream_code
 * @property string $type
 * @property string $module
 * @property string $amount
 * @property string $status
 * @property string $response
 * @property string $requested_data
 * @property int $is_processed
 * @property int $beanstalk_job_id
 * @property string $failed_msg
 * @property int $created_on
 * @property int $modified_on
 *
 * @property TransactionDetail[] $transactionDetails
 * @property TransactionLog[] $transactionLogs
 */
class Transaction extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['registration_id', 'stream_code', 'is_processed', 'beanstalk_job_id', 'created_on', 'modified_on'], 'integer'],
            [['type', 'module', 'response', 'requested_data', 'failed_msg'], 'string'],
            [['amount'], 'number'],
            [['transaction_id'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 50],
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
            'registration_id' => Yii::t('app', 'Registration ID'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'type' => Yii::t('app', 'Type'),
            'module' => Yii::t('app', 'Module'),
            'amount' => Yii::t('app', 'Amount'),
            'status' => Yii::t('app', 'Status'),
            'response' => Yii::t('app', 'Response'),
            'requested_data' => Yii::t('app', 'Requested Data'),
            'is_processed' => Yii::t('app', 'Is Processed'),
            'beanstalk_job_id' => Yii::t('app', 'Beanstalk Job ID'),
            'failed_msg' => Yii::t('app', 'Failed Msg'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionDetails()
    {
        return $this->hasMany(TransactionDetail::className(), ['transaction_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionLogs()
    {
        return $this->hasMany(TransactionLog::className(), ['transaction_id' => 'id']);
    }
}
