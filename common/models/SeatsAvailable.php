<?php

namespace common\models;

use Yii;
use common\models\base\SeatsAvailable as BaseSeatsAvailable;

/**
 * Description of Seats Available
 *
 * @author Ravi Sikarwar
 */
class SeatsAvailable extends BaseSeatsAvailable
{

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('seats_available.*');
        }
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

}
