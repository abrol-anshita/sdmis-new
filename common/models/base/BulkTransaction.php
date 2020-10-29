<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "bulk_transaction".
 *
 * @property int $id
 * @property string $transaction_id
 * @property string $gateway_id
 * @property string $bank_type
 * @property string $type
 * @property string $amount
 * @property string $response_amount
 * @property string $status
 * @property string $request
 * @property string $response
 * @property int $is_consumed
 * @property int $is_processed
 * @property int $beanstalk_job_id
 * @property string $failed_msg
 * @property int $created_on
 * @property int $modified_on
 *
 * @property BeanstalkJob $beanstalkJob
 * @property BulkTransactionDetail[] $bulkTransactionDetails
 */
class BulkTransaction extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bulk_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['amount', 'response_amount'], 'number'],
            [['request', 'response', 'failed_msg'], 'string'],
            [['is_consumed', 'is_processed', 'beanstalk_job_id', 'created_on', 'modified_on'], 'integer'],
            [['transaction_id'], 'string', 'max' => 100],
            [['gateway_id'], 'string', 'max' => 20],
            [['bank_type', 'type'], 'string', 'max' => 10],
            [['status'], 'string', 'max' => 50],
            [['beanstalk_job_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::className(), 'targetAttribute' => ['beanstalk_job_id' => 'id']],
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
            'gateway_id' => Yii::t('app', 'Gateway ID'),
            'bank_type' => Yii::t('app', 'Bank Type'),
            'type' => Yii::t('app', 'Type'),
            'amount' => Yii::t('app', 'Amount'),
            'response_amount' => Yii::t('app', 'Response Amount'),
            'status' => Yii::t('app', 'Status'),
            'request' => Yii::t('app', 'Request'),
            'response' => Yii::t('app', 'Response'),
            'is_consumed' => Yii::t('app', 'Is Consumed'),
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
    public function getBeanstalkJob()
    {
        return $this->hasOne(BeanstalkJob::className(), ['id' => 'beanstalk_job_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::className(), ['bulk_transaction_id' => 'id']);
    }
}
