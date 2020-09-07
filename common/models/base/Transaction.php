<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "transaction".
 *
 * @property int $id
 * @property string $gateway_id
 * @property string $transaction_id
 * @property int $admission_type
 * @property int $student_id
 * @property int $student_fees_id
 * @property string $type
 * @property string $amount
 * @property string $response_amount
 * @property string $status
 * @property string $currency
 * @property string $currency_rate
 * @property string $inr_amount
 * @property int $is_consumed
 * @property string $response
 * @property string $requested_data
 * @property int $is_processed
 * @property int $beanstalk_job_id
 * @property string $failed_msg
 * @property string $refund_date
 * @property int $created_on
 * @property int $modified_on
 *
 * @property BeanstalkJob $beanstalkJob
 * @property StudentFee $studentFees
 * @property Student $student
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
            [['admission_type', 'student_id', 'student_fees_id', 'is_consumed', 'is_processed', 'beanstalk_job_id', 'created_on', 'modified_on'], 'integer'],
            [['type', 'response', 'requested_data', 'failed_msg'], 'string'],
            [['amount', 'response_amount', 'currency_rate', 'inr_amount'], 'number'],
            [['refund_date'], 'safe'],
            [['gateway_id', 'transaction_id'], 'string', 'max' => 100],
            [['status', 'currency'], 'string', 'max' => 50],
            [['beanstalk_job_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::className(), 'targetAttribute' => ['beanstalk_job_id' => 'id']],
            [['student_fees_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudentFee::className(), 'targetAttribute' => ['student_fees_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'gateway_id' => Yii::t('app', 'Gateway ID'),
            'transaction_id' => Yii::t('app', 'Transaction ID'),
            'admission_type' => Yii::t('app', 'Admission Type'),
            'student_id' => Yii::t('app', 'Student ID'),
            'student_fees_id' => Yii::t('app', 'Student Fees ID'),
            'type' => Yii::t('app', 'Type'),
            'amount' => Yii::t('app', 'Amount'),
            'response_amount' => Yii::t('app', 'Response Amount'),
            'status' => Yii::t('app', 'Status'),
            'currency' => Yii::t('app', 'Currency'),
            'currency_rate' => Yii::t('app', 'Currency Rate'),
            'inr_amount' => Yii::t('app', 'Inr Amount'),
            'is_consumed' => Yii::t('app', 'Is Consumed'),
            'response' => Yii::t('app', 'Response'),
            'requested_data' => Yii::t('app', 'Requested Data'),
            'is_processed' => Yii::t('app', 'Is Processed'),
            'beanstalk_job_id' => Yii::t('app', 'Beanstalk Job ID'),
            'failed_msg' => Yii::t('app', 'Failed Msg'),
            'refund_date' => Yii::t('app', 'Refund Date'),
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
    public function getStudentFees()
    {
        return $this->hasOne(StudentFee::className(), ['id' => 'student_fees_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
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
    public function getTransactionRefunds()
    {
        return $this->hasMany(TransactionRefund::className(), ['transaction_id' => 'id']);
    }
}
