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
    const APO_STATE = 9137;
    const KERALA_STATE = 9132;
    const DELHI_STATE = 9107;
    const TELANGANA_STATE = 9136;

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
            if(is_array($params['code'])){
                $modelAQ->andWhere(['IN','state.code',$params['code']]);
            } else {
                $modelAQ->andWhere('state.code = :code', [':code' => $params['code']]);
            }
        }

        if (isset($params['nilpStateCode'])) {
            if(is_array($params['nilpStateCode'])){
                $modelAQ->andWhere(['IN','state.nilp_state_code',$params['nilpStateCode']]);
            } else {
                $modelAQ->andWhere('state.nilp_state_code = :nilpStateCode', [':nilpStateCode' => $params['nilpStateCode']]);
            }
        }

        if (isset($params['notNullNilpStateCode'])) {
            $modelAQ->andWhere('state.nilp_state_code IS NOT NULL');
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere('state.is_deleted = :isDeleted', [':isDeleted' => $params['isDeleted']]);
        }
        if (isset($params['isStudyCenterState'])) {
            $modelAQ->andWhere('state.is_study_center_state = :isStudyCenterState', [':isStudyCenterState' => $params['isStudyCenterState']]);
        }
        if (isset($params['isPermanent'])) {
            $modelAQ->andWhere('state.is_permanent = :isPermanent', [':isPermanent' => $params['isPermanent']]);
        }
        
        if (isset($params['isAadhaarState'])) {
            $modelAQ->andWhere('state.is_aadhaar_state = :isAadhaarState', [':isAadhaarState' => $params['isAadhaarState']]);
        }

        // echo $modelAQ->createCommand()->getRawSql();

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
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['nilpStateCode' => $code], $params));
    }
    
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
        ];
        $stateModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = \yii\helpers\ArrayHelper::map($stateModel, 'code', 'name');

        return $list;
    }
    
    public static function getNepiaStates($params)
    {
        $stateData = self::getStateDropdown($params);
        if(array_key_exists(self::APO_STATE, $stateData)){
            return [
                self::APO_STATE => $stateData[self::APO_STATE]
            ];
        }
        
        return [];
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
    
    public static function getStateCodeByName($name)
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
        $code = (int) $code;
        $data = self::findByNilpCode($code, $params);
        if(!empty($data)){
            return $data['name'];
        }
        return 'Invalid Value';
    }

    public static function getNilpStateDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'state.nilp_state_code', 'state.name'
            ],
            'notNullNilpStateCode' => true,
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
            'orderBy' => ['state.name' => SORT_ASC],
        ];
        $stateModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = \yii\helpers\ArrayHelper::map($stateModel, 'nilp_state_code', 'name');

        return $list;
    }

}
