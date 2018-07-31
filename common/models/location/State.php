<?php

namespace common\models\location;

use Yii;
use common\models\base\State AS BaseState;
use common\components\caching\base\Cache as BaseCache;

/**
 * Description of State
 *
 * @author Ravi Sikarwar
 */
class State extends BaseState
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
      
    public function attributeLabels()
    {
        $baseAttr = parent::attributeLabels();
        $myArrs = [
            'country_code' => 'Country',
            'name' => 'State Name',
            'code' => 'State Code',
        ];
        return \yii\helpers\ArrayHelper::merge($baseAttr, $myArrs);
    }
    
    public function beforeSave($insert)
    {
        if ($insert) {
            if (isset($this->country_code)) {
                $this->code = $this->country_code . '' . $this->code;
            }
        }
        return parent::beforeSave($insert);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('state.*');
        }

        
        if (isset($params['guid'])) {
            $modelAQ->andWhere('state.guid =:guid', [':guid' => $params['guid']]);
        }
        if (isset($params['countryCode'])) {
            $modelAQ->andWhere('state.country_code =:countryCode', [':countryCode' => $params['countryCode']]);
        }

        if (isset($params['status'])) {
            $modelAQ->andWhere('state.is_active = :status', [':status' => $params['status']]);
        }
        if (isset($params['code'])) {
            $modelAQ->andWhere('state.code = :code', [':code' => $params['code']]);
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere('state.is_deleted = :isDeleted', [':isDeleted' => $params['isDeleted']]);
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

   
    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
     public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

//    public static function getStateDropdown($params = [])
//    {
//        $queryParams = [
//            'selectCols' => [
//                'state.code', 'state.name'
//            ],
//            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
//            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
//            'resultCount' => 'all',
//            'orderBy' => ['state.name' => SORT_ASC]
//        ];
//        $queryParams = \yii\helpers\ArrayHelper::merge($queryParams, $params);
//        $cache = new BaseCache();
//        $cache->key = self::className(). '-' . md5(base64_encode(serialize($queryParams)));
//        if (!$cache->exists()) {
//            $stateModel = self::findByParams($queryParams);
//            $list = [];
//            if ($stateModel !== NULL) {
//                foreach ($stateModel as $state) {
//                    $list[$state['code']] = $state['name'];
//                }
//            }
//            $cache->set(base64_encode(serialize($list)));
//        }else {
//            $list = unserialize(base64_decode($cache->get()));
//        }
//        return $list;
//        
//    }
    
    public static function getStateDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'state.code', 'state.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'orderBy' => ['state.name' => SORT_ASC],
            'forceCache' => TRUE,
        ];
        $stateModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($stateModel !== NULL) {
            foreach ($stateModel as $state) {
                $list[$state['code']] = $state['name'];
            }
        }
        
        return $list;
    }

    public static function getName($code, $params = [])
    {
        $data = self::findByCode($code, $params);
        if(!empty($data)){
            return $data['name'];
        }
        return 'Invalid Value';
    }

}
