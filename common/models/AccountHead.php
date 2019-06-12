<?php

namespace common\models;

use Yii;
use common\models\base\AccountHead as BaseAccountHead;

/**
 * Description of AccountHead
 *
 * @author Azam
 */

class AccountHead extends BaseAccountHead
{
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on']
                   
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    public static function getAccountHeadTitleDropdown($params = [])
    {  
       $queryParams = [
            'selectCols' => [
                'account_head.code', 'account_head.title'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'orderBy' => [
                'account_head.code' => SORT_ASC
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ];
        $accountHeadModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($accountHeadModel !== NULL) {
            foreach ($accountHeadModel as $accountHead) {
                $list[$accountHead['code']] = ''.$accountHead['title'].'';
            }
        }
        return $list;
    }
     
}
