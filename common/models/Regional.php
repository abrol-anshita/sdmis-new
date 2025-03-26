<?php

namespace common\models;

use Yii;
use common\models\base\Regional as BaseRegional;

/**
 * Description of Regional
 *
 * @author Pawan Kumar
 */
class Regional extends BaseRegional
{
    
    const REGION_CODE_107 = 107;
    const REGION_CODE_HYDERABAD = 101;
    const REGION_CODE_RANCHI = 120;
    const REGION_CODE_GANDHINAGAR = 118;
    const REGION_CODE_FOREIGN = 108;
    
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['name', 'address1', 'states_covered', 'designation', 'address', 'mobile_no', 'fax_no', 'phone_no', 'email', 'alternet_email', 'area', 'head_name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'name' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'states_covered' => 'cleanEncodeUTF8',
                        'designation' => 'cleanEncodeUTF8',
                        'address' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'fax_no' => 'cleanEncodeUTF8',
                        'phone_no' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'alternet_email' => 'cleanEncodeUTF8',
                        'area' => 'cleanEncodeUTF8',
                        'head_name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'name' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'states_covered' => 'cleanEncodeUTF8',
                        'designation' => 'cleanEncodeUTF8',
                        'address' => 'cleanEncodeUTF8',
                        'mobile_no' => 'cleanEncodeUTF8',
                        'fax_no' => 'cleanEncodeUTF8',
                        'phone_no' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'alternet_email' => 'cleanEncodeUTF8',
                        'area' => 'cleanEncodeUTF8',
                        'head_name' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className(),
            \components\behaviors\ModelCacheBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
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

        if (isset($params['guid'])) {
            $modelAQ->andWhere(self::tableName() . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['code'])) {
            $modelAQ->andWhere(self::tableName() . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['stateCode'])) {
            $modelAQ->andWhere(self::tableName() . '.state_code =:stateCode', [':stateCode' => $params['stateCode']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    /***
     * Get all data from table
     */
    public static function getAll($params = [])
    {
        $queryParams = \yii\helpers\ArrayHelper::merge([
            'resultCount' => 'all',
        ],$params);
        return self::findByParams($queryParams);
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
                'regional.code', 'regional.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'orderBy' => [
                'regional.code' => SORT_ASC
            ],
            'resultCount' => caching\ModelCache::RETURN_ALL,
            'forceCache' => true
        ];
        $regionalCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($regionalCenterModel !== NULL) {
            foreach ($regionalCenterModel as $regionalCenter) {
                $list[$regionalCenter['code']] = $regionalCenter['name'].'('.$regionalCenter['code'].')';
            }
        }
        return $list;
    }
    
    public static function getName($regionalCode)
    {
        $data = self::findByCode($regionalCode);
        
        if(empty($data)){
            return '';
        }
        
        return $data['name'];
    }

}
