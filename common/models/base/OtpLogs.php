<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "otp_logs".
 *
 * @property int $id
 * @property int $otp_type
 * @property string $otp
 * @property int $is_verified
 * @property string $created_on
 * @property string $modified_on
 */
class OtpLogs extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'otp_logs';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['otp_type', 'otp'], 'required'],
            [['otp_type'], 'integer'],
            [['created_on', 'modified_on'], 'safe'],
            [['otp'], 'string', 'max' => 20],
            [['is_verified'], 'string', 'max' => 1],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'otp_type' => 'Otp Type',
            'otp' => 'Otp',
            'is_verified' => 'Is Verified',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }
}
