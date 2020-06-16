<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "transaction_refund".
 *
 * @property int $id
 * @property string $guid
 * @property int $transaction_id
 * @property string $refund_reference_no
 * @property string $amount
 * @property string $refund_date
 * @property int $status
 * @property string $response
 * @property int $is_processed
 * @property int $beanstalk_job_id
 * @property int $created_on
 * @property int $modified_on
 *
 * @property BeanstalkJob $beanstalkJob
 * @property Transaction $transaction
 * @property TransactionRefundActivity[] $transactionRefundActivities
 */
class TransactionRefund extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction_refund';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'transaction_id'], 'required'],
            [['transaction_id', 'status', 'is_processed', 'beanstalk_job_id', 'created_on', 'modified_on'], 'integer'],
            [['amount'], 'number'],
            [['refund_date'], 'safe'],
            [['response'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['refund_reference_no'], 'string', 'max' => 100],
            [['beanstalk_job_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::className(), 'targetAttribute' => ['beanstalk_job_id' => 'id']],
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
            'guid' => Yii::t('app', 'Guid'),
            'transaction_id' => Yii::t('app', 'Transaction ID'),
            'refund_reference_no' => Yii::t('app', 'Refund Reference No'),
            'amount' => Yii::t('app', 'Amount'),
            'refund_date' => Yii::t('app', 'Refund Date'),
            'status' => Yii::t('app', 'Status'),
            'response' => Yii::t('app', 'Response'),
            'is_processed' => Yii::t('app', 'Is Processed'),
            'beanstalk_job_id' => Yii::t('app', 'Beanstalk Job ID'),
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
    public function getTransaction()
    {
        return $this->hasOne(Transaction::className(), ['id' => 'transaction_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionRefundActivities()
    {
        return $this->hasMany(TransactionRefundActivity::className(), ['transaction_refund_id' => 'id']);
    }
}
