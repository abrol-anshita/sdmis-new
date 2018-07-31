<?php

namespace common\models\location;

use Yii;
use common\models\base\Country AS BaseCountry;
use common\components\caching\base\Cache as BaseCache;

/**
 * Description of Country
 *
 * @author Ravi Sikarwar
 */
class Country extends BaseCountry
{

    public static function primaryKey()
    {
        return ['code', 'guid'];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes) 
    {
        $cache = new BaseCache();
        $cache->key = self::className();
        if ($cache->exists()) {
            $cache->delete();
	}
        return parent::afterSave($insert, $changedAttributes);
    }

        public function attributeLabels()
    {
        $baseAttr = parent::attributeLabels();
        $myArrs = [
            'code' => 'Country Code',
            'name' => 'Country Name'
        ];
        return \yii\helpers\ArrayHelper::merge($baseAttr, $myArrs);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('country.*');
        }
 
        if (isset($params['guid'])) {
            $modelAQ->andWhere('country.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['status'])) {
            $modelAQ->andWhere('country.is_active = :status', [':status' => $params['status']]);
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere('country.is_deleted = :isDeleted', [':isDeleted' => $params['isDeleted']]);
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function getCountryDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'country.code', 'country.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'orderBy' => ['country.name' => SORT_ASC],
            'forceCache' => TRUE,
        ];
        $countryModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($countryModel !== NULL) {
            foreach ($countryModel as $country) {
                $list[$country['code']] = $country['name'];
            }
        }
        return $list;
    }

//    public static function getCountryDropdown($params = [])
//    {
//        $cache = new BaseCache();
//        $cache->key = self::className();
//        if (!$cache->exists()) {
//            $queryParams = [
//                'selectCols' => [
//                    'country.code', 'country.name'
//                ],
//                'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
//                'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
//                'resultCount' => 'all',
//                'orderBy' => ['country.name' => SORT_ASC]
//            ];
//            $countryModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
//            $list = [];
//            if ($countryModel !== NULL) {
//                foreach ($countryModel as $country) {
//                    $list[$country['code']] = $country['name'];
//                }
//            }
//            $cache->set(base64_encode(serialize($list)));
//        }else {
//            $list = unserialize(base64_decode($cache->get()));
//        }
//        return $list;
//    }

}
