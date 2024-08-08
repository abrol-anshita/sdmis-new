<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "bulk_transaction".
 *
 * @property int $id
 * @property string|null $transaction_id
 * @property string|null $gateway_id
 * @property string|null $bank_type
 * @property string|null $type
 * @property float|null $amount
 * @property float|null $response_amount
 * @property string|null $status
 * @property string|null $request
 * @property string|null $response
 * @property int $is_consumed
 * @property int|null $is_processed
 * @property int|null $beanstalk_job_id
 * @property string|null $failed_msg
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property string|null $dba_comments
 *
 * @property BeanstalkJob $beanstalkJob
 * @property BulkTransactionDetail[] $bulkTransactionDetails
 * @property User $createdBy
 * @property User $modifiedBy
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
            [['is_consumed', 'is_processed', 'beanstalk_job_id', 'created_on', 'modified_on', 'created_by', 'modified_by'], 'integer'],
            [['transaction_id'], 'string', 'max' => 100],
            [['gateway_id'], 'string', 'max' => 20],
            [['bank_type', 'type'], 'string', 'max' => 10],
            [['status'], 'string', 'max' => 50],
            [['dba_comments'], 'string', 'max' => 255],
            [['beanstalk_job_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::className(), 'targetAttribute' => ['beanstalk_job_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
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
            'gateway_id' => 'Gateway ID',
            'bank_type' => 'Bank Type',
            'type' => 'Type',
            'amount' => 'Amount',
            'response_amount' => 'Response Amount',
            'status' => 'Status',
            'request' => 'Request',
            'response' => 'Response',
            'is_consumed' => 'Is Consumed',
            'is_processed' => 'Is Processed',
            'beanstalk_job_id' => 'Beanstalk Job ID',
            'failed_msg' => 'Failed Msg',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'dba_comments' => 'Dba Comments',
        ];
    }

    /**
     * Gets query for [[BeanstalkJob]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBeanstalkJob()
    {
        return $this->hasOne(BeanstalkJob::className(), ['id' => 'beanstalk_job_id']);
    }

    /**
     * Gets query for [[BulkTransactionDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::className(), ['bulk_transaction_id' => 'id']);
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
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }
}
