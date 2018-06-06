<?php

namespace common\models;

use Yii;
use common\models\base\TransactionDetail as BaseTransactionDetail;

/**
 * Description of Transaction Detail
 *
 * @author Ravi
 */
class TransactionDetail extends BaseTransactionDetail
{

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
