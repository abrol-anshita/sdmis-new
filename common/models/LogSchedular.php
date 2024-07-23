<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\LogSchedular as BaseLogSchedular;
/**
 * Description of LogSchedular
 *
 * @author Jasbeer Singh
 */
class LogSchedular extends BaseLogSchedular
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
        ];
    }
    
    public function beforeSave($insert)
    {
        return parent::beforeSave($insert);
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('log_schedular.*');
        }

         if (isset($params['transactionId'])) {
            $modelAQ->andWhere('log_schedular.transaction_id = :transactionId', [':transactionId' => $params['transactionId']]);
        }
        
        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByTransactionId($transactionId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['transactionId' => $transactionId], $params));
    }

    public static function saveLogScheduler($transactionId = null, $bulkTransaction = false) {
        if (is_array($transactionId)) {
            foreach($transactionId as $transId) {
                $logScheduler = new LogSchedular();
                if ($bulkTransaction) {
                    $logScheduler->type = self::TYPE_BULK_TRANSACTION;
                } else {
                    $logScheduler->type = self::TYPE_TRANSACTION;
                }
                $logScheduler->transaction_id = $transId;
                $logScheduler->created_on = time();
                $logScheduler->save();
            }
        } elseif(is_numeric($transactionId)) {
            $logScheduler = new LogSchedular();
            if ($bulkTransaction) {
                $logScheduler->type = self::TYPE_BULK_TRANSACTION;
            } else {
                $logScheduler->type = self::TYPE_TRANSACTION;
            }
            $logScheduler->transaction_id = $transactionId;
            $logScheduler->created_on = time();
            $logScheduler->save();
        }
        
    }
}
