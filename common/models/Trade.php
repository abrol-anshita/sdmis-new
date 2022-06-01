<?php

namespace common\models;

use Yii;
use common\models\base\Trade as BaseTrade;

/**
 * Description of Trade
 *
 * @author Nitish Mallick
 */
class Trade extends BaseTrade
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
        
        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }

        // echo $modelAQ->createCommand()->rawSql; die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function getTradeDropdown($courseCode = NULL, $params = [])
    {
        $queryparams = [
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];
        if(!empty($courseCode)){
            $queryparams['courseCode'] = $courseCode;
        }
        $tradeModels = self::findByParams(\yii\helpers\ArrayHelper::merge($queryparams, $params));
        if (empty($tradeModels)) {
            return [];
        }
        return \yii\helpers\ArrayHelper::map($tradeModels, 'id', 'name');
    }

}
