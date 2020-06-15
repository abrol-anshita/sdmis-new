<?php

namespace common\models;

use Yii;
use common\models\base\TransactionRefund as BaseTransactionRefund;

/**
 * Description of TransactionRefund
 *
 * @author Nitish
 */
class TransactionRefund extends BaseTransactionRefund
{
    const STATUS_PENDING = 0;
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    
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
            \components\behaviors\GuidBehavior::className()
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

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public function saveRecord($data)
    {
        try{
            $this->attributes = $data;
            if(!$this->save()){
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($this->getErrors()));
            }
            return $this;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public static function getStatus()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Pending',
            self::STATUS_REJECTED => 'Rejected'
        ];
    }
    
}
