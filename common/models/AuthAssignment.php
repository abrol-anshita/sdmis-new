<?php

namespace common\models;

use Yii;
use common\models\base\AuthAssignment as BaseAuthAssignment;
/**
 * Description of AuthAssignment
 *
 * @author Pawan Kumar
 */
class AuthAssignment extends BaseAuthAssignment
{
    public static function findByUserId($userId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['userId' => $userId], $params));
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

        if (isset($params['itemName'])) {
            $modelAQ->andWhere($tableName . '.item_name =:itemName', [':itemName' => $params['itemName']]);
        }

        if (isset($params['userId'])) {
            $modelAQ->andWhere($tableName . '.user_id =:userId', [':userId' => $params['userId']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

}
