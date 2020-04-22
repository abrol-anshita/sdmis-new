<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "csc_refund_transaction".
 *
 * @property int $id
 * @property string $gateway_id
 * @property string $transaction_id
 * @property string $csc_id
 * @property int $student_id
 * @property string $amount
 * @property string $response_amount
 * @property string $status
 * @property string $response
 * @property int $created_on
 * @property int $modified_on
 *
 * @property Student $student
 */
class CscRefundTransaction extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'csc_refund_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['gateway_id', 'transaction_id', 'csc_id'], 'required'],
            [['student_id', 'created_on', 'modified_on'], 'integer'],
            [['amount', 'response_amount'], 'number'],
            [['response'], 'string'],
            [['gateway_id', 'transaction_id', 'csc_id'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 50],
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
            'csc_id' => Yii::t('app', 'Csc ID'),
            'student_id' => Yii::t('app', 'Student ID'),
            'amount' => Yii::t('app', 'Amount'),
            'response_amount' => Yii::t('app', 'Response Amount'),
            'status' => Yii::t('app', 'Status'),
            'response' => Yii::t('app', 'Response'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
