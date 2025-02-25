<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "transaction".
 *
 * @property int $id
 * @property string|null $gateway_id
 * @property string $transaction_id
 * @property int|null $admission_type
 * @property int $student_id
 * @property int $student_fees_id
 * @property string $type
 * @property float|null $amount
 * @property float|null $response_amount
 * @property string|null $status
 * @property string|null $currency
 * @property float|null $currency_rate
 * @property float|null $inr_amount
 * @property int|null $is_consumed
 * @property string|null $response
 * @property string|null $requested_data
 * @property int|null $is_processed
 * @property int|null $beanstalk_job_id
 * @property string|null $failed_msg
 * @property string|null $refund_date
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property string|null $reconcilliation_status
 * @property string|null $comments
 * @property string|null $previous_transaction_id
 * @property int|null $previous_student_id
 * @property int|null $is_scheduled
 * @property string|null $chargeback_remark
 * @property int|null $is_chargeback
 * 
 * @property BeanstalkJob $beanstalkJob
 * @property LogTransaction $logTransaction
 * @property StudentFee $student
 * @property TransactionDetail[] $transactionDetails
 * @property TransactionRefund[] $transactionRefunds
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
            [['transaction_id', 'student_id', 'student_fees_id', 'type'], 'required'],
            [['admission_type', 'student_id', 'student_fees_id', 'is_consumed', 'is_processed', 'beanstalk_job_id', 'created_on', 'modified_on', 'previous_student_id', 'is_scheduled','is_chargeback'], 'integer'],
            [['type', 'response', 'requested_data', 'failed_msg','chargeback_remark'], 'string'],
            [['amount', 'response_amount', 'currency_rate', 'inr_amount'], 'number'],
            [['refund_date'], 'safe'],
            [['gateway_id', 'transaction_id', 'previous_transaction_id'], 'string', 'max' => 100],
            [['status', 'currency'], 'string', 'max' => 50],
            [['reconcilliation_status'], 'string', 'max' => 2],
            [['comments'], 'string', 'max' => 255],
            [['transaction_id'], 'unique'],
            [['beanstalk_job_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::class, 'targetAttribute' => ['beanstalk_job_id' => 'id']],
            [['student_id', 'student_fees_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentFee::class, 'targetAttribute' => ['student_id' => 'student_id', 'student_fees_id' => 'id']],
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
            'admission_type' => 'Admission Type',
            'student_id' => 'Student ID',
            'student_fees_id' => 'Student Fees ID',
            'type' => 'Type',
            'amount' => 'Amount',
            'response_amount' => 'Response Amount',
            'status' => 'Status',
            'currency' => 'Currency',
            'currency_rate' => 'Currency Rate',
            'inr_amount' => 'Inr Amount',
            'is_consumed' => 'Is Consumed',
            'response' => 'Response',
            'requested_data' => 'Requested Data',
            'is_processed' => 'Is Processed',
            'beanstalk_job_id' => 'Beanstalk Job ID',
            'failed_msg' => 'Failed Msg',
            'refund_date' => 'Refund Date',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'reconcilliation_status' => 'Reconcilliation Status',
            'comments' => 'Comments',
            'previous_transaction_id' => 'Previous Transaction ID',
            'previous_student_id' => 'Previous Student ID',
            'is_scheduled' => 'Is Scheduled',
            'is_chargeback' => 'Is Chargeback',
            'chargeback_remark' => 'Chargeback Remark'
        ];
    }

    /**
     * Gets query for [[BeanstalkJob]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBeanstalkJob()
    {
        return $this->hasOne(BeanstalkJob::class, ['id' => 'beanstalk_job_id']);
    }

    /**
     * Gets query for [[LogTransaction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogTransaction()
    {
        return $this->hasOne(LogTransaction::class, ['transaction_id' => 'id']);
    }

    /**
     * Gets query for [[Student]].
     *
     * @return \yii\db\ActiveQuery
     */

     public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }

    public function getStudentFees()
    {
        return $this->hasOne(StudentFee::className(), ['id' => 'student_fees_id']);
    }

    /**
     * Gets query for [[TransactionDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionDetails()
    {
        return $this->hasMany(TransactionDetail::class, ['transaction_id' => 'id']);
    }

    /**
     * Gets query for [[TransactionRefunds]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionRefunds()
    {
        return $this->hasMany(TransactionRefund::class, ['transaction_id' => 'id']);
    }
}
