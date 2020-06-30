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
    const STATUS_NOT_REFUNDED = 0;
    const STATUS_REFUNDED = 1;
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['response', 'gateway_id', 'transaction_id', 'csc_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'response' => 'cleanEncodeUTF8',
                        'gateway_id' => 'cleanEncodeUTF8',
                        'transaction_id' => 'cleanEncodeUTF8',
                        'csc_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'response' => 'cleanEncodeUTF8',
                        'gateway_id' => 'cleanEncodeUTF8',
                        'transaction_id' => 'cleanEncodeUTF8',
                        'csc_id' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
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
    
    public function saveRecord($params)
    {
        $model = new CscRefundTransaction;
        $model->attributes = $params;
        if(!$model->save()){
            throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        return $model;
    }
    
}
