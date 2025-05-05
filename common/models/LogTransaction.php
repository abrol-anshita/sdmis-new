<?php

namespace common\models;

use common\models\base\LogTransaction as BaseLogTransaction;

/**
 *
 * @author Anshita
 */
class LogTransaction extends BaseLogTransaction
{
    const TYPE_TRANSACTION = 1;
    const TYPE_BULK_TRANSACTION = 2;
    const TYPE_OTHER_TRANSACTION = 3;
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on']
                ]
            ]
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }

        if (isset($params['transactionId'])) {
            $modelAQ->andWhere($tableName . '.transaction_id =:transactionId', [':transactionId' => $params['transactionId']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByTransactionId($transactionId, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['transactionId' => $transactionId], $params));
    }

    public function saveLog($params)
    {
        $logTransation = new \common\models\LogTransaction();
        $logTransation->gateway_id = (string)$params['gateway_id'];
        $logTransation->transaction_id = $params['transaction_id'];
        $logTransation->request = $params['request'];
        $logTransation->response_amount = $params['response_amount'];
        $logTransation->status = $params['status'];
        $logTransation->response = $params['response'];
        $logTransation->save();
    }

    public static function savePgResponse($type = null, $transId = null, $pgTransId = '', $pgResponse = '')
    {
        $transactionId = 1;
        if (!empty($transId)) {
            $transactionId = $transId;
        } elseif(!empty($pgTransId)) {
            $transactionModel = Transaction::findByTransactionId($pgTransId); 
            if (!empty($transactionModel) && is_array($transactionModel) && isset($transactionModel['id'])) {
                $type = self::TYPE_TRANSACTION;
                $transactionId = $transactionModel['id'];
            } else {
                $transactionModel = BulkTransaction::findByTransactionId($pgTransId);
                if (!empty($transactionModel) && is_array($transactionModel) && isset($transactionModel['id'])) {
                    $type = self::TYPE_BULK_TRANSACTION;
                    $transactionId = $transactionModel['id'];
                } else {
                    $transactionModel = OtherTransaction::findByTransactionId($pgTransId);
                    if (!empty($transactionModel) && is_array($transactionModel) && isset($transactionModel['id'])) {
                        $type = self::TYPE_OTHER_TRANSACTION;
                        $transactionId = $transactionModel['id'];
                    }
                }
            }
        }
        $logTransation = new \common\models\LogTransaction();
        $logTransation->type = $type;
        $logTransation->transaction_id = $transactionId;
        $logTransation->response = is_array($pgResponse) ? json_encode($pgResponse) : $pgResponse;
        $logTransation->save();
    }
    
     public function createLogTransaction($data)
    {
        try {
            $model = new LogTransaction;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            if (!$model->save()) {
                return FALSE;
            }
        }
        catch (\Exception $ex) {
            return FALSE;
        }
        return $model->id;
    }
}