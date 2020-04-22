<?php

namespace common\models;

use Yii;
use common\models\base\CscRefundTransaction as BaseCscRefundTransaction;

/**
 * Description of CscRefundTransaction
 *
 * @author Nitish
 */
class CscRefundTransaction extends BaseCscRefundTransaction
{
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['gatewayId'])) {
            $modelAQ->andWhere($tableName.'.gateway_id =:gatewayId', [':gatewayId' => $params['gatewayId']]);
        }
        
        if (isset($params['transactionId'])) {
            $modelAQ->andWhere($tableName.'.transaction_id =:transactionId', [':transactionId' => $params['transactionId']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByTransactionId($transactionId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['transactionId' => $transactionId], $params));
    }
    
    public static function findByGatewayId($gatewayId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['gatewayId' => $gatewayId], $params));
    }
    
    
}
