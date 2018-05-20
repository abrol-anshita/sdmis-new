<?php
namespace common\models;

use Yii;
use common\models\base\RegionalCenter as BaseRegionalCenter;

/**
 * Description of RegionalCenter
 *
 * @author Pawan Kumar
 */
class RegionalCenter extends BaseRegionalCenter
{

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['code'])) {
            $modelAQ->andWhere(self::tableName() . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere(self::tableName() . '.guid =:guid', [':guid' => $params['guid']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }
    
    public static function getRegionalCenterList($params = [])
    {
        return self::findByParams($params);
    }

    /**
     * Get regional center dropdown
     * @param type $params
     * @return type
     */
    public static function getRegionalCenterDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'regional_center.id', 'regional_center.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'resultCount' => 'all',
        ];
        $regionalCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($regionalCenterModel !== NULL) {
            foreach ($regionalCenterModel as $regionalCenter) {
                $list[$regionalCenter['id']] = $regionalCenter['name'];
            }
        }
        return $list;
    }

}
