<?php

namespace common\models;

use Yii;
use common\models\base\MasterView as BaseMasterView;

/**
 * This is the description for "master_view".
 *
 * @author Nitish Mallick
 */
class MasterView extends BaseMasterView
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

        if (isset($params['masterName'])) {
            $modelAQ->andWhere($tableName.'.master_name =:masterName', [':masterName' => $params['masterName']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByMasterName($masterName, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['masterName' => $masterName], $params));
    }
    
}
