<?php

namespace common\models;

use Yii;
use common\models\base\HallTicketCenter as BaseHallTicketCenter;

/**
 * Description of HallTicketCenter
 *
 * @author Pawan Kumar
 */
class HallTicketCenter extends BaseHallTicketCenter
{

    const TYPE_PRACTICAL = 'PRACTICAL';
    const TYPE_THEORY = 'THEORY';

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

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

}
