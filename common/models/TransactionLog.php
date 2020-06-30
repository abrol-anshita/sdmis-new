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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['request_type', 'log']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'request_type' => 'cleanEncodeUTF8',
                        'log' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'request_type' => 'cleanEncodeUTF8',
                        'log' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }
    
    public function saveRequestedData($transactionId, $dataParams = [])
    {
        try {
            $model = new TransactionLog;
            $model->isNewRecord = TRUE;
            $model->transaction_id = $transactionId;
            $model->request_type = self::TYPE_REQUEST;
            $model->log = \yii\helpers\Json::encode($dataParams);
            if (!$model->save()) {
                throw new \components\exceptions\AppException(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }
    
    public function saveResponseData($transactionId, $dataParams = [])
    {
        try {
            $model = new TransactionLog;
            $model->isNewRecord = TRUE;
            $model->transaction_id = (int)$transactionId;
            $model->request_type = self::TYPE_RESPONSE;
            $model->log = \yii\helpers\Json::encode($dataParams);
            if (!$model->save()) {
                throw new \components\exceptions\AppException(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }

}
