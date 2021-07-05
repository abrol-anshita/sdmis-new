<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "other_transaction".
 *
 * @property int $id
 * @property string $gateway_id
 * @property string $transaction_id
 * @property int $reference_type
 * @property int $reference_id
 * @property int $other_fees_id
 * @property string $type
 * @property string $amount
 * @property string $response_amount
 * @property string $status
 * @property int $is_consumed
 * @property string $response
 * @property string $requested_data
 * @property int $is_processed
 * @property int $beanstalk_job_id
 * @property string $failed_msg
 * @property int $created_on
 * @property int $modified_on
 *
 * @property BeanstalkJob $beanstalkJob
 */
class OtherTransaction extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'other_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['transaction_id', 'reference_type', 'reference_id', 'other_fees_id', 'type'], 'required'],
            [['reference_type', 'reference_id', 'other_fees_id', 'is_consumed', 'is_processed', 'beanstalk_job_id', 'created_on', 'modified_on'], 'integer'],
            [['type', 'response', 'requested_data', 'failed_msg'], 'string'],
            [['amount', 'response_amount'], 'number'],
            [['gateway_id', 'transaction_id'], 'string', 'max' => 100],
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
            'id' => 'ID',
            'gateway_id' => 'Gateway ID',
            'transaction_id' => 'Transaction ID',
            'reference_type' => 'Reference Type',
            'reference_id' => 'Reference ID',
            'other_fees_id' => 'Other Fees ID',
            'type' => 'Type',
            'amount' => 'Amount',
            'response_amount' => 'Response Amount',
            'status' => 'Status',
            'is_consumed' => 'Is Consumed',
            'response' => 'Response',
            'requested_data' => 'Requested Data',
            'is_processed' => 'Is Processed',
            'beanstalk_job_id' => 'Beanstalk Job ID',
            'failed_msg' => 'Failed Msg',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBeanstalkJob()
    {
        return $this->hasOne(BeanstalkJob::className(), ['id' => 'beanstalk_job_id']);
    }

    public function getOtherFee()
    {
        return $this->hasOne(OtherFee::className(), ['id' => 'other_fees_id']);
    }
}
