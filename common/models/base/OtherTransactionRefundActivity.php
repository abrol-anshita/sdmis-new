<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "other_transaction_refund_activity".
 *
 * @property int $id
 * @property string $guid
 * @property int $other_transaction_refund_id
 * @property int $status
 * @property string|null $comments
 * @property int|null $user_by
 * @property string|null $device_type
 * @property string|null $ip_address
 * @property string|null $useragent
 * @property int|null $created_on
 *
 * @property OtherTransactionRefund $otherTransactionRefund
 * @property User $userBy
 */
class OtherTransactionRefundActivity extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'other_transaction_refund_activity';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'other_transaction_refund_id', 'status'], 'required'],
            [['other_transaction_refund_id', 'status', 'user_by', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['comments'], 'string', 'max' => 1000],
            [['device_type'], 'string', 'max' => 20],
            [['ip_address'], 'string', 'max' => 15],
            [['useragent'], 'string', 'max' => 255],
            [['other_transaction_refund_id'], 'exist', 'skipOnError' => true, 'targetClass' => OtherTransactionRefund::className(), 'targetAttribute' => ['other_transaction_refund_id' => 'id']],
            [['user_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_by' => 'id']],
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
            'other_transaction_refund_id' => 'Other Transaction Refund ID',
            'status' => 'Status',
            'comments' => 'Comments',
            'user_by' => 'User By',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'useragent' => 'Useragent',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[OtherTransactionRefund]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOtherTransactionRefund()
    {
        return $this->hasOne(OtherTransactionRefund::className(), ['id' => 'other_transaction_refund_id']);
    }

    /**
     * Gets query for [[UserBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserBy()
    {
        return $this->hasOne(User::className(), ['id' => 'user_by']);
    }
}
