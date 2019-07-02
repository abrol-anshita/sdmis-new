<?php

namespace common\models;

use Yii;
use common\models\base\VocationalTrade as BaseVocationalTrade;

/**
 * Description of VocationalTrade
 *
 * @author Nitish Mallick
 */
class VocationalTrade extends BaseVocationalTrade
{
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

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function getTradeDropdown($params = [])
    {
        $tradeModels = self::findByParams(\yii\helpers\ArrayHelper::merge([
                            'resultCount' => caching\ModelCache::RETURN_ALL
                                ], $params));
        if(empty($tradeModels)){
            return [];
        }
        
        return \yii\helpers\ArrayHelper::map($tradeModels, 'id', 'name');
    }
}
