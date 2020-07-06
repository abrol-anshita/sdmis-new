<?php

namespace common\models;

use Yii;
use common\models\base\TransactionDetail as BaseTransactionDetail;

/**
 * Description of Transaction Detail
 *
 * @author Pawan Kumar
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['request_data', 'response_data']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'request_data' => 'cleanEncodeUTF8',
                        'response_data' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'request_data' => 'cleanEncodeUTF8',
                        'response_data' => 'cleanEncodeUTF8',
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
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
    
    public function createTransactionDetails($data)
    {
        try {
            $model = new TransactionDetail;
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
