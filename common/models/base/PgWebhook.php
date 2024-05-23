<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "pg_webhook".
 *
 * @property int $id
 * @property string|null $pg_type
 * @property string $transaction_id
 * @property string|null $response
 * @property string|null $failed_msg
 * @property int|null $is_processed
 * @property int|null $modified_on
 * @property int|null $created_on
 */
class PgWebhook extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pg_webhook';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pg_type', 'response'], 'string'],
            [['transaction_id'], 'required'],
            [['is_processed', 'modified_on', 'created_on'], 'integer'],
            [['transaction_id'], 'string', 'max' => 100],
            [['failed_msg'], 'string', 'max' => 200],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pg_type' => 'Pg Type',
            'transaction_id' => 'Transaction ID',
            'response' => 'Response',
            'failed_msg' => 'Failed Msg',
            'is_processed' => 'Is Processed',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }
}
