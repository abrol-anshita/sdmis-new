<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "otp_logs".
 *
 * @property int $id
 * @property int $otp_type
 * @property string $otp
 * @property string|null $sent_to
 * @property int|null $is_verified
 * @property int|null $created_on
 * @property int|null $modified_on
 */
class OtpLogs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'otp_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['otp_type', 'otp'], 'required'],
            [['otp_type', 'is_verified', 'created_on', 'modified_on'], 'integer'],
            [['otp'], 'string', 'max' => 20],
            [['sent_to'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'otp_type' => 'Otp Type',
            'otp' => 'Otp',
            'sent_to' => 'Sent To',
            'is_verified' => 'Is Verified',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }
}
