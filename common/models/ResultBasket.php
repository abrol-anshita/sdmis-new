<?php

namespace common\models;

use Yii;
use common\models\base\ResultBasket as BaseResultBasket;


/**
 * Description of ResultBasket
 *
 * @author Pawan Kumar
 */
class ResultBasket extends BaseResultBasket
{

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['enrollment'])) {
            $modelAQ->andWhere(self::tableName() . '.OLROLL =:enrollment', [':enrollment' => $params['enrollment']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByEnrollment($enrollment, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['enrollment' => $enrollment], $params));
    }

}
