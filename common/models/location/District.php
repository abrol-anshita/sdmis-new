<?php

namespace common\models\location;

use Yii;
use common\models\base\District AS BaseDistrict;
use common\components\caching\base\Cache as BaseCache;

/**
 * Description of District
 *
 * @author Ravi Sikarwar
 */
class District extends BaseDistrict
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
            'state_code' => 'State',
            'regional_center_code' => 'Regional Center',
            'name' => 'District Name',
            'code' => 'District Code',
        ];
        return \yii\helpers\ArrayHelper::merge($baseAttr, $myArrs);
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
    
    public function beforeSave($insert)
    {
        if ($insert) {
            if (isset($this->state_code)) {
                // find country code based on state code
                $stateModel = State::findByCode($this->state_code, ['selectCols' => 'country_code', 'resultFormat' => 'array']);
                $this->code = $stateModel['country_code'] . '' . $this->state_code . '' . $this->code;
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
            $modelAQ->select('district.*');
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere('district.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['status'])) {
            $modelAQ->andWhere('district.is_active = :status', [':status' => $params['status']]);
        }
        
        if (isset($params['stateCode'])) {
            $modelAQ->andWhere('district.state_code = :stateCode', [':stateCode' => $params['stateCode']]);
        }
        if (isset($params['code'])) {
            $modelAQ->andWhere('district.code = :code', [':code' => $params['code']]);
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere('district.is_deleted = :isDeleted', [':isDeleted' => $params['isDeleted']]);
        }

        return (new \common\models\caching\ModelCache())->getOrSetByParams($modelAQ, $params);
    }

   

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }
    
    public static function getDitsrictList($params = [])
    {
        return self::findByParams($params);
    }
    
    public static function getDistrictDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'district.code', 'district.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'orderBy' => ['district.name' => SORT_ASC]
        ];
        $queryParams = \yii\helpers\ArrayHelper::merge($queryParams, $params);
        $cache = new BaseCache();
        
	$cache->key = self::className(). '-' . md5(base64_encode(serialize($queryParams)));
	if (!$cache->exists()) {
            $districtModel = self::findByParams($queryParams);
            $list = [];
            if ($districtModel !== NULL) {
                foreach ($districtModel as $district) {
                    $list[$district['code']] = $district['name'];
                }
            }
            $cache->set(base64_encode(serialize($list)));
	}else {
            $list = unserialize(base64_decode($cache->get()));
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
