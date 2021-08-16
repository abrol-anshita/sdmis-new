<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "other_transaction_refund".
 *
 * @property int $id
 * @property string $guid
 * @property int $other_transaction_id
 * @property string|null $refund_reference_no
 * @property float|null $amount
 * @property string|null $refund_date
 * @property int|null $status
 * @property string|null $response
 * @property int|null $is_processed
 * @property int|null $beanstalk_job_id
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property BeanstalkJob $beanstalkJob
 * @property OtherTransaction $otherTransaction
 * @property OtherTransactionRefundActivity[] $otherTransactionRefundActivities
 */
class OtherTransactionRefund extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'other_transaction_refund';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'other_transaction_id'], 'required'],
            [['other_transaction_id', 'status', 'is_processed', 'beanstalk_job_id', 'created_on', 'modified_on'], 'integer'],
            [['amount'], 'number'],
            [['refund_date'], 'safe'],
            [['response'], 'string'],
            [['guid'], 'string', 'max' => 36],
            [['refund_reference_no'], 'string', 'max' => 100],
            [['beanstalk_job_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::className(), 'targetAttribute' => ['beanstalk_job_id' => 'id']],
            [['other_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => OtherTransaction::className(), 'targetAttribute' => ['other_transaction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'other_transaction_id' => 'Other Transaction ID',
            'refund_reference_no' => 'Refund Reference No',
            'amount' => 'Amount',
            'refund_date' => 'Refund Date',
            'status' => 'Status',
            'response' => 'Response',
            'is_processed' => 'Is Processed',
            'beanstalk_job_id' => 'Beanstalk Job ID',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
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
     * Gets query for [[OtherTransaction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOtherTransaction()
    {
        return $this->hasOne(OtherTransaction::className(), ['id' => 'other_transaction_id']);
    }

    /**
     * Gets query for [[OtherTransactionRefundActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOtherTransactionRefundActivities()
    {
        return $this->hasMany(OtherTransactionRefundActivity::className(), ['other_transaction_refund_id' => 'id']);
    }
}
