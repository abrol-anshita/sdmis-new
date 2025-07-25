<?php

namespace common\models\location;

use Yii;
use common\models\base\District AS BaseDistrict;
use common\models\caching\ModelCache;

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
            \components\behaviors\GuidBehavior::className(),
            \components\behaviors\ModelCacheBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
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
    
    public function beforeSave($insert)
    {
        if ($insert) {
            if (isset($this->state_code)) {
                // find country code based on state code
                $stateModel = State::findByCode($this->state_code, ['selectCols' => 'country_code', 'resultFormat' => 'array']);
                $this->code = $this->state_code . '' . $this->code;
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
            if(is_array($params['code'])){
                $modelAQ->andWhere(['IN','district.code',$params['code']]);
            } else {
                $modelAQ->andWhere('district.code = :code', [':code' => $params['code']]);
            }
        }

        if (isset($params['nilpDistrictCode'])) {
            if(is_array($params['nilpDistrictCode'])){
                $modelAQ->andWhere(['IN','district.nilp_district_code',$params['nilpDistrictCode']]);
            } else {
                $modelAQ->andWhere('district.nilp_district_code = :nilpDistrictCode', [':nilpDistrictCode' => $params['nilpDistrictCode']]);
            }
        }

        if (isset($params['notNullNilpDistrictCode'])) {
            $modelAQ->andWhere('district.nilp_district_code IS NOT NULL');
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere('district.is_deleted = :isDeleted', [':isDeleted' => $params['isDeleted']]);
        }
        if (isset($params['isStudyCenterDistrict'])) {
            $modelAQ->andWhere('district.is_study_center_district = :isStudyCenterDistrict', [':isStudyCenterDistrict' => $params['isStudyCenterDistrict']]);
        }

        if (isset($params['regionalCentreCode'])) {
            $modelAQ->andWhere('district.regional_centre_code = :regionalCentreCode', [':regionalCentreCode' => $params['regionalCentreCode']]);
        }
        
        if (isset($params['isPermanent'])) {
            $modelAQ->andWhere('district.is_permanent = :isPermanent', [':isPermanent' => $params['isPermanent']]);
        }
        
        if (isset($params['joinExamCenter'])) {
            $modelAQ->innerJoin('exam_center', 'exam_center.district_code = district.code');
        }

        if (isset($params['joinState'])) {
            $modelAQ->{$params['joinState']}('state', 'state.code = district.state_code');
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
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

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByNilpCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['nilpDistrictCode' => $code], $params));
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
            'forceCache' => TRUE,
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'isStudyCenterDistrict' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'orderBy' => ['district.name' => SORT_ASC]
        ];
        
        $districtModel = self::findByParams( \yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = \yii\helpers\ArrayHelper::map($districtModel, 'code', 'name');
        return $list;
    }
    
    public static function getName($code, $params = [])
    {
        if($code == NULL){
            return '';
        }
        $data = self::findByCode($code, $params);
        if(!empty($data)){
            return $data['name'];
        }
        return 'Invalid Value';
    }
    
    public static function getDistrictCodeByName($name)
    {
        $data = self::find()->where('name LIKE :query')
                ->addParams([':query'=> '%'.$name.'%'])->one();
        if(!empty($data)){
            return $data['code'];
        }
        return '';
    }

    public static function getNameByNilpCode($code, $params = [])
    {
        if($code == NULL){
            return '';
        }
        $data = self::findByNilpCode($code, $params);
        if(!empty($data)){
            return $data['name'];
        }
        return 'Invalid Value';
    }

    public static function getNilpDistrictDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'district.nilp_district_code', 'district.name'
            ],
            'forceCache' => TRUE,
            'notNullNilpDistrictCode' => true,
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'orderBy' => ['district.name' => SORT_ASC]
        ];
        
        $districtModel = self::findByParams( \yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = \yii\helpers\ArrayHelper::map($districtModel, 'nilp_district_code', 'name');
        return $list;
    }

}
