<?php

namespace common\models;

use Yii;
use common\models\base\TransactionRefundActivity as BaseTransactionRefundActivity;
/**
 * Description of TransactionRefundActivity
 *
 * @author Nitish
 */
class TransactionRefundActivity extends BaseTransactionRefundActivity
{
    const MOBILE_DEVICE = 'Mobile';
    const DESKTOP_DEVICE = 'Desktop';
    const TAB_DEVICE = 'Tablet';
    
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
            $params = \yii\helpers\ArrayHelper::merge($data, [
                        'ip_address' => \components\Helper::GetUserIp(),
                        'device_type' => StudentActivity::getDeviceType(),
                        'useragent' => Yii::$app->mobileDetect->getUserAgent()
            ]);
            $this->attributes = $params;
            if(!$this->save()){
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($this->getErrors()));
            }
            return $this;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
