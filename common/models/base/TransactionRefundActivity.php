<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "transaction_refund_activity".
 *
 * @property int $id
 * @property string $guid
 * @property int $transaction_refund_id
 * @property int $status
 * @property string $comments
 * @property int $user_by
 * @property string $device_type
 * @property string $ip_address
 * @property string $useragent
 * @property int $created_on
 *
 * @property TransactionRefund $transactionRefund
 * @property User $userBy
 */
class TransactionRefundActivity extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction_refund_activity';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'transaction_refund_id', 'status'], 'required'],
            [['transaction_refund_id', 'status', 'user_by', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['comments'], 'string', 'max' => 1000],
            [['device_type'], 'string', 'max' => 20],
            [['ip_address'], 'string', 'max' => 15],
            [['useragent'], 'string', 'max' => 255],
            [['transaction_refund_id'], 'exist', 'skipOnError' => true, 'targetClass' => TransactionRefund::className(), 'targetAttribute' => ['transaction_refund_id' => 'id']],
            [['user_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_by' => 'id']],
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
            'transaction_refund_id' => Yii::t('app', 'Transaction Refund ID'),
            'status' => Yii::t('app', 'Status'),
            'comments' => Yii::t('app', 'Comments'),
            'user_by' => Yii::t('app', 'User By'),
            'device_type' => Yii::t('app', 'Device Type'),
            'ip_address' => Yii::t('app', 'Ip Address'),
            'useragent' => Yii::t('app', 'Useragent'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionRefund()
    {
        return $this->hasOne(TransactionRefund::className(), ['id' => 'transaction_refund_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserBy()
    {
        return $this->hasOne(User::className(), ['id' => 'user_by']);
    }
}
