<?php

namespace common\models;

use Yii;
use common\models\base\TransactionLog as BaseTransactionLog;

/**
 * Description of Transaction Log
 *
 * @author Ravi
 */
class TransactionLog extends BaseTransactionLog
{

    const TYPE_REQUEST = 'REQUEST';
    const TYPE_RESPONSE = 'RESPONSE';

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
        ];
    }

}
