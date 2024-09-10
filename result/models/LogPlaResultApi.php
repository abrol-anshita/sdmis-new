<?php

namespace result\models;
use \common\models\base\LogPlaResultApi as BaseLogPlaResultApi;

class LogPlaResultApi extends BaseLogPlaResultApi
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

        if (isset($params['nicResultId'])) {
            $modelAQ->andWhere($tableName.'.nic_result_id =:nicResultId', [':nicResultId' => $params['nicResultId']]);
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByMasterName($masterName, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['masterName' => $masterName], $params));
    }

    public static function findByNicResultId($nicResultId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['nicResultId' => $nicResultId], $params));
    }
}
